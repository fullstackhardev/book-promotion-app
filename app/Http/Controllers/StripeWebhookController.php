<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use Symfony\Component\HttpFoundation\Response;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $webhookSecret = config('services.stripe.webhook_secret');
        $signature = $request->header('Stripe-Signature');

        if (! is_string($webhookSecret) || $webhookSecret === '' || ! is_string($signature)) {
            return response()->json(['message' => 'Stripe webhook verification is not configured.'], 503);
        }

        try {
            $event = Webhook::constructEvent($request->getContent(), $signature, $webhookSecret);
        } catch (UnexpectedValueException|SignatureVerificationException $exception) {
            report($exception);

            return response()->json(['message' => 'Invalid Stripe webhook.'], 400);
        }

        $status = match ($event->type) {
            'checkout.session.completed', 'checkout.session.async_payment_succeeded' => 'paid',
            'checkout.session.async_payment_failed' => 'failed',
            'checkout.session.expired' => 'cancelled',
            default => null,
        };

        if ($status === null) {
            return response()->json(['received' => true]);
        }

        $session = $event->data->object;

        if (! $session instanceof Session) {
            return response()->json(['message' => 'Invalid checkout session event.'], 400);
        }

        $promotion = Promotion::query()
            ->where('stripe_checkout_session_id', $session->id)
            ->first();

        if (! $promotion) {
            Log::warning('Stripe webhook referenced an unknown checkout session.', [
                'session_id' => $session->id,
                'event_id' => $event->id,
            ]);

            return response()->json(['received' => true]);
        }

        if ($status === 'paid' && $session->payment_status !== 'paid') {
            if ($event->type === 'checkout.session.completed') {
                return response()->json(['received' => true]);
            }

            return response()->json(['message' => 'Stripe payment is not complete.'], 400);
        }

        if (
            $status === 'paid'
            && (
                ! is_int($session->amount_total)
                || $session->amount_total !== $promotion->amount * 100
                || ! is_string($session->currency)
                || strtolower($session->currency) !== strtolower(config('book-promotions.currency'))
            )
        ) {
            Log::error('Stripe checkout payment did not match the promotion order.', [
                'promotion_id' => $promotion->id,
                'session_id' => $session->id,
            ]);

            return response()->json(['message' => 'Stripe payment does not match the order.'], 400);
        }

        $attributes = [
            'status' => $status,
            'stripe_payment_intent_id' => is_string($session->payment_intent)
                ? $session->payment_intent
                : null,
        ];

        $query = Promotion::query()->whereKey($promotion->id);

        if ($status !== 'paid') {
            $query->where('status', '!=', 'paid');
        }

        $query->update($attributes);

        return response()->json(['received' => true]);
    }
}

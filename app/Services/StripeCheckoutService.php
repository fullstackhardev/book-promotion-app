<?php

namespace App\Services;

use App\Models\Book;
use App\Models\PromotionPlan;
use App\Models\User;
use RuntimeException;
use Stripe\Checkout\Session;
use Stripe\StripeClient;

class StripeCheckoutService
{
    public function isConfigured(): bool
    {
        return filled(config('services.stripe.secret'))
            && filled(config('services.stripe.webhook_secret'));
    }

    public function createSession(
        User $author,
        Book $book,
        PromotionPlan $plan,
        string $startDate,
        string $endDate,
    ): Session {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Stripe Checkout is not configured.');
        }

        $secret = config('services.stripe.secret');

        if (! is_string($secret) || $secret === '') {
            throw new RuntimeException('Stripe Checkout is not configured.');
        }

        $stripe = new StripeClient($secret);

        return $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'success_url' => route('author.promotions.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('author.promotions', ['cancelled' => 1]),
            'client_reference_id' => (string) $author->id,
            'customer_email' => $author->email,
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => strtolower(config('book-promotions.currency')),
                    'unit_amount' => $plan->amount * 100,
                    'product_data' => [
                        'name' => $plan->name,
                        'description' => 'Promotion for: '.$book->title.' ('.$startDate.' to '.$endDate.')',
                    ],
                ],
            ]],
            'metadata' => [
                'author_id' => (string) $author->id,
                'book_id' => (string) $book->id,
                'plan_id' => $plan->slug,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }
}

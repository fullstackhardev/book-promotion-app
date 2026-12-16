<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\PromotionPlan;
use App\Services\StripeCheckoutService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Stripe\Exception\ApiErrorException;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class PromotionController extends Controller
{
    public function index(Request $request, StripeCheckoutService $checkout): Response
    {
        $books = $request->user()->books()->latest()->get();

        return Inertia::render('author/Promotions', [
            'books' => $books->map(fn (Book $book) => [
                'id' => $book->id,
                'title' => $book->title,
            ]),
            'plans' => PromotionPlan::query()
                ->orderBy('amount')
                ->get(['slug', 'name', 'amount'])
                ->map(fn (PromotionPlan $plan) => [
                    'id' => $plan->slug,
                    'name' => $plan->name,
                    'amount' => $plan->amount,
                ]),
            'promotions' => $request->user()->promotions()->latest()->get([
                'id',
                'book_id',
                'book_title',
                'plan_name',
                'amount',
                'status',
                'created_at',
                'start_date',
                'end_date',
            ]),
            'checkoutAvailable' => $checkout->isConfigured(),
            'checkoutCancelled' => $request->boolean('cancelled'),
        ]);
    }

    public function store(Request $request, StripeCheckoutService $checkout): SymfonyResponse
    {
        $validated = $request->validate([
            'book_id' => [
                'required',
                'integer',
                Rule::exists('books', 'id')->where('user_id', $request->user()->id),
            ],
            'plan_id' => ['required', 'string', Rule::exists('promotion_plans', 'slug')],
            'start_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        if (! $checkout->isConfigured()) {
            return back()->withErrors([
                'checkout' => 'Stripe Checkout is not configured. Add the Stripe secret and webhook keys to your environment.',
            ]);
        }

        $book = $request->user()->books()->findOrFail($validated['book_id']);
        $plan = PromotionPlan::query()->where('slug', $validated['plan_id'])->firstOrFail();

        try {
            $session = $checkout->createSession(
                $request->user(),
                $book,
                $plan,
                $validated['start_date'],
                $validated['end_date'],
            );
        } catch (ApiErrorException $exception) {
            report($exception);

            return back()->withErrors([
                'checkout' => 'Stripe could not start checkout. Please try again.',
            ]);
        }

        $request->user()->promotions()->create([
            'book_id' => $book->id,
            'book_title' => $book->title,
            'plan_id' => $plan->slug,
            'plan_name' => $plan->name,
            'amount' => $plan->amount,
            'status' => 'pending',
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'stripe_checkout_session_id' => $session->id,
        ]);

        return Inertia::location($session->url);
    }

    public function success(Request $request): Response
    {
        $validated = $request->validate([
            'session_id' => ['required', 'string', 'max:255'],
        ]);

        $promotion = $request->user()->promotions()
            ->where('stripe_checkout_session_id', $validated['session_id'])
            ->firstOrFail();

        return Inertia::render('author/PromotionSuccess', [
            'promotion' => [
                'bookTitle' => $promotion->book_title,
                'planName' => $promotion->plan_name,
                'amount' => $promotion->amount,
                'status' => $promotion->status,
                'startDate' => $promotion->start_date?->toDateString(),
                'endDate' => $promotion->end_date?->toDateString(),
            ],
        ]);
    }
}

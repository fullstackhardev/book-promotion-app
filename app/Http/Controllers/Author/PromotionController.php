<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PromotionController extends Controller
{
    public function index(Request $request): Response
    {
        $books = $request->user()->books()->latest()->get();

        return Inertia::render('author/Promotions', [
            'books' => $books->map(fn (Book $book) => [
                'id' => $book->id,
                'title' => $book->title,
            ]),
            'plans' => collect(config('book-promotions.plans'))
                ->map(fn (array $plan, string $id) => [
                    'id' => $id,
                    ...$plan,
                ])
                ->values(),
            'promotions' => $request->user()->promotions()->latest()->get([
                'id',
                'book_id',
                'book_title',
                'plan_name',
                'amount',
                'status',
                'created_at',
            ]),
            'currency' => config('book-promotions.currency'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'book_id' => [
                'required',
                'integer',
                Rule::exists('books', 'id')->where('user_id', $request->user()->id),
            ],
            'plan_id' => ['required', 'string', Rule::in(array_keys(config('book-promotions.plans')))],
        ]);

        $book = $request->user()->books()->findOrFail($validated['book_id']);
        $plan = config('book-promotions.plans.'.$validated['plan_id']);

        $request->user()->promotions()->create([
            'book_id' => $book->id,
            'book_title' => $book->title,
            'plan_id' => $validated['plan_id'],
            'plan_name' => $plan['name'],
            'amount' => $plan['amount'],
            'status' => 'pending',
        ]);

        return to_route('author.promotions')->with('success', 'Promotion booked.');
    }
}

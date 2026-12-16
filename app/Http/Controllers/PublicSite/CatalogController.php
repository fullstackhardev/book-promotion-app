<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('public/Books', [
            'books' => Book::query()
                ->whereHas('user', fn ($query) => $query->where('role', 'author'))
                ->with('user:id,name')
                ->latest()
                ->get()
                ->map(fn (Book $book) => [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->user->name,
                    'coverImageUrl' => $book->cover_image_path
                        ? asset('storage/'.$book->cover_image_path)
                        : null,
                ]),
        ]);
    }

    public function show(Book $book): Response
    {
        $book = Book::query()
            ->whereKey($book->id)
            ->whereHas('user', fn ($query) => $query->where('role', 'author'))
            ->with('user:id,name')
            ->firstOrFail();

        return Inertia::render('public/Book', [
            'book' => [
                'id' => $book->id,
                'title' => $book->title,
                'description' => $book->description,
                'author' => $book->user->name,
                'price' => $book->price,
                'coverImageUrl' => $book->cover_image_path
                    ? asset('storage/'.$book->cover_image_path)
                    : null,
            ],
        ]);
    }
}

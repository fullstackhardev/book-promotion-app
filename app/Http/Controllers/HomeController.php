<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Welcome', [
            'books' => Book::query()
                ->whereHas('user', fn ($query) => $query->where('role', 'author'))
                ->with('user:id,name')
                ->latest()
                ->limit(4)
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
}

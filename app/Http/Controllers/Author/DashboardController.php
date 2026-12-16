<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        return Inertia::render('author/Dashboard', [
            'books' => $request->user()->books()->latest()->get()->map(fn (Book $book) => [
                'id' => $book->id,
                'title' => $book->title,
                'description' => $book->description,
                'price' => $book->price,
                'coverImageUrl' => $book->cover_image_path
                    ? Storage::disk('public')->url($book->cover_image_path)
                    : null,
            ]),
        ]);
    }
}

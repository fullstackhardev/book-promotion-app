<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $request->user()->books()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'cover_image_path' => $request->file('cover_image')?->store('book-covers', 'public'),
        ]);

        return to_route('author.dashboard')->with('success', 'Book created.');
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $book = $request->user()->books()->findOrFail($book->id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $coverImagePath = $book->cover_image_path;
        $newCoverImagePath = $request->file('cover_image')?->store('book-covers', 'public');

        if ($newCoverImagePath) {
            if ($coverImagePath) {
                Storage::disk('public')->delete($coverImagePath);
            }

            $coverImagePath = $newCoverImagePath;
        }

        $book->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'cover_image_path' => $coverImagePath,
        ]);

        return to_route('author.dashboard')->with('success', 'Book updated.');
    }

    public function destroy(Request $request, Book $book): RedirectResponse
    {
        $book = $request->user()->books()->findOrFail($book->id);

        if ($book->cover_image_path) {
            Storage::disk('public')->delete($book->cover_image_path);
        }

        $book->delete();

        return to_route('author.dashboard')->with('success', 'Book deleted.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class AuthorsController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('admin/Authors', [
            'authors' => User::query()
                ->where('role', 'author')
                ->withCount('books')
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'created_at']),
        ]);
    }
}

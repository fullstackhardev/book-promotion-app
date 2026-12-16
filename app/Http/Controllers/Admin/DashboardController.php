<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Promotion;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('admin/Dashboard', [
            'authors' => User::query()
                ->where('role', 'author')
                ->withCount('books')
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'created_at']),
            'orders' => Promotion::query()
                ->with('user:id,name,email')
                ->latest()
                ->get(),
            'inquiries' => ContactInquiry::query()->latest()->get(),
            'subscribers' => NewsletterSubscriber::query()->latest()->get(),
        ]);
    }
}

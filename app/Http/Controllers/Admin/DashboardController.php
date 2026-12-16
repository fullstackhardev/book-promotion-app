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
            'stats' => [
                'authors' => User::query()->where('role', 'author')->count(),
                'orders' => Promotion::query()->count(),
                'openInquiries' => ContactInquiry::query()->where('status', 'pending')->count(),
                'subscribers' => NewsletterSubscriber::query()->count(),
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Inertia\Inertia;
use Inertia\Response;

class NewsletterSubscribersController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('admin/Subscribers', [
            'subscribers' => NewsletterSubscriber::query()->latest()->get(),
        ]);
    }
}

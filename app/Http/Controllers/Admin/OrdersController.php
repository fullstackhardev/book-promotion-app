<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Inertia\Inertia;
use Inertia\Response;

class OrdersController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('admin/Orders', [
            'orders' => Promotion::query()
                ->with('user:id,name,email')
                ->latest()
                ->get(),
        ]);
    }
}

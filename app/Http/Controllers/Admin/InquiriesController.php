<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Inertia\Inertia;
use Inertia\Response;

class InquiriesController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('admin/Inquiries', [
            'inquiries' => ContactInquiry::query()->latest()->get(),
        ]);
    }
}

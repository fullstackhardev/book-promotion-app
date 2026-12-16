<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContactInquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        $validated['subject'] = filled($validated['subject'] ?? null)
            ? $validated['subject']
            : Str::limit($validated['message'], 100);

        ContactInquiry::create($validated);

        return to_route('contact')->with('success', 'Your message has been received.');
    }
}

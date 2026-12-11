<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:180'],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $contactMessage = ContactMessage::create($data);
        $adminAddress = config('mail.admin_address');

        if (is_string($adminAddress) && $adminAddress !== '') {
            Mail::to($adminAddress)->send(new ContactMessageMail($contactMessage));
        }

        return back()->with('success', 'Thanks for reaching out. Our team will get back to you soon.');
    }
}

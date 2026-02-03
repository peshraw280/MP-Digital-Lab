<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessage; // ← create this Mailable next

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|max:100',
            'company'      => 'required|string|max:100',
            'project_type' => 'required|string',
            'message'      => 'required|string|min:10',
        ]);

        // Send email (you need to create the Mailable)
        Mail::to('your-real-email@gmail.com') // ← CHANGE THIS!
            ->send(new ContactMessage($validated));

        return back()->with('success', 'Thank you! Your message has been sent successfully.');
    }
}
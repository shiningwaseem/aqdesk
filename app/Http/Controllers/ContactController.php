<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('pages.contact');
    }

    public function store(Request $request)
    {
        /*
         * Simple honeypot spam protection.
         * Real users never see/fill this field.
         */
        if ($request->filled('website')) {
            return back()->with(
                'success',
                'Your message has been sent successfully.'
            );
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'subject' => [
                'required',
                'string',
                'min:5',
                'max:255',
            ],

            'message' => [
                'required',
                'string',
                'min:20',
                'max:5000',
            ],
        ]);

        ContactMessage::create([
            'user_id' => $request->user()?->id,

            'name' => $validated['name'],

            'email' => $validated['email'],

            'subject' => $validated['subject'],

            'message' => $validated['message'],

            'status' => 'new',
        ]);

        return redirect()
            ->route('contact')
            ->with(
                'success',
                'Thank you. Your message has been sent successfully.'
            );
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Handle contact form submission.
     */
    public function send(Request $request)
    {
        // Validate the form
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10|max:2000',
        ]);

        // ---------------------------------------------------------
        // In a real app you would send an email here, for example:
        //
        // Mail::to('your@email.com')->send(new ContactMail($validated));
        //
        // For this project, we just flash a success message.
        // ---------------------------------------------------------

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you, ' . $validated['name'] . '! Your message has been received.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * ContactController
 * 
 * Handles contact page display and form submissions
 */
class ContactController extends Controller
{
    /**
     * Display the contact page
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Contact information
        $contactInfo = [
            'name' => 'Kanwar Lal',
            'email' => 'bscs2312238@szabist.pk',
            'phone' => '033312356',
        ];

        return view('contact', compact('contactInfo'));
    }

    /**
     * Handle contact form submission
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        // Here you can add logic to send email or save to database
        // For now, we'll just redirect with success message

        return redirect()->route('contact.index')
            ->with('success', 'Thank you for contacting us! We will get back to you soon.');
    }
}

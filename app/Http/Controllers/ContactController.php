<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|digits_between:10,15',
            'service' => 'required',
            'company' => 'nullable|string|max:100',
            'message' => 'required|string|min:20|max:1000',

        ]);

        Contact::create($validated);

        // Send Email
        Mail::to('careers@bvmconsulting.in')
            ->send(new ContactMail($validated));

        return back()->with(
            'success',
            'Your message has been sent successfully. We will contact you shortly.'
        );
    }
}

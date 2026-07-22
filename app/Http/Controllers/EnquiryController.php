<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\EnquiryMail;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => 'required|string|min:3|max:100',
            'company' => 'nullable|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|digits_between:10,15',
            'service' => 'required',
            'message' => 'required|string|min:20|max:1000',

        ]);

        Enquiry::create($validated);

        // Send Email
        Mail::to('careers@bvmconsulting.in')
            ->send(new EnquiryMail($validated));

        return back()->with(
            'success',
            'Thank you! Your enquiry has been submitted successfully. Our team will contact you shortly.'
        );
    }
}

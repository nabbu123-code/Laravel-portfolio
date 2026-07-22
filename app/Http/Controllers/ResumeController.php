<?php

namespace App\Http\Controllers;

use App\Mail\ResumeMail;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ResumeController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Personal Information
            |--------------------------------------------------------------------------
            */

            'name' => 'required|string|min:3|max:100',

            'father_spouse_name' => 'required|string|max:100',

            'email' => 'required|email|max:150',

            'phone' => 'required|digits_between:10,15',

            'position' => 'required|string|max:150',

            'dob' => 'required|date',

            'hometown' => 'required|string|max:100',

            'employment_status' => 'required|string|max:50',

            'company' => 'nullable|string|max:150',

            'designation' => 'nullable|string|max:150',

            'current_location' => 'nullable|string|max:150',

            'relocate' => 'required|string|max:20',

            'experience' => 'required|string|max:100',

            'current_salary' => 'nullable|string|max:100',

            'expected_salary' => 'nullable|string|max:100',

            'joining_days' => 'required|string|max:100',

            'marital_status' => 'required|string|max:30',

            /*
            |--------------------------------------------------------------------------
            | Website Extra Fields
            |--------------------------------------------------------------------------
            */

            'father_occupation' => 'nullable|string|max:150',

            'mother_occupation' => 'nullable|string|max:150',

            'spouse_occupation' => 'nullable|string|max:150',

            'child1_occupation' => 'nullable|string|max:150',

            'child2_occupation' => 'nullable|string|max:150',

            'qualification' => 'required|string|max:150',

            'employment_type' => 'nullable|string|max:100',

            'preferred_location' => 'required|string|max:150',

            /*
            |--------------------------------------------------------------------------
            | Professional Information
            |--------------------------------------------------------------------------
            */

            'skills' => 'required|string|min:10',

            'objective' => 'required|string|min:30',

            'linkedin' => 'nullable|url|max:255',

            'portfolio' => 'nullable|url|max:255',

            /*
            |--------------------------------------------------------------------------
            | Uploads
            |--------------------------------------------------------------------------
            */

            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',

            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            /*
            |--------------------------------------------------------------------------
            | Agreements
            |--------------------------------------------------------------------------
            */

            'declaration' => 'accepted',

            'privacy' => 'accepted',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload Resume
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('resume')) {

            $validated['resume'] = $request
                ->file('resume')
                ->store('resumes', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | Upload Passport Photo
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('photo')) {

            $validated['photo'] = $request
                ->file('photo')
                ->store('photos', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | Save Candidate
        |--------------------------------------------------------------------------
        */

        $resume = Resume::create($validated);

        /*
        |--------------------------------------------------------------------------
        | Send Email
        |--------------------------------------------------------------------------
        */

        Mail::to('careers@bvmconsulting.in')
            ->send(new ResumeMail($resume));

        /*
        |--------------------------------------------------------------------------
        | Success Message
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->back()
            ->with(
                'success',
                'Your Candidate Information Form has been submitted successfully. Our Recruitment Team will review your profile and contact you if a suitable opportunity becomes available.'
            );
    }
}

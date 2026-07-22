<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | Google Form Fields
        |--------------------------------------------------------------------------
        */

        'name',
        'father_spouse_name',
        'email',
        'phone',
        'position',
        'dob',
        'hometown',
        'employment_status',
        'company',
        'designation',
        'current_location',
        'relocate',
        'experience',
        'current_salary',
        'expected_salary',
        'joining_days',
        'marital_status',

        /*
        |--------------------------------------------------------------------------
        | Website Extra Fields
        |--------------------------------------------------------------------------
        */

        'father_occupation',
        'mother_occupation',
        'spouse_occupation',
        'child1_occupation',
        'child2_occupation',

        'qualification',
        'employment_type',
        'preferred_location',

        /*
        |--------------------------------------------------------------------------
        | Professional Information
        |--------------------------------------------------------------------------
        */

        'skills',
        'objective',
        'linkedin',
        'portfolio',

        /*
        |--------------------------------------------------------------------------
        | Uploads
        |--------------------------------------------------------------------------
        */

        'resume',
        'photo',

    ];
}

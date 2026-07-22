<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('resumes', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Personal Information
            |--------------------------------------------------------------------------
            */

            $table->string('name');
            $table->string('father_spouse_name');

            $table->string('father_occupation')->nullable();
            $table->string('mother_occupation')->nullable();
            $table->string('spouse_occupation')->nullable();
            $table->string('child1_occupation')->nullable();
            $table->string('child2_occupation')->nullable();

            $table->string('email');
            $table->string('phone');

            $table->date('dob');

            $table->string('marital_status');

            $table->string('hometown');

            /*
            |--------------------------------------------------------------------------
            | Job Information
            |--------------------------------------------------------------------------
            */

            $table->string('position');

            $table->string('qualification');

            $table->string('experience');

            $table->string('employment_status');

            $table->string('company')->nullable();

            $table->string('designation')->nullable();

            $table->string('current_location')->nullable();

            $table->string('employment_type')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Salary Information
            |--------------------------------------------------------------------------
            */

            $table->string('current_salary')->nullable();

            $table->string('expected_salary')->nullable();

            $table->string('joining_days');

            $table->string('notice_period')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Location Preference
            |--------------------------------------------------------------------------
            */

            $table->string('preferred_location');

            $table->string('relocate');

            /*
            |--------------------------------------------------------------------------
            | Professional Information
            |--------------------------------------------------------------------------
            */

            $table->longText('skills');

            $table->longText('objective');

            $table->string('linkedin')->nullable();

            $table->string('portfolio')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Uploads
            |--------------------------------------------------------------------------
            */

            $table->string('resume');

            $table->string('photo');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};

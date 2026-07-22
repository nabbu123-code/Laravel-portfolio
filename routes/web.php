<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\ResumeController;

/*
|--------------------------------------------------------------------------
| Website Pages
|--------------------------------------------------------------------------
*/

Route::view('/', 'home')->name('home');

Route::view('/about', 'about')->name('about');

Route::view('/services', 'services')->name('services');

Route::view('/academy', 'academy')->name('academy');

Route::view('/vacancies', 'vacancies')->name('vacancies');

Route::view('/resume', 'resume')->name('resume');

Route::view('/contact', 'contact')->name('contact');

/*
|--------------------------------------------------------------------------
| Form Submission Routes
|--------------------------------------------------------------------------
*/

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

Route::post('/enquiry', [EnquiryController::class, 'store'])
    ->name('enquiry.store');

Route::post('/resume', [ResumeController::class, 'store'])
    ->name('resume.store');

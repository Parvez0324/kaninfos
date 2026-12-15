<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Artisan; 

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/bi', function () {
    return view('bi');
})->name('bi');

Route::view('/enterprise-data-ai-transformation', 'enterprise-data-ai-transformation')->name('enterprise-data-ai-transformation');

Route::get('/staffing', function () {
    return view('staffing');
})->name('staffing');

Route::get('/hrms', function () {
    return view('hrms');
})->name('hrms');

Route::get('/qlik', function () {
    return view('qlik');
})->name('qlik');

Route::get('/datavisualization', function () {
    return view('datavisualization');
})->name('datavisualization');

Route::get('/embeddedanalytics', function () {
    return view('embeddedanalytics');
})->name('embeddedanalytics');

Route::get('/crm', function () {    
    return view('crm');
})->name('crm');

Route::get('/ats', function () {
    return view('ats');
})->name('ats');

Route::get('/career', function () {
    return view('career');
})->name('career');

Route::get('/privacypolicy', function () {
    return view('privacypolicy');
})->name('privacypolicy');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/cloudanalytics', function () {
    return view('cloudanalytics');
})->name('cloudanalytics');

Route::get('/businessolutions', function () {
    return view('businessolutions');
})->name('businessolutions');

Route::get('/eventsandblogs', function () {
    return view('eventsandblogs');
})->name('eventsandblogs');

// Route for the first post
Route::get('/single-post', function () {
    return view('single-post');
})->name('single-post');

// Route for the second post
Route::get('/single-post-2', function () {
    return view('single-post-2');
})->name('single-post-2');

// Route for the third post
Route::get('/single-post-3', function () {
    return view('single-post-3');
})->name('single-post-3');

Route::get('/industrysolution', function () {
    return view('industrysolution');
})->name('industrysolution');

Route::get('/industrysolutionmain', function () {
    return view('industrysolutionmain');
})->name('industrysolutionmain');

Route::get('/industrysolutiondatalake', function () {
    return view('industrysolutiondatalake');
})->name('industrysolutiondatalake');

Route::get('/industrysolutionsapbw', function () {
    return view('industrysolutionsapbw');
})->name('industrysolutionsapbw');


// Route to display the contact form
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
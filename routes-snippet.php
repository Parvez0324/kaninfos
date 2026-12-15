<?php
// Add these lines to routes/web.php, next to your other page routes.

Route::get('/crm', function () {
    return view('crm');
})->name('crm');

Route::get('/ats', function () {
    return view('ats');
})->name('ats');

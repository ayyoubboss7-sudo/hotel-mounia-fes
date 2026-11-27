<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/rooms', function () {
    return view('rooms');
})->name('rooms');
Route::get('/services', function () {
    return view('services');
})->name('services');
Route::get('/hotel', function () {
    return view('hotel');
})->name('hotel');
Route::get('/contact', [\App\Http\Controllers\ContactController::class, 'show'])->name('contact');
Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');

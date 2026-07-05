<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/About', function () {
    return view('about');
});
Route::get('/contact', function () {
    return view('contact');
});

Route::get('/shop', function () {
    return view('shop');
});











use App\Http\Controllers\ContactController;

Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact',[ContactController::class,'store'])
    ->name('contact.store');
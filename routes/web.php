<?php

use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', function () {
    return view('home');
})->name('home');

// About page
Route::get('/about', function () {
    return view('about');
})->name('about');

// Services page
Route::get('/services', function () {
    return view('services');
})->name('services');

// Contact page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

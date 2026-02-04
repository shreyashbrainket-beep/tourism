<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/', 'home')->name('home');

// Package Page
// Route::view('/package', 'package')->name('package');

// Experiences Page
Route::view('/experiences', 'experiences')->name('experiences');

// About Page
Route::view('/about', 'about')->name('about');

// Blog Page
// Route::view('/blog', 'blog')->name('blog');

// Gallery Page
Route::view('/gallery', 'gallery')->name('gallery');

// Contact Page
Route::view('/contact', 'contact')->name('contact');

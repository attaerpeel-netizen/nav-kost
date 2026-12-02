<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/kamar', 'pages.rooms')->name('rooms');
Route::view('/fasilitas-aturan', 'pages.facilities')->name('facilities');
Route::view('/galeri', 'pages.gallery')->name('gallery');
Route::view('/lokasi', 'pages.location')->name('location');
Route::view('/kontak', 'pages.contact')->name('contact');

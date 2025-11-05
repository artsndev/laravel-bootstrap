<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages/dashboard');
})->name('dashboard');


Route::get('/user', function () {
    return view('pages/user');
})->name('user');


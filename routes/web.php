<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FormController;

// Home
Route::get('/', [HomeController::class, 'dashboard']);

// tampilkan form
Route::get('/register', function () {
    return view('register');
});

// proses form
Route::post('/welcome', [FormController::class, 'proses']);
Route::get('/home', [HomeController::class, 'dashboard'])->name('home');

//testing master template
Route::get('/master', function() {return view('layout/master');});

Route::get('/about', function() {return view('layout/about');});

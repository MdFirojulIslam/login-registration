<?php

use Illuminate\Support\Facades\Route;

//loaded by RouterServiceProvider
//Handle browser request
//HTML page return
//Session / Cookie / CSRF protection সহ কাজ করার জন্য
//Blade view render

Route::get('/', function () {
    return view('welcome');
});

Route::get('/registration', function () {
    return view('welcome');
});

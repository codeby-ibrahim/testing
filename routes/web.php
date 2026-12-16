
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});
Route::get('/Team/{Name}', function ($Name) {
    return $Name;
});
Route::get('/contact', function () {
    return "<h1>Contact us practice page</h1>";
});

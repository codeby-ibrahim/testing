<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserControllers;

Route::get('/user', [UserControllers::class, 'index']);

Route::get('/add-user', [UserControllers::class, 'addUser']);

Route::get('/login', function () {
    return "<h1>Login Page</h1>";
});

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/home', function () {
//     return view('home');
// });

// Route::get('/about', function () {
//     return view('about');
// });
// Route::get('/Team/{Name}', function ($Name) {
//     return $Name;
// });
// Route::get('/contact', function () {
//     return "<h1>Contact us practice page</h1>";
// });

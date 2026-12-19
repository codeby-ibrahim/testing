<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserControllers;

use App\Http\Controllers\AuthControllers;

Route::get('/user', [UserControllers::class, 'index']);

Route::get('/add-user', [UserControllers::class, 'addUser']);

Route::get('/login', [AuthControllers::class, 'login']);


Route::get('/', function () {
    return view('blade');
});

//? Route::get('/login', function () {
//     return view('login');
// });

// Route::get('/signup', function () {
//     return view('signup');
// });

//  Route::get('/blade', function () {
//      return view('blade');
//  });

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

<?php

namespace App\Http\Controllers;

class AuthControllers extends Controller
{
    public function login()
    {
        return view('login');
    }
}
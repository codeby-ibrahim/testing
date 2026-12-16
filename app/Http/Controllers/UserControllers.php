<?php

namespace App\Http\Controllers;

class UserControllers extends Controller
{
    public function index()
    {
        return "<h1>Welcome to User Page</h1>";
    }

    public function addUser()
    {
        return "<h1>Add User Page</h1>";
    }
}
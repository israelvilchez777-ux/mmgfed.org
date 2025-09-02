<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function register()
    {
        return view('register'); // Make sure the Blade file exists: resources/views/register.blade.php
    }
}

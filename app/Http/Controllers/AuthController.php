<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function login(Request $request) {
        return Inertia::render('Auth/LoginPage');
    }

    public function register(Request $request) {
        return Inertia::render('Auth/RegisterPage');
    }
    
}

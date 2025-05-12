<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    function index() {
        if (empty(session('displayName'))) {
            return redirect('/');
        }
        
        // Get user data from session (assuming you store Firebase user data here)
        $userData = [
            'name' => session('displayName'),
            'email' => session('email'),
            'role' => session('role') // Make sure you store role in session during login
        ];

        return view('dashboard', ['user' => $userData]);
    }
}
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LoginController extends Controller
{
    // render login form/component
    public function create()
    {
        return Inertia::render('auth/Login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function authenticate(Request $request)
    {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // flash success message
            Inertia::flash('message', 'You have logged in succesfully!');

            return to_route('dashboard');
        }

        // if login fails flash data and redirect
        Inertia::flash('errors', 'login failed!, credentials didnt match');

        return to_route('login');
    }
}

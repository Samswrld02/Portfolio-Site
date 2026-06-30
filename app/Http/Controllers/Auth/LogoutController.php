<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    // logging out
    public function logout()
    {
        Auth::logout();

        return to_route('home');
    }
}

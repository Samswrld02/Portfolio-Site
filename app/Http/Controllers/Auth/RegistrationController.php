<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\RegistrationRequest;

class RegistrationController extends Controller
{
    //show registration form
    public function create() {
        return Inertia::render('auth/Registration');

    }

    public function register(RegistrationRequest $request) {
        //validate credentials

        $validated = $request->validated();

        //generate new user

        $user = User::create(
            [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password']
            ]
        );

        //automatically login user
        Auth::login($user, true);

        Inertia::flash('message', 'Your account has been created succesfully!');
        return to_route('dashboard');
        //redirect to dashboard
    }
}

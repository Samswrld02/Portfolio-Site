<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        // sleep(6);
        return Inertia::render('Home');
    }
}

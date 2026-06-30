<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class PhilosophyController extends Controller
{
    public function index()
    {
        return Inertia::render('Philosophy');
    }
}

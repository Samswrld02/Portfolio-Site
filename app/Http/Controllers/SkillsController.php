<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class SkillsController extends Controller
{
    public function index()
    {
        return Inertia::render('Skills');
    }
}

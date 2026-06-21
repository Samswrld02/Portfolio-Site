<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index() {

        //get all project info
        $projects =  Project::all();
        
        //get all projects
        return Inertia::render('Projects', ['projects' => $projects]);
    }
}

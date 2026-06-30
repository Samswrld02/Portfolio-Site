<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $hidden = ['created_at', 'updated_at'];

    /** @use HasFactory<ProjectFactory> */
    use HasFactory;
}

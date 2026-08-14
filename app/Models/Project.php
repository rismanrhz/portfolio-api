<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [

        'title',
        'company',
        'role',
        'description',
        'technologies',
        'features',
        'image',
        'image2',
        'github',
        'featured'

    ];
}
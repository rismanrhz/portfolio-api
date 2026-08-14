<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Certificate;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProjects' => Project::count(),
            'totalSkills' => Skill::count(),
            'totalCertificates' => Certificate::count(),

            'latestProjects' => Project::latest()->take(5)->get(),
            'latestSkills' => Skill::latest()->take(5)->get(),
            'latestCertificates' => Certificate::latest()->take(5)->get(),
        ]);
    }
}
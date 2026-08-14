<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::all()->map(function ($project) {
            $project->technologies = $project->technologies
                ? explode(',', $project->technologies)
                : [];
            $project->features = $project->features
                ? explode(',', $project->features)
                : [];
            return $project;
        });
        return response()->json($projects);
    }
    public function store(Request $request)
    {
        $project = Project::create($request->all());
        return response()->json($project,201);
    }
    public function show(Project $project)
    {
        return response()->json($project);
    }
    public function update(Request $request, Project $project)
    {
        $project->update($request->all());
        return response()->json($project);
    }
    public function destroy(Project $project)
    {
        $project->delete();
        return response()->json([
            'message'=>'Project deleted successfully'
        ]);
    }
}
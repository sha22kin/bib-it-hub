<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::active()->ordered()->get();

        return view('pages.project', [
            'projects' => $projects,
            'categories' => $projects->pluck('category')->filter()->unique()->values(),
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_active, 404);

        return view('pages.project-details', [
            'project' => $project,
            'related' => Project::active()->ordered()->whereKeyNot($project->id)->take(3)->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', ['projects' => Project::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['is_active' => true, 'sort_order' => (Project::max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $project = Project::create($this->validated($request));

        return redirect()->route('admin.projects.index')->with('ok', "“{$project->title}” added.");
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validated($request, $project));

        return redirect()->route('admin.projects.index')->with('ok', "“{$project->title}” saved.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        foreach (Project::IMAGES as $field) {
            Project::deleteFile($project->$field);
        }
        $project->delete();

        return redirect()->route('admin.projects.index')->with('ok', 'Project deleted.');
    }

    private function validated(Request $request, ?Project $project = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('title'))]);

        $image = ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'];
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:160', Rule::unique('projects', 'slug')->ignore($project)],
            'category' => ['nullable', 'string', 'max:100'],
            'client' => ['nullable', 'string', 'max:100'],
            'url' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'overview' => ['nullable', 'string', 'max:5000'],
            'points' => ['nullable', 'array'],
            'points.*' => ['nullable', 'string', 'max:500'],
            'solution' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => $image,
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:1024'],
            'gallery_1' => $image,
            'gallery_2' => $image,
        ]);

        $data['points'] = array_values(array_filter($data['points'] ?? [], 'filled'));
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        foreach (Project::IMAGES as $field) {
            unset($data[$field]);
            if ($request->hasFile($field)) {
                Project::deleteFile($project?->$field);
                $data[$field] = $request->file($field)->store('projects', 'public');
            } elseif ($request->boolean("remove_$field") && $project?->$field) {
                Project::deleteFile($project->$field);
                $data[$field] = null;
            }
        }

        return $data;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobOpening;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobOpeningController extends Controller
{
    public function index(): View
    {
        return view('admin.jobs.index', ['jobs' => JobOpening::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.jobs.form', [
            'job' => new JobOpening(['type' => 'Full-time', 'is_active' => true, 'sort_order' => (JobOpening::max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $job = JobOpening::create($this->validated($request));

        return redirect()->route('admin.jobs.index')->with('ok', "“{$job->title}” added.");
    }

    public function edit(JobOpening $job): View
    {
        return view('admin.jobs.form', compact('job'));
    }

    public function update(Request $request, JobOpening $job): RedirectResponse
    {
        $job->update($this->validated($request, $job));

        return redirect()->route('admin.jobs.index')->with('ok', "“{$job->title}” saved.");
    }

    public function destroy(JobOpening $job): RedirectResponse
    {
        $job->delete();

        return redirect()->route('admin.jobs.index')->with('ok', 'Job deleted.');
    }

    private function validated(Request $request, ?JobOpening $job = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('title'))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:160', Rule::unique('job_openings', 'slug')->ignore($job)],
            'category' => ['nullable', 'string', 'max:100'],
            'type' => ['required', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', 'string', 'max:50'],
            'sections' => ['nullable', 'array'],
            'sections.*.title' => ['nullable', 'string', 'max:150'],
            'sections.*.text' => ['nullable', 'string', 'max:5000'],
            'sections.*.items' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        // Bullet points come in one per line
        $sections = [];
        foreach ($data['sections'] ?? [] as $s) {
            $items = array_values(array_filter(array_map('trim', preg_split('/\R/', $s['items'] ?? ''))));
            if (filled($s['title'] ?? null) || filled($s['text'] ?? null) || $items) {
                $sections[] = ['title' => (string) ($s['title'] ?? ''), 'text' => (string) ($s['text'] ?? ''), 'items' => $items];
            }
        }
        $data['sections'] = $sections;
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}

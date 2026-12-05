<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', ['services' => Service::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['icon' => 'layers', 'is_active' => true, 'sort_order' => (Service::max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $service = Service::create($this->validated($request));

        return redirect()->route('admin.services.index')->with('ok', "“{$service->category}” added.");
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validated($request, $service));

        return redirect()->route('admin.services.index')->with('ok', "“{$service->category}” saved.");
    }

    public function destroy(Service $service): RedirectResponse
    {
        Storage::disk('public')->delete(array_filter([$service->image, $service->icon_image]));
        $service->delete();

        return redirect()->route('admin.services.index')->with('ok', 'Service deleted.');
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('category'))]);

        $data = $request->validate([
            'category' => ['required', 'string', 'max:100', Rule::in(array_filter([...Category::namesFor('service'), $service?->category]))],
            'slug' => ['required', 'string', 'max:120', Rule::unique('services', 'slug')->ignore($service)],
            'title' => ['required', 'string', 'max:255'],
            'icon' => ['required', Rule::in(array_keys(Service::ICONS))],
            'icon_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:1024'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'overview' => ['nullable', 'string', 'max:5000'],
            'challenge' => ['nullable', 'string', 'max:5000'],
            'features' => ['nullable', 'array'],
            'features.*.title' => ['nullable', 'string', 'max:255'],
            'features.*.text' => ['nullable', 'string', 'max:1000'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.question' => ['nullable', 'string', 'max:255'],
            'faqs.*.answer' => ['nullable', 'string', 'max:2000'],
            'deliverables' => ['nullable', 'string', 'max:5000'],
            'technologies' => ['nullable', 'string', 'max:2000'],
            'process' => ['nullable', 'array'],
            'process.*.title' => ['nullable', 'string', 'max:255'],
            'process.*.text' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        // Drop empty repeater rows
        $data['features'] = array_values(array_filter($data['features'] ?? [], fn ($f) => filled($f['title'] ?? null) || filled($f['text'] ?? null)));
        $data['faqs'] = array_values(array_filter($data['faqs'] ?? [], fn ($f) => filled($f['question'] ?? null) && filled($f['answer'] ?? null)));
        $data['process'] = array_values(array_filter($data['process'] ?? [], fn ($f) => filled($f['title'] ?? null) || filled($f['text'] ?? null)));
        // one item per line
        foreach (['deliverables', 'technologies'] as $field) {
            $data[$field] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($data[$field] ?? ''))), 'strlen'));
        }
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        foreach (['image', 'icon_image'] as $field) {
            unset($data[$field]);
            if ($request->hasFile($field)) {
                if ($service?->$field) {
                    Storage::disk('public')->delete($service->$field);
                }
                $data[$field] = $request->file($field)->store('services', 'public');
            } elseif ($request->boolean("remove_$field") && $service?->$field) {
                Storage::disk('public')->delete($service->$field);
                $data[$field] = null;
            }
        }

        return $data;
    }
}

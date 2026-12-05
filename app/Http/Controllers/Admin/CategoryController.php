<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(string $type): View
    {
        $model = $type === 'blog' ? BlogPost::class : Service::class;
        $counts = $model::query()->whereNotNull('category')
            ->select('category', DB::raw('count(*) as total'))->groupBy('category')->pluck('total', 'category');

        return view('admin.categories.index', [
            'type' => $type,
            'categories' => Category::ofType($type)->ordered()->get(),
            'counts' => $counts,
            'new' => new Category(['sort_order' => (Category::ofType($type)->max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $category = Category::create(['type' => $type] + $this->validated($request, $type));

        return redirect()->route('admin.categories.index', $type)->with('ok', "“{$category->name}” added.");
    }

    public function edit(string $type, Category $category): View
    {
        abort_unless($category->type === $type, 404);

        return view('admin.categories.edit', ['type' => $type, 'category' => $category, 'used' => $category->items()->count()]);
    }

    public function update(Request $request, string $type, Category $category): RedirectResponse
    {
        abort_unless($category->type === $type, 404);
        $data = $this->validated($request, $type, $category);

        DB::transaction(function () use ($category, $data) {
            if ($data['name'] !== $category->name) {
                $category->items()->update(['category' => $data['name']]); // rename on posts/services too
            }
            $category->update($data);
        });

        return redirect()->route('admin.categories.index', $type)->with('ok', "“{$category->name}” saved.");
    }

    public function destroy(string $type, Category $category): RedirectResponse
    {
        abort_unless($category->type === $type, 404);

        if ($used = $category->items()->count()) {
            return back()->with('error', "“{$category->name}” is used by {$used} {$category->itemLabel()}. Move them to another category first.");
        }
        $category->delete();

        return redirect()->route('admin.categories.index', $type)->with('ok', 'Category deleted.');
    }

    private function validated(Request $request, string $type, ?Category $category = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);
        $unique = fn ($column) => Rule::unique('categories', $column)->where('type', $type)->ignore($category);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', $unique('name')],
            'slug' => ['required', 'string', 'max:120', $unique('slug')],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['name'] = trim($data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}

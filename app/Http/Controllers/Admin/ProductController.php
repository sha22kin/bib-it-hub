<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', ['products' => Product::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'sort_order' => (Product::max('sort_order') ?? 0) + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = Product::create($this->validated($request));

        return redirect()->route('admin.products.index')->with('ok', "“{$product->name}” added.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('admin.products.index')->with('ok', "“{$product->name}” saved.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach (Product::IMAGES as $field) {
            Product::deleteFile($product->$field);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('ok', 'Product deleted.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('name'))]);

        $image = ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'];
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:160', Rule::unique('products', 'slug')->ignore($product)],
            'category' => ['nullable', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'summary' => ['nullable', 'string', 'max:500'],
            'overview' => ['nullable', 'string', 'max:10000'],
            'features' => ['nullable', 'array', 'max:30'],
            'features.*.title' => ['nullable', 'string', 'max:150'],
            'features.*.text' => ['nullable', 'string', 'max:500'],
            'modules' => ['nullable', 'string', 'max:3000'],
            'ideal_for' => ['nullable', 'string', 'max:3000'],
            'demo_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => $image,
            'gallery_1' => $image,
            'gallery_2' => $image,
        ]);

        $data['features'] = collect($data['features'] ?? [])
            ->map(fn ($f) => ['title' => trim((string) ($f['title'] ?? '')), 'text' => trim((string) ($f['text'] ?? ''))])
            ->filter(fn ($f) => $f['title'] !== '' || $f['text'] !== '')->values()->all();
        // one item per line
        foreach (['modules', 'ideal_for'] as $list) {
            $data[$list] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($data[$list] ?? ''))), 'strlen'));
        }
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        foreach (Product::IMAGES as $field) {
            unset($data[$field]);
            if ($request->hasFile($field)) {
                Product::deleteFile($product?->$field);
                $data[$field] = $request->file($field)->store('products', 'public');
            } elseif ($request->boolean("remove_$field") && $product?->$field) {
                Product::deleteFile($product->$field);
                $data[$field] = null;
            }
        }

        return $data;
    }
}

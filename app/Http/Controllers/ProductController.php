<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('pages.products', ['products' => Product::active()->ordered()->get()]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('pages.product-details', [
            'product' => $product,
            'related' => Product::active()->ordered()->whereKeyNot($product->id)->take(4)->get(),
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Our software products (texts in database/data/products.php). Edit them in Admin → Products. */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require database_path('data/products.php') as $i => $product) {
            Product::firstOrCreate(['slug' => Str::slug($product['name'])], $product + ['sort_order' => $i + 1]);
        }
    }
}

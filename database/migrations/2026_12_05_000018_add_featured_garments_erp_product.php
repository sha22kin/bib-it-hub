<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Adds the "featured" flag to products and creates Garments ERP as the featured product (shown first everywhere). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('is_active');
        });

        $data = collect(require database_path('data/products.php'))->firstWhere('name', 'Garments ERP');
        if (! $data || Product::query()->count() === 0) {
            return; // fresh install: ProductSeeder adds it
        }

        Product::query()->update(['is_featured' => false]);
        $product = Product::query()->firstOrNew(['slug' => 'garments-erp']);
        if (! $product->exists) {
            $product->fill($data);
        }
        $product->fill(['is_featured' => true, 'is_active' => true, 'sort_order' => 0])->save();
    }

    public function down(): void
    {
        Product::query()->where('slug', 'garments-erp')->delete();
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });
    }
};

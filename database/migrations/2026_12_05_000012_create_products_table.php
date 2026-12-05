<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('tagline')->nullable();
            $table->string('summary', 500)->nullable();
            $table->string('image')->nullable();
            $table->string('gallery_1')->nullable();
            $table->string('gallery_2')->nullable();
            $table->text('overview')->nullable();
            $table->json('features')->nullable();   // [{title, text}]
            $table->json('modules')->nullable();    // ["Sales", "Purchase", ...]
            $table->json('ideal_for')->nullable();  // ["Factories", "Shops", ...]
            $table->string('demo_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

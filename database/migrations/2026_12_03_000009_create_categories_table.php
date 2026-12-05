<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);          // blog | service
            $table->string('name', 100);
            $table->string('slug', 120);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['type', 'name']);
            $table->unique(['type', 'slug']);
        });

        // Bring over the categories already used by posts and services.
        $now = now();
        $import = function (string $type, $names) use ($now) {
            $names->filter()->unique()->values()->each(fn ($name, $i) => DB::table('categories')->insertOrIgnore([
                'type' => $type, 'name' => $name, 'slug' => Str::slug($name) ?: 'category-'.($i + 1),
                'sort_order' => $i + 1, 'created_at' => $now, 'updated_at' => $now,
            ]));
        };
        $import('service', DB::table('services')->orderBy('sort_order')->pluck('category'));
        $import('blog', DB::table('blog_posts')->orderBy('category')->pluck('category'));
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** Creates a category for every name already used by services and blog posts. Run after their seeders. */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $sync = function (string $type, $names) {
            $names->filter()->unique()->values()->each(function ($name, $i) use ($type) {
                Category::firstOrCreate(['type' => $type, 'name' => $name], ['slug' => Str::slug($name), 'sort_order' => $i + 1]);
            });
        };
        $sync('service', Service::orderBy('sort_order')->pluck('category'));
        $sync('blog', BlogPost::orderBy('category')->pluck('category'));
    }
}

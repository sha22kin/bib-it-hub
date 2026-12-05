<?php

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

/**
 * The template came with eight Lorem-ipsum services. Replace the ones that were never
 * edited (overview still starts with "Lorem ipsum") with the real IT services in
 * database/data/services.php, and tidy up the service categories.
 */
return new class extends Migration
{
    public function up(): void
    {
        $new = require database_path('data/services.php');
        $old = Service::where('overview', 'like', 'Lorem ipsum%')->orderBy('sort_order')->orderBy('id')->get();

        foreach ($old as $i => $service) {
            if (! isset($new[$i])) {
                break;
            }
            $slug = Str::slug($new[$i]['category']);
            if (Service::where('slug', $slug)->whereKeyNot($service->id)->exists()) {
                continue; // a real service already uses this name
            }
            $service->update(['slug' => $slug] + $new[$i]);
        }

        $used = Service::whereNotNull('category')->distinct()->pluck('category');
        foreach ($used as $i => $name) {
            Category::firstOrCreate(['type' => 'service', 'name' => $name], ['slug' => Str::slug($name), 'sort_order' => $i + 1]);
        }
        Category::where('type', 'service')->whereNotIn('name', $used)->delete();
    }

    public function down(): void
    {
        // content change only
    }
};

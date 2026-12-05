<?php

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

/**
 * Final service list: E-Commerce Development, Website Development, Custom Software
 * Development, Mobile App Development, UI/UX Design, Digital Marketing, SEO Services.
 * Renames the services written on 2026-12-03 (content kept) and removes
 * "Cloud & IT Support" if it was never edited.
 */
return new class extends Migration
{
    public function up(): void
    {
        $rename = [
            'e-commerce-solutions' => 'E-Commerce Development',
            'web-development' => 'Website Development',
            'custom-software' => 'Custom Software Development',
            'mobile-app-development' => 'Mobile App Development',
            'uiux-design' => 'UI/UX Design',
            'digital-marketing' => 'Digital Marketing',
            'seo-services' => 'SEO Services',
        ];

        $order = 1;
        foreach ($rename as $oldSlug => $name) {
            $service = Service::where('slug', $oldSlug)->first();
            if (! $service) {
                continue;
            }
            $slug = Str::slug(str_replace('/', ' ', $name));
            if (Service::where('slug', $slug)->whereKeyNot($service->id)->exists()) {
                continue;
            }
            $service->update(['slug' => $slug, 'category' => $name, 'sort_order' => $order++]);
        }

        // only if nobody changed it after it was written
        Service::where('slug', 'cloud-it-support')->where('updated_at', '<=', '2026-12-03 23:59:59')->delete();

        $used = Service::whereNotNull('category')->orderBy('sort_order')->pluck('category')->unique()->values();
        foreach ($used as $i => $name) {
            Category::updateOrCreate(['type' => 'service', 'name' => $name],
                ['slug' => Str::slug(str_replace('/', ' ', $name)), 'sort_order' => $i + 1]);
        }
        Category::where('type', 'service')->whereNotIn('name', $used)->delete();
    }

    public function down(): void {}
};

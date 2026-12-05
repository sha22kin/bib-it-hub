<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

/** Replace the template's "Softec data analytics" SEO texts, if they were never changed. */
return new class extends Migration
{
    public function up(): void
    {
        $replace = [
            'meta_title' => ['Softec - Data Analytics & Software Solutions', '{name} — Web, Software & Mobile App Development'],
            'meta_description' => ['Softec helps teams collect, analyse and act on their data with modern analytics and business software.',
                '{name} builds websites, custom software, mobile apps and online stores, and grows businesses with SEO and digital marketing.'],
            'meta_keywords' => ['data analytics, crm, software, saas',
                'web development, software company, mobile app development, ecommerce website, erp software, ui ux design, digital marketing, seo services'],
        ];
        $name = Setting::find('site_name')?->value ?: 'BIB IT HUB';

        foreach ($replace as $key => [$old, $new]) {
            $row = Setting::find($key);
            if ($row && $row->value === $old) { // only rows still holding the template text
                Setting::updateOrCreate(['key' => $key], ['value' => str_replace('{name}', $name, $new)]);
            }
        }
        Cache::forget('site_settings');
    }

    public function down(): void {}
};

<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** The company is "BIB IT HUB": fix the misspelt name and remove other companies' names left by the template. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (Setting::all() as $setting) {
            $value = preg_replace('/\bbibi\s+it\s+hub\b/i', 'BIB IT HUB', (string) $setting->value);
            $value = preg_replace('/\bSoftec\b/', 'BIB IT HUB', $value);
            if ($value !== $setting->value) {
                $setting->update(['value' => $value]);
            }
        }
        Setting::where('key', 'site_description')->where('value', 'Build a modern and creative website with BIB IT HUB')
            ->update(['value' => 'Websites, custom software, mobile apps and digital marketing — BIB IT HUB helps your business grow online.']);

        // the template's demo quote in blog posts
        foreach (DB::table('blog_posts')->where('body', 'like', '%softecagency%')->get(['id', 'body']) as $post) {
            DB::table('blog_posts')->where('id', $post->id)->update([
                'body' => str_replace(
                    ['The team at @softecagency is incredibly dedicated, knowledgeable, and helpful.', '-- Socrates'],
                    ['Good software is built around the people who use it.', '-- BIB IT HUB'],
                    $post->body
                ),
            ]);
        }

        // the template's demo projects (hidden) had made-up client names
        DB::table('projects')->whereIn('client', ['Lemon Inc.', 'Northwind', 'Bluebird', 'Acme Corp'])->update(['client' => null]);

        Cache::forget('site_settings');
        Cache::forget('page_content');
    }

    public function down(): void {}
};

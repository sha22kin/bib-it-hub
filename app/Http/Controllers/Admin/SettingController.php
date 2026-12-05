<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageTrimmer;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit(SiteSettings $site)
    {
        return view('admin.settings', ['values' => $site->all()]);
    }

    public function update(Request $request, SiteSettings $site)
    {
        $url = ['nullable', 'string', 'max:255', 'url:http,https'];
        $image = ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'];

        $rules = [
            'site_name' => ['required', 'string', 'max:60'],
            'site_description' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'map_url' => $url,
            'meta_title' => ['nullable', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'google_analytics' => ['nullable', 'string', 'max:40', 'regex:/^(G|UA|GT|AW)-[A-Z0-9-]+$/i'],
            'google_verification' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
            'logo_light' => $image,
            'logo_dark' => $image,
            'og_image' => $image,
            'favicon' => ['nullable', 'file', 'mimes:png,ico,jpg,jpeg,webp', 'max:512'],
        ];
        foreach (array_keys(SiteSettings::SOCIALS) as $key) {
            $rules[$key] = $url;
        }

        $data = $request->validate($rules, [
            'google_analytics.regex' => 'Google Analytics ID looks like G-XXXXXXX.',
            'google_verification.regex' => 'Paste only the content value of the verification tag.',
        ]);

        foreach (SiteSettings::IMAGES as $key) {
            unset($data[$key]);
            $current = $site->get($key);

            if ($request->hasFile($key)) {
                $this->deleteFile($current);
                $data[$key] = $request->file($key)->store('settings', 'public');
                if (in_array($key, ['logo_light', 'logo_dark'], true)) {
                    ImageTrimmer::trim(Storage::disk('public')->path($data[$key]));
                }
            } elseif ($request->boolean('remove_'.$key)) {
                $this->deleteFile($current);
                $data[$key] = null; // back to the template default
            }
        }

        $site->save($data);

        return redirect()->route('admin.settings.edit')->with('ok', 'Settings saved.');
    }

    /** Uploaded files only; template images under assets/ are never deleted. */
    private function deleteFile(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'assets/')) {
            Storage::disk('public')->delete($path);
        }
    }
}

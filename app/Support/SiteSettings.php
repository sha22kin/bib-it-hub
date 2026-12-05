<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Site-wide settings edited in Admin → Settings. Available in every view as $site.
 */
class SiteSettings
{
    public const CACHE_KEY = 'site_settings';

    public const DEFAULTS = [
        'site_name' => 'BIB IT HUB',
        'site_description' => 'Websites, custom software, mobile apps and digital marketing — BIB IT HUB helps your business grow online.',
        'logo_light' => 'assets/img/logo/logo-white.png',
        'logo_dark' => 'assets/img/logo/logo-black.png',
        'favicon' => 'assets/img/favicon.png',

        'phone' => null,
        'email' => null,
        'address' => null,
        'map_url' => null,

        'meta_title' => 'BIB IT HUB — Web, Software & Mobile App Development',
        'meta_description' => 'BIB IT HUB builds websites, custom software, mobile apps and online stores, and grows businesses with SEO and digital marketing.',
        'meta_keywords' => 'web development, software company, mobile app development, ecommerce, seo, digital marketing',
        'og_image' => null,
        'google_analytics' => null,
        'google_verification' => null,

        'facebook' => null,
        'twitter' => null,
        'instagram' => null,
        'linkedin' => null,
        'youtube' => null,
        'pinterest' => null,
        'dribbble' => null,
    ];

    /** Old template values that are not real contact details: treated as empty, so they are never shown. */
    public const PLACEHOLDERS = [
        'phone' => ['+806 (000) 88 99'],
        'email' => ['contact@info.com'],
        'address' => ['27 Division St, New York, NY 10002, USA'],
        'map_url' => ['https://www.google.com/maps/@23.506657,90.3443647,7z'],
        'facebook' => ['https://facebook.com', 'https://www.facebook.com'],
        'twitter' => ['https://twitter.com', 'https://x.com'],
        'instagram' => ['https://instagram.com', 'https://www.instagram.com'],
        'linkedin' => ['https://linkedin.com', 'https://www.linkedin.com'],
    ];

    /** Image settings: key => default asset path. */
    public const IMAGES = ['logo_light', 'logo_dark', 'favicon', 'og_image'];

    /** Social settings: key => [label, Font Awesome brand icon]. */
    public const SOCIALS = [
        'facebook' => ['Facebook', 'fa-facebook-f'],
        'twitter' => ['Twitter / X', 'fa-twitter'],
        'instagram' => ['Instagram', 'fa-instagram'],
        'linkedin' => ['LinkedIn', 'fa-linkedin-in'],
        'youtube' => ['YouTube', 'fa-youtube'],
        'pinterest' => ['Pinterest', 'fa-pinterest'],
        'dribbble' => ['Dribbble', 'fa-dribbble'],
    ];

    private ?array $values = null;

    public function all(): array
    {
        if ($this->values === null) {
            try {
                $stored = Cache::rememberForever(self::CACHE_KEY, fn () => Setting::pluck('value', 'key')->all());
            } catch (Throwable) {
                $stored = []; // table not migrated yet
            }
            $this->values = array_merge(self::DEFAULTS, array_intersect_key($stored, self::DEFAULTS));
            foreach (self::PLACEHOLDERS as $key => $fake) {
                if (in_array(rtrim(trim((string) $this->values[$key]), '/'), $fake, true)) {
                    $this->values[$key] = null;
                }
            }
        }

        return $this->values;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->all()[$key] ?? null;

        return $value === null || $value === '' ? $default : $value;
    }

    public function __get(string $key): mixed
    {
        return $this->get($key);
    }

    public function save(array $values): void
    {
        foreach ($values as $key => $value) {
            if (array_key_exists($key, self::DEFAULTS)) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }
        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->values = null;
    }

    public function fileUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'assets/') ? asset($path) : asset('storage/'.$path);
    }

    /** Saved image path, or the built-in default when the uploaded file is missing (e.g. not copied to the server). */
    private function existing(string $key): string
    {
        $path = (string) $this->get($key, self::DEFAULTS[$key]);

        if (! str_starts_with($path, 'assets/') && ! \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return self::DEFAULTS[$key];
        }

        return $path;
    }

    public function logoLight(): string
    {
        return $this->fileUrl($this->existing('logo_light'));
    }

    public function logoDark(): string
    {
        return $this->fileUrl($this->existing('logo_dark'));
    }

    public function faviconUrl(): string
    {
        return $this->fileUrl($this->existing('favicon'));
    }

    public function ogImageUrl(): ?string
    {
        return $this->fileUrl($this->get('og_image'));
    }

    /** True when at least one way to reach us (phone, email, address) is filled in. */
    public function hasContact(): bool
    {
        return (bool) ($this->get('phone') || $this->get('email') || $this->get('address'));
    }

    /** Link for the phone number: digits and a leading plus only. */
    public function phoneHref(): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', (string) $this->get('phone'));
    }

    /** Filled social links as [url, icon, label]. */
    public function socials(): array
    {
        $links = [];
        foreach (self::SOCIALS as $key => [$label, $icon]) {
            if ($url = $this->get($key)) {
                $links[] = [$url, $icon, $label];
            }
        }

        return $links;
    }

    /** "Page - Site name", or the SEO title when the page has none. */
    public function title(?string $page): string
    {
        $page = trim((string) $page);

        return $page === '' ? $this->get('meta_title', $this->get('site_name')) : $page.' - '.$this->get('site_name');
    }
}

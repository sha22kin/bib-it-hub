<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;

/**
 * Editable page texts (Admin → Page content). Defaults live in config/content.php,
 * edits are stored in the settings table as "content.{page}.{section}.{field}".
 * Shared with every view as $pc.
 */
class PageContent
{
    private const CACHE_KEY = 'page_content';

    private ?array $values = null;

    public function __construct(private SiteSettings $site) {}

    /** config/content.php */
    public static function pages(): array
    {
        return config('content');
    }

    /** Field spec for "page.section.field", or null. */
    public static function spec(string $key): ?array
    {
        [$page, $section, $field] = array_pad(explode('.', $key, 3), 3, null);

        return self::pages()[$page][2][$section][1][$field] ?? null;
    }

    /** Raw value: the saved one, or the default (strings / arrays for items). */
    public function raw(string $key): mixed
    {
        $stored = $this->stored();
        $spec = self::spec($key);

        if (array_key_exists($key, $stored)) {
            $value = $stored[$key];

            return ($spec[1] ?? null) === 'items' ? (json_decode((string) $value, true) ?: []) : (string) $value;
        }

        return $spec[2] ?? '';
    }

    /** Plain text with {site} filled in (escape it with {{ }}). */
    public function text(string $key): string
    {
        return $this->fill((string) $this->raw($key));
    }

    /**
     * Safe HTML for titles: new lines become <br>, [word] becomes a highlighted span.
     * $span: class for the highlight span. $lines: wrap each line (sprintf with %s).
     */
    public function html(string $key, string $span = '', ?string $line = null): HtmlString
    {
        return new HtmlString($this->format($this->text($key), $span, $line));
    }

    /** Same formatting for any string (used for list items). */
    public function format(string $text, string $span = '', ?string $line = null): string
    {
        $lines = preg_split('/\R/', trim($text));
        $out = [];
        foreach ($lines as $l) {
            $l = preg_replace('/\[(.+?)\]/u', '<span'.($span !== '' ? ' class="'.e($span).'"' : '').'>$1</span>', e(trim($l)));
            $out[] = $line ? sprintf($line, $l) : $l;
        }

        return implode(' <br />', $out);
    }

    /** "lines" field as an array of non-empty strings. */
    public function lines(string $key): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $this->text($key))), 'strlen'));
    }

    /** "items" field: list of rows with {site} filled in. */
    /** Client reviews without the "Sample Client" placeholders, so only real reviews are shown. */
    public function reviews(): array
    {
        return array_values(array_filter(
            $this->items('shared.testimonials.items'),
            fn (array $r) => trim((string) ($r['name'] ?? '')) !== '' && trim((string) ($r['name'] ?? '')) !== 'Sample Client',
        ));
    }

    public function items(string $key): array
    {
        $rows = $this->raw($key);

        return array_values(array_map(
            fn ($row) => array_map(fn ($v) => $this->fill((string) $v), (array) $row),
            is_array($rows) ? $rows : []
        ));
    }

    /** Save one page's fields (already validated: key => string|array). */
    public function save(array $values): void
    {
        foreach ($values as $key => $value) {
            if (! self::spec($key)) {
                continue;
            }
            Setting::updateOrCreate(['key' => "content.$key"], [
                'value' => is_array($value) ? json_encode(array_values($value), JSON_UNESCAPED_UNICODE) : $value,
            ]);
        }
        $this->flush();
    }

    /** Forget saved values for these keys (back to defaults). */
    public function reset(array $keys): void
    {
        Setting::whereIn('key', array_map(fn ($k) => "content.$k", $keys))->delete();
        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->values = null;
    }

    private function fill(string $text): string
    {
        return str_replace('{site}', (string) $this->site->site_name, $text);
    }

    private function stored(): array
    {
        if ($this->values === null) {
            try {
                $this->values = Cache::rememberForever(self::CACHE_KEY, fn () => Setting::where('key', 'like', 'content.%')
                    ->pluck('value', 'key')
                    ->mapWithKeys(fn ($v, $k) => [substr($k, 8) => $v])
                    ->all());
            } catch (\Throwable) {
                $this->values = []; // no database yet (fresh install)
            }
        }

        return $this->values;
    }
}

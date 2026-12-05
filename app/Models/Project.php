<?php

namespace App\Models;

use App\Models\Concerns\HasMediaPaths;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasMediaPaths;

    public const IMAGES = ['image', 'logo', 'gallery_1', 'gallery_2'];

    protected $fillable = [
        'slug', 'title', 'category', 'client', 'url', 'summary', 'image', 'logo', 'gallery_1', 'gallery_2',
        'overview', 'points', 'solution', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'points' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function imageUrl(): string
    {
        return self::fileUrl($this->image) ?? asset('assets/img/project/project-inner-4.jpg');
    }

    /** CSS class used by the isotope category filter. */
    public function filterClass(): string
    {
        return 'cat-'.(Str::slug((string) $this->category) ?: 'other');
    }

    /** Live link: only http(s); anything else gets https:// in front. */
    public function safeUrl(): ?string
    {
        if (! $this->url) {
            return null;
        }

        return preg_match('~^https?://~i', $this->url) ? $this->url : 'https://'.ltrim($this->url, '/');
    }
}

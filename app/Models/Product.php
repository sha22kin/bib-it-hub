<?php

namespace App\Models;

use App\Models\Concerns\HasMediaPaths;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Our ready-made software products (ERP, Hospital, CRM, ...). */
class Product extends Model
{
    use HasMediaPaths;

    public const IMAGES = ['image', 'gallery_1', 'gallery_2'];

    protected $fillable = [
        'slug', 'name', 'category', 'tagline', 'summary', 'image', 'gallery_1', 'gallery_2',
        'overview', 'features', 'modules', 'ideal_for', 'demo_url', 'sort_order', 'is_active', 'is_featured',
    ];

    protected $casts = [
        'features' => 'array',
        'modules' => 'array',
        'ideal_for' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Only one product is featured: featuring one un-features the rest. */
    protected static function booted(): void
    {
        static::saved(function (self $product) {
            if ($product->is_featured && ($product->wasRecentlyCreated || $product->wasChanged('is_featured'))) {
                static::query()->whereKeyNot($product->getKey())->where('is_featured', true)->update(['is_featured' => false]);
            }
        });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /** The highlighted product (Garments ERP), shown in the header, home, footer and page banners. Once per request. */
    public static function spotlight(): ?self
    {
        return once(fn () => static::active()->featured()->ordered()->first());
    }

    public function imageUrl(): string
    {
        return self::fileUrl($this->image) ?? asset('assets/img/products/smart-erp.jpg');
    }

    /** Demo link: only http(s); anything else gets https:// in front. */
    public function safeDemoUrl(): ?string
    {
        if (! $this->demo_url) {
            return null;
        }

        return preg_match('~^https?://~i', $this->demo_url) ? $this->demo_url : 'https://'.ltrim($this->demo_url, '/');
    }
}

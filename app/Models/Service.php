<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    /** Icons from the template (resources/views/partials/service-icons). */
    public const ICONS = [
        'layers' => 'Layers',
        'chart' => 'Chart',
        'database' => 'Database',
        'receipt' => 'Receipt',
        'apps' => 'Apps',
        'globe' => 'Globe',
    ];

    protected $fillable = [
        'slug', 'category', 'title', 'icon', 'icon_image', 'image',
        'overview', 'features', 'challenge', 'faqs', 'deliverables', 'process', 'technologies', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'faqs' => 'array',
        'deliverables' => 'array',
        'process' => 'array',
        'technologies' => 'array',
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
        if (! $this->image) {
            return asset('assets/img/service/sv-details-1.jpg');
        }

        // built-in images live in public/assets, uploads on the public disk
        return str_starts_with($this->image, 'assets/') ? asset($this->image) : asset('storage/'.$this->image);
    }

    public function iconImageUrl(): ?string
    {
        return $this->icon_image ? asset('storage/'.$this->icon_image) : null;
    }
}

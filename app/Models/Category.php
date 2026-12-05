<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Categories for blog posts and services. Posts/services keep the category *name*
 * in their own `category` column, so renaming here also renames it there.
 */
class Category extends Model
{
    public const TYPES = [
        'service' => ['Service categories', 'Service', 'services'],
        'blog' => ['Blog categories', 'Blog', 'posts'],
    ];

    protected $fillable = ['type', 'name', 'slug', 'sort_order'];

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /** Names for a form's select box. */
    public static function namesFor(string $type): array
    {
        return static::ofType($type)->ordered()->pluck('name')->all();
    }

    /** Posts or services that use this category. */
    public function items(): Builder
    {
        return ($this->type === 'blog' ? BlogPost::query() : Service::query())->where('category', $this->name);
    }

    public function itemLabel(): string
    {
        return self::TYPES[$this->type][2];
    }
}

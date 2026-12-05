<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasMediaPaths;

class TeamMember extends Model
{
    use HasMediaPaths;

    public const SOCIALS = [
        'facebook' => 'fa-facebook-f',
        'instagram' => 'fa-instagram',
        'twitter' => 'fa-twitter',
        'linkedin' => 'fa-linkedin-in',
    ];

    protected $fillable = [
        'slug', 'name', 'position', 'photo', 'detail_photo', 'role', 'experience', 'location', 'status',
        'skills', 'about', 'points', 'about_more', 'email', 'facebook', 'instagram', 'twitter', 'linkedin',
        'is_leader', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'skills' => 'array',
        'points' => 'array',
        'is_leader' => 'boolean',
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

    public function photoUrl(): string
    {
        return self::fileUrl($this->photo) ?? asset('assets/img/team/team-4-1.png');
    }

    public function detailPhotoUrl(): string
    {
        return self::fileUrl($this->detail_photo) ?? self::fileUrl($this->photo) ?? asset('assets/img/team/team-details-1.jpg');
    }

    /** @return list<array{0:string,1:string,2:int}> [href, icon class, template colour no.] for each filled link */
    public function socialLinks(): array
    {
        $links = [];
        $n = 0;
        foreach (self::SOCIALS as $field => $icon) {
            $n++;
            if ($this->$field) {
                $links[] = [self::safeUrl($this->$field), $icon, $n];
            }
        }

        return $links;
    }

    /** Only http(s) links or '#'; anything else gets https:// in front. */
    public static function safeUrl(string $url): string
    {
        $url = trim($url);

        return $url === '#' || preg_match('~^https?://~i', $url) ? $url : 'https://'.ltrim($url, '/');
    }
}

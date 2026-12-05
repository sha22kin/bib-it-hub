<?php

use App\Models\JobOpening;
use App\Models\TeamMember;
use Illuminate\Database\Migrations\Migration;

/**
 * The template came with made-up team members (Alexa Montes, Ravi Ganatra, ...) and job openings
 * in Newark / London. They are hidden (not deleted) so the site shows only real information.
 * Add your real team and jobs in Admin → Team / Careers, or switch these back on there.
 */
return new class extends Migration
{
    private const TEAM = ['alexa-montes', 'cohnor-delaney', 'imdat-cimsit', 'imdat-cimsit-2', 'imdat-cimsit-3', 'ravi-ganatra', 'trevor-philips', 'trian-dominguez'];

    private const JOBS = ['finance-executive', 'junior-copywriter', 'junior-frontend-developer', 'product-designer', 'software-engineer'];

    public function up(): void
    {
        TeamMember::query()->whereIn('slug', self::TEAM)->update(['is_active' => false]);
        JobOpening::query()->whereIn('slug', self::JOBS)
            ->whereIn('location', ['Newark, NJ', 'London, UK', 'Brooklyn, NY'])
            ->update(['is_active' => false]);
    }

    public function down(): void
    {
        TeamMember::query()->whereIn('slug', self::TEAM)->update(['is_active' => true]);
        JobOpening::query()->whereIn('slug', self::JOBS)->update(['is_active' => true]);
    }
};

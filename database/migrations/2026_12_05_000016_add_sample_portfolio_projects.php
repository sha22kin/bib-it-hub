<?php

use App\Models\Project;
use Database\Seeders\ProjectSeeder;
use Illuminate\Database\Migrations\Migration;

/** Hide the template's demo projects (if never edited) and add the company's sample projects. */
return new class extends Migration
{
    public function up(): void
    {
        Project::whereIn('slug', ['sales-dashboard', 'crm-platform', 'marketing-insights', 'finance-tracker'])
            ->where('summary', 'Automatically syncs across all your devices. You can also export data anytime.')
            ->update(['is_active' => false]);

        foreach (ProjectSeeder::rows() as $row) {
            Project::firstOrCreate(['slug' => $row['slug']], $row);
        }
    }

    public function down(): void {}
};

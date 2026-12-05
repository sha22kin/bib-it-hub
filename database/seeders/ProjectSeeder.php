<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

/** Sample portfolio projects (texts in database/data/projects.php). Edit them in Admin → Projects. */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::rows() as $row) {
            Project::firstOrCreate(['slug' => $row['slug']], $row);
        }
    }

    /** Ready-to-save rows with images, order and visibility. */
    public static function rows(): array
    {
        return array_map(fn (array $p, int $i) => $p + [
            'image' => "assets/img/project/work/{$p['slug']}.jpg",
            'gallery_1' => 'assets/img/project/project-img-1.jpg',
            'gallery_2' => 'assets/img/project/project-img-2.jpg',
            'sort_order' => $i + 1,
            'is_active' => true,
        ], $projects = require database_path('data/projects.php'), array_keys($projects));
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([ServiceSeeder::class, TeamMemberSeeder::class, JobOpeningSeeder::class, ProjectSeeder::class, BlogPostSeeder::class, CategorySeeder::class, ProductSeeder::class]);
    }
}

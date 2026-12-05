<?php

namespace Database\Seeders;

use App\Models\JobOpening;
use Illuminate\Database\Seeder;

class JobOpeningSeeder extends Seeder
{
    public function run(): void
    {
        $lorem = "There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum,anything embarrassing hidden.";

        $sections = [
            ['title' => 'Job Responsibilities', 'text' => $lorem, 'items' => []],
            ['title' => 'Job Requirements', 'text' => $lorem, 'items' => [
                '5+ years experience in backend engineering, Skilled in Python or Node',
                'Experience building and operating backend distributed systems',
                'Experience designing serverless architectures on AWS infrastructure',
            ]],
            ['title' => 'Our Benefits', 'text' => 'Now, the paradigm has shifted. The question is not why you should include a content marketing strategy.', 'items' => [
                'Flexible hours', 'Unlimited PTO', 'Medical insurance', 'Career growth',
            ]],
            ['title' => 'Education & Experience', 'text' => 'Bachelors Degree in Interaction, Graphic Design, Media Arts or similar.', 'items' => []],
        ];

        $jobs = [
            ['product-designer', 'Product Designer', 'Design', 'Newark, NJ', 'Senior'],
            ['software-engineer', 'Software Engineer', 'Developer', 'London, UK', 'Senior'],
            ['junior-frontend-developer', 'Junior Frontend Developer', 'Developer', 'Brooklyn, NY', 'Junior'],
            ['finance-executive', 'Finance Executive', 'Finance', 'Newark, NJ', 'Mid'],
            ['junior-copywriter', 'Junior Copywriter', 'Marketing', 'London, UK', 'Junior'],
        ];

        foreach ($jobs as $i => [$slug, $title, $category, $location, $level]) {
            JobOpening::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'category' => $category,
                'type' => 'Full-time',
                'location' => $location,
                'level' => $level,
                'sections' => $sections,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}

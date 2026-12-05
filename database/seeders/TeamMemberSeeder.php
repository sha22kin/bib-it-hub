<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['alexa-montes', 'Alexa Montes', 'Partner & COO', 1, true],
            ['ravi-ganatra', 'Ravi Ganatra', 'Designer', 2, true],
            ['imdat-cimsit', 'Imdat Cimsit', 'CEO & Founder', 3, true],
            ['imdat-cimsit-2', 'Imdat Cimsit', 'PHP Developer', 4, true],
            ['trevor-philips', 'Trevor Philips', 'Marketing Lead', 5, false],
            ['cohnor-delaney', 'Cohnor Delaney', 'Technology Officer', 6, false],
            ['trian-dominguez', 'Trian Dominguez', 'Visual designer', 7, false],
            ['imdat-cimsit-3', 'Imdat Cimsit', 'Marketing Lead', 8, false],
        ];

        foreach ($members as [$slug, $name, $position, $n, $leader]) {
            TeamMember::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'position' => $position,
                'photo' => "assets/img/team/team-4-$n.png",
                'detail_photo' => 'assets/img/team/team-details-1.jpg',
                'role' => 'Design',
                'experience' => '14 years',
                'location' => 'Newark, NJ',
                'status' => 'Looking for Work',
                'skills' => ['Interaction Design', 'User Research', 'Figma'],
                'about' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
                'points' => [
                    'Cras sed felis eget dolor aliquet. Morbi quis commodo odio',
                    'Pharetra vel turpis nunc eget lorem dolor. Quam vulputate dignissim',
                    'Vestibulum rhoncus est pellentesque et ullamcorper dignissim.',
                ],
                'about_more' => 'Cras sed felis eget dolor aliquet. Morbi quis commodo odio aenean sed adipiscing diam donec adipiscing. Nibh tellus molestie nunc non blandit massa enim nec. Ac feugiat sed lectus vestibulum mattis ullamcorper velit. Posuere morbi leo urna molestie.',
                'facebook' => '#',
                'instagram' => '#',
                'twitter' => '#',
                'linkedin' => '#',
                'is_leader' => $leader,
                'sort_order' => $n,
                'is_active' => true,
            ]);
        }
    }
}

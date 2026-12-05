<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/** The company's services (texts in database/data/services.php). Edit them in Admin → Services. */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require database_path('data/services.php') as $i => $service) {
            Service::firstOrCreate(
                ['slug' => Str::slug(str_replace('/', ' ', $service['category']))],
                $service + ['sort_order' => $i + 1]
            );
        }
    }
}

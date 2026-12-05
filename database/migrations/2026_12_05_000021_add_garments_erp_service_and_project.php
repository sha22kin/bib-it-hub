<?php

use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

/** Garments ERP becomes the first service and the first portfolio project. */
return new class extends Migration
{
    public function up(): void
    {
        $data = collect(require database_path('data/services.php'))->firstWhere('category', 'Garments ERP Development');
        $service = Service::firstOrNew(['slug' => Str::slug($data['category'])]);
        if (! $service->exists) {
            $service->fill($data + ['is_active' => true]);
        }
        $service->sort_order = 0;
        $service->save();

        $project = Project::where('slug', 'garments-erp-system')->first();
        if ($project) {
            if ($project->image === 'assets/img/project/work/garments-erp-system.jpg') {
                $project->image = 'assets/img/products/garments-erp.jpg';
                $project->gallery_1 = 'assets/img/products/garments-erp-2.jpg';
                $project->gallery_2 = 'assets/img/products/garments-erp-3.jpg';
            }
            if ($project->category === 'Software') {
                $project->category = 'Garments ERP';
            }
            $project->sort_order = 0;
            $project->save();
        }
    }

    public function down(): void {}
};

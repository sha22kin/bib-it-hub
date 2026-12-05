<?php

use App\Models\Service;
use Illuminate\Database\Migrations\Migration;

/** Give each service its built-in cover image (public/assets/img/services), unless one was uploaded. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (Service::whereNull('image')->get() as $service) {
            if (is_file(public_path("assets/img/services/{$service->slug}.jpg"))) {
                $service->update(['image' => "assets/img/services/{$service->slug}.jpg"]);
            }
        }
    }

    public function down(): void {}
};

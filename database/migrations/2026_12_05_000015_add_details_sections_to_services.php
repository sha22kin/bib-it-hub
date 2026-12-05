<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** "What's included", "How we work" and "Technologies" on the service details page. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->json('deliverables')->nullable()->after('faqs');
            $table->json('process')->nullable()->after('deliverables');
            $table->json('technologies')->nullable()->after('process');
        });

        // Fill the built-in services with their default texts.
        foreach (require database_path('data/services.php') as $service) {
            DB::table('services')
                ->where('slug', Str::slug(str_replace('/', ' ', $service['category'])))
                ->update([
                    'deliverables' => json_encode($service['deliverables'] ?? [], JSON_UNESCAPED_UNICODE),
                    'process' => json_encode($service['process'] ?? [], JSON_UNESCAPED_UNICODE),
                    'technologies' => json_encode($service['technologies'] ?? [], JSON_UNESCAPED_UNICODE),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['deliverables', 'process', 'technologies']);
        });
    }
};

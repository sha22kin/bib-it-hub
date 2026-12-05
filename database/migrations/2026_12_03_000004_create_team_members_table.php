<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('position');
            $table->string('photo')->nullable();
            $table->string('detail_photo')->nullable();
            $table->string('role')->nullable();
            $table->string('experience')->nullable();
            $table->string('location')->nullable();
            $table->string('status')->nullable();
            $table->json('skills')->nullable();
            $table->text('about')->nullable();
            $table->json('points')->nullable();
            $table->text('about_more')->nullable();
            $table->string('email')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->boolean('is_leader')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};

<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StorageFallbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_files_are_served_without_the_storage_link(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('settings/logo.png', 'PNGDATA');

        $this->get('/storage/settings/logo.png')->assertOk();
        $this->get('/storage/settings/missing.png')->assertNotFound();
        $this->get('/storage/../.env')->assertNotFound();
    }

    public function test_missing_uploaded_logo_falls_back_to_the_default(): void
    {
        Storage::fake('public');
        Setting::create(['key' => 'logo_dark', 'value' => 'settings/not-uploaded.png']);

        $this->get('/')->assertOk()
            ->assertSee('assets/img/logo/logo-black.png', false)
            ->assertDontSee('not-uploaded.png', false);
    }
}

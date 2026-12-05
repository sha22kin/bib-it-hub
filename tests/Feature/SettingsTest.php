<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    private function valid(array $extra = []): array
    {
        return array_merge([
            'site_name' => 'Acme Labs',
            'site_description' => 'We make rockets & more.',
            'phone' => '+880 1700-000000',
            'email' => 'hello@acme.test',
            'address' => 'Dhaka, Bangladesh',
            'map_url' => 'https://maps.google.com/?q=dhaka',
            'meta_title' => 'Acme Labs - Rockets',
            'meta_description' => 'Best rockets in town.',
            'meta_keywords' => 'rockets, space',
            'google_analytics' => 'G-ABC123',
            'google_verification' => 'verify-me_123',
            'facebook' => 'https://facebook.com/acme',
            'twitter' => '',
            'instagram' => '',
            'linkedin' => 'https://linkedin.com/company/acme',
            'youtube' => 'https://youtube.com/@acme',
            'pinterest' => '',
            'dribbble' => '',
        ], $extra);
    }

    public function test_defaults_render_without_saved_settings(): void
    {
        $this->get('/contact')->assertOk()
            ->assertSee('<title>Contact - BIB IT HUB</title>', false)
            ->assertSee('assets/img/logo/logo-white.png', false)
            ->assertSee('assets/img/favicon.png', false);
        $this->get('/')->assertSee('<title>BIB IT HUB — Web, Software &amp; Mobile App Development</title>', false);
    }

    public function test_admin_can_update_settings_and_site_uses_them(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->get('/admin/settings')->assertOk()->assertSee('Social links');

        $this->put('/admin/settings', $this->valid([
            'logo_light' => UploadedFile::fake()->image('white.png', 200, 50),
            'favicon' => UploadedFile::fake()->image('fav.png', 32, 32),
        ]))->assertRedirect('/admin/settings');

        $site = app(SiteSettings::class);
        Storage::disk('public')->assertExists($site->logo_light);
        Storage::disk('public')->assertExists($site->favicon);

        $this->get('/')->assertOk()
            ->assertSee('<title>Acme Labs - Rockets</title>', false)
            ->assertSee('<meta name="description" content="Best rockets in town." />', false)
            ->assertSee('content="rockets, space"', false)
            ->assertSee('googletagmanager.com/gtag/js?id=G-ABC123', false)
            ->assertSee('content="verify-me_123"', false)
            ->assertSee('storage/'.$site->logo_light, false)
            ->assertSee('storage/'.$site->favicon, false)
            ->assertSee('We make rockets &amp; more.', false)
            ->assertSee('href="tel:+8801700000000"', false)
            ->assertSee('mailto:hello@acme.test', false)
            ->assertSee('https://facebook.com/acme', false)
            ->assertSee('fa-youtube', false)
            ->assertDontSee('fab fa-twitter', false)
            ->assertDontSee('fab fa-pinterest', false);

        $this->get('/about')->assertSee('<title>About - Acme Labs</title>', false);
        $this->get('/contact')->assertSee('Dhaka, Bangladesh')->assertSee('https://maps.google.com/?q=dhaka', false);
        $this->get('/admin')->assertSee('Acme Labs');
    }

    public function test_page_meta_description_overrides_default(): void
    {
        $this->seed(\Database\Seeders\BlogPostSeeder::class);
        $post = \App\Models\BlogPost::first();

        $this->get('/blog/'.$post->slug)->assertOk()
            ->assertSee('<title>'.e($post->title).' - BIB IT HUB</title>', false)
            ->assertSee('property="og:image" content="'.$post->imageUrl().'"', false);
    }

    public function test_uploaded_logo_can_be_reset_to_default(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->put('/admin/settings', $this->valid(['logo_dark' => UploadedFile::fake()->image('d.png')]));
        $path = app(SiteSettings::class)->logo_dark;
        Storage::disk('public')->assertExists($path);

        $this->put('/admin/settings', $this->valid(['remove_logo_dark' => '1']));
        Storage::disk('public')->assertMissing($path);
        $this->get('/about')->assertSee('assets/img/logo/logo-black.png', false);
    }

    public function test_invalid_values_are_rejected(): void
    {
        $this->actingAs($this->admin());

        $this->put('/admin/settings', $this->valid([
            'site_name' => '',
            'facebook' => 'javascript:alert(1)',
            'google_analytics' => '"><script>',
            'email' => 'nope',
        ]))->assertSessionHasErrors(['site_name', 'facebook', 'google_analytics', 'email']);
    }

    public function test_non_admin_cannot_open_settings(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/settings')->assertForbidden();
        $this->put('/admin/settings', $this->valid())->assertForbidden();
    }
}

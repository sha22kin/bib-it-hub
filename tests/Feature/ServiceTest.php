<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceSeeder::class);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_service_page_lists_active_services_from_database(): void
    {
        Service::where('slug', 'digital-marketing')->update(['is_active' => false]);

        $this->get('/service')->assertOk()
            ->assertSee('Website Development')
            ->assertSee(route('service.show', 'website-development'), false)
            ->assertDontSee(route('service.show', 'digital-marketing'), false);
    }

    public function test_details_page_shows_the_service(): void
    {
        $this->get('/service/e-commerce-development')->assertOk()
            ->assertSee('E-Commerce Development')
            ->assertSee('Why Choose')
            ->assertSee('What’s Included')
            ->assertSee('Courier booking and order tracking')
            ->assertSee('How We Work')
            ->assertSee('Plan the Store')
            ->assertSee('WooCommerce')
            ->assertSee('Which payment methods can I accept?');
    }

    public function test_hidden_or_unknown_service_is_404(): void
    {
        Service::where('slug', 'e-commerce-development')->update(['is_active' => false]);

        $this->get('/service/e-commerce-development')->assertNotFound();
        $this->get('/service/nope')->assertNotFound();
    }

    public function test_old_service_details_link_opens_first_service(): void
    {
        $this->get('/service-details')->assertRedirect('/service/garments-erp-development');
    }

    public function test_service_is_in_main_menu(): void
    {
        $this->get('/about')->assertSee('<a href="'.route('service').'">Services </a>', false)
            ->assertSee('<li><a href="'.route('service.show', 'seo-services').'">SEO Services </a></li>', false); // dropdown
    }

    public function test_admin_can_add_edit_and_delete_a_service(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        Category::create(['type' => 'service', 'name' => 'Web Design', 'slug' => 'web-design']);

        $this->get('/admin/services')->assertOk()->assertSee('Website Development');
        $this->get('/admin/services/create')->assertOk();

        $this->post('/admin/services', [
            'category' => 'Web Design',
            'title' => 'Beautiful websites',
            'icon' => 'globe',
            'overview' => 'We build sites.',
            'features' => [['title' => 'Fast:', 'text' => 'Loads quickly.'], ['title' => '', 'text' => '']],
            'faqs' => [['question' => 'How long?', 'answer' => 'Two weeks.']],
            'deliverables' => "Responsive design

  Admin panel  ",
            'process' => [['title' => 'Discover', 'text' => 'We listen.'], ['title' => '', 'text' => '']],
            'technologies' => "Laravel
React",
            'is_active' => '1',
            'sort_order' => 9,
            'image' => UploadedFile::fake()->image('hero.jpg'),
        ])->assertRedirect('/admin/services');

        $service = Service::where('slug', 'web-design')->firstOrFail();
        $this->assertCount(1, $service->features);
        $this->assertSame(['Responsive design', 'Admin panel'], $service->deliverables);
        $this->assertSame([['title' => 'Discover', 'text' => 'We listen.']], $service->process);
        $this->assertSame(['Laravel', 'React'], $service->technologies);
        Storage::disk('public')->assertExists($service->image);

        $this->get('/service/web-design')->assertOk()->assertSee('We build sites.')->assertSee('How long?')->assertSee('Admin panel')->assertSee('We listen.');
        $this->get('/service')->assertSee('Web Design')->assertSee('We build sites.');

        $this->get("/admin/services/{$service->id}/edit")->assertOk();
        $this->put("/admin/services/{$service->id}", [
            'category' => 'Web Design', 'slug' => 'web-design', 'title' => 'New title', 'icon' => 'apps', 'is_active' => '0',
        ])->assertRedirect('/admin/services');
        $this->assertFalse($service->fresh()->is_active);
        $this->get('/service/web-design')->assertNotFound();

        $image = $service->image;
        $this->delete("/admin/services/{$service->id}")->assertRedirect('/admin/services');
        $this->assertModelMissing($service);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_slug_must_be_unique_and_icon_valid(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/services', ['category' => 'Website Development', 'title' => 'x', 'icon' => 'evil'])
            ->assertSessionHasErrors(['slug', 'icon']);
    }

    public function test_non_admin_cannot_manage_services(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/services')->assertForbidden();
    }
}

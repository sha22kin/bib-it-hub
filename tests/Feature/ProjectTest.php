<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProjectSeeder::class);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_menu_shows_our_project_instead_of_portfolio(): void
    {
        $this->get('/')->assertSee('<li><a href="'.route('project').'">Projects </a></li>', false)
            ->assertDontSee('Portfoilo')
            ->assertDontSee('Project Details');
    }

    public function test_project_page_lists_active_projects_with_filters(): void
    {
        Project::where('slug', 'food-delivery-app')->update(['is_active' => false]);

        $this->get('/project')->assertOk()
            ->assertSee('Fashion E-commerce Store')
            ->assertSee('col-xl-3', false) // 4 per row
            ->assertSee('data-filter=".cat-mobile-app"', false)
            ->assertSee('grid-item cat-software', false)
            ->assertSee(route('project.show', 'garments-erp-system'), false)
            ->assertDontSee('Food Delivery App');
    }

    public function test_details_page_shows_project(): void
    {
        Project::where('slug', 'garments-erp-system')->update(['url' => 'example.com', 'client' => 'Northwind']);

        $this->get('/project/garments-erp-system')->assertOk()
            ->assertSee('<h4 class="pd-details-title">Garments ERP System </h4>', false)
            ->assertSee('Northwind')
            ->assertSee('href="https://example.com"', false)
            ->assertSee('More Projects')
            ->assertSee(route('project.show', 'fashion-ecommerce-store'), false);
    }

    public function test_hidden_or_unknown_project_is_404(): void
    {
        Project::where('slug', 'garments-erp-system')->update(['is_active' => false]);

        $this->get('/project/garments-erp-system')->assertNotFound();
        $this->get('/project/nope')->assertNotFound();
    }

    public function test_admin_can_add_edit_and_delete_a_project(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->get('/admin/projects')->assertOk()->assertSee('Fashion E-commerce Store');
        $this->get('/admin/projects/create')->assertOk();

        $this->post('/admin/projects', [
            'title' => 'School App',
            'category' => 'Mobile',
            'summary' => 'An app for schools.',
            'points' => ['Attendance', ''],
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('main.jpg'),
            'gallery_1' => UploadedFile::fake()->image('g1.jpg'),
        ])->assertRedirect('/admin/projects');

        $project = Project::where('slug', 'school-app')->firstOrFail();
        $this->assertSame(['Attendance'], $project->points);
        Storage::disk('public')->assertExists([$project->image, $project->gallery_1]);

        $this->get('/project')->assertSee('An app for schools.')->assertSee('data-filter=".cat-mobile"', false);
        $this->get('/project/school-app')->assertOk()->assertSee('Attendance');

        $this->get("/admin/projects/{$project->id}/edit")->assertOk();
        $this->put("/admin/projects/{$project->id}", ['title' => 'School App', 'slug' => 'school-app', 'remove_gallery_1' => '1'])
            ->assertRedirect('/admin/projects');
        $fresh = $project->fresh();
        $this->assertFalse($fresh->is_active);
        $this->assertNull($fresh->gallery_1);
        Storage::disk('public')->assertMissing($project->gallery_1);

        $this->delete("/admin/projects/{$project->id}")->assertRedirect('/admin/projects');
        $this->assertModelMissing($project);
        Storage::disk('public')->assertMissing($project->image);
    }

    public function test_non_admin_cannot_manage_projects(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/projects')->assertForbidden();
    }
}

<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\BlogPostSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ServiceSeeder::class, BlogPostSeeder::class, CategorySeeder::class]);
    }

    public function test_admin_sees_both_category_lists_and_sidebar_links(): void
    {
        $this->actingAs($this->admin());
        $blog = Category::ofType('blog')->first();
        $service = Category::ofType('service')->first();

        $this->get('/admin/categories/blog')->assertOk()->assertSee($blog->name)
            ->assertSee('Blog categories')
            ->assertSee('nav-group open', false) // Blog group is expanded on its categories page
            ->assertSee(route('admin.categories.index', 'service'), false);
        $this->get('/admin/categories/service')->assertOk()->assertSee($service->name);
        $this->get('/admin/categories/other')->assertNotFound();
    }

    public function test_admin_can_add_rename_and_delete_a_category(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/categories/blog', ['name' => 'Laravel Tips'])
            ->assertRedirect('/admin/categories/blog');
        $cat = Category::where('name', 'Laravel Tips')->firstOrFail();
        $this->assertSame(['blog', 'laravel-tips'], [$cat->type, $cat->slug]);

        // duplicate name in the same type is rejected, but fine for the other type
        $this->post('/admin/categories/blog', ['name' => 'Laravel Tips'])->assertSessionHasErrors('name');
        $this->post('/admin/categories/service', ['name' => 'Laravel Tips'])->assertSessionHasNoErrors();

        $this->get("/admin/categories/blog/{$cat->id}/edit")->assertOk();
        $this->get("/admin/categories/service/{$cat->id}/edit")->assertNotFound();

        $this->put("/admin/categories/blog/{$cat->id}", ['name' => 'PHP Tips', 'sort_order' => 3])->assertRedirect();
        $this->assertSame('PHP Tips', $cat->fresh()->name);

        $this->delete("/admin/categories/blog/{$cat->id}")->assertRedirect();
        $this->assertModelMissing($cat);
    }

    public function test_renaming_updates_posts_and_services(): void
    {
        $this->actingAs($this->admin());
        $post = BlogPost::whereNotNull('category')->first();
        $cat = Category::ofType('blog')->where('name', $post->category)->firstOrFail();
        $count = BlogPost::where('category', $cat->name)->count();

        $this->put("/admin/categories/blog/{$cat->id}", ['name' => 'Renamed Blog Cat'])->assertRedirect();
        $this->assertSame($count, BlogPost::where('category', 'Renamed Blog Cat')->count());
        $this->assertSame('Renamed Blog Cat', $post->fresh()->category);

        $service = Service::first();
        $scat = Category::ofType('service')->where('name', $service->category)->firstOrFail();
        $this->put("/admin/categories/service/{$scat->id}", ['name' => 'Renamed Service Cat'])->assertRedirect();
        $this->assertSame('Renamed Service Cat', $service->fresh()->category);
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin());
        $service = Service::first();
        $cat = Category::ofType('service')->where('name', $service->category)->firstOrFail();

        $this->delete("/admin/categories/service/{$cat->id}")->assertSessionHas('error');
        $this->assertModelExists($cat);
    }

    public function test_post_form_only_accepts_listed_categories(): void
    {
        $this->actingAs($this->admin());
        $name = Category::ofType('blog')->value('name');

        $this->get('/admin/posts/create')->assertOk()->assertSee('<option value="'.e($name).'"', false);

        $this->post('/admin/posts', ['title' => 'Bad cat', 'category' => 'Not A Category'])
            ->assertSessionHasErrors('category');
        $this->post('/admin/services', ['title' => 'Bad', 'category' => 'Nope'])
            ->assertSessionHasErrors('category');
    }

    public function test_non_admin_cannot_manage_categories(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/admin/categories/blog')->assertForbidden();
        $this->post('/admin/categories/blog', ['name' => 'X'])->assertForbidden();
    }
}

<?php

namespace Tests\Feature;

use App\Models\JobOpening;
use App\Models\User;
use Database\Seeders\JobOpeningSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(JobOpeningSeeder::class);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_career_and_about_pages_list_open_jobs(): void
    {
        JobOpening::where('slug', 'finance-executive')->update(['is_active' => false]);

        $this->get('/career')->assertOk()
            ->assertSee('Software Engineer')
            ->assertSee(route('career.show', 'software-engineer'), false)
            ->assertDontSee('Finance Executive');
        $this->get('/about')->assertSee('Junior Copywriter')->assertDontSee('Finance Executive');
    }

    public function test_no_jobs_message_and_hidden_sections(): void
    {
        JobOpening::query()->delete();

        $this->get('/career')->assertOk()->assertSee('No open positions right now')->assertSee('Send Your CV');
        $this->get('/about')->assertOk()->assertDontSee('Join our Growing Team');
        $this->get('/career-details')->assertRedirect('/career');
    }

    public function test_details_page_shows_job_and_other_jobs(): void
    {
        $this->get('/career/software-engineer')->assertOk()
            ->assertSee('<h4 class="career-details-title">Software Engineer </h4>', false)
            ->assertSee('Unlimited PTO')
            ->assertSee('name="position" value="Software Engineer"', false)
            ->assertSee(route('career.show', 'product-designer'), false)
            ->assertDontSee('alt-color-orange" href="'.route('career.show', 'software-engineer').'"', false);
    }

    public function test_hidden_or_unknown_job_is_404_and_old_link_redirects(): void
    {
        JobOpening::where('slug', 'product-designer')->update(['is_active' => false]);

        $this->get('/career/product-designer')->assertNotFound();
        $this->get('/career/nope')->assertNotFound();
        $this->get('/career-details')->assertRedirect('/career/software-engineer');
    }

    public function test_career_is_only_in_footer_not_header_menu(): void
    {
        $html = $this->get('/')->getContent();
        $menu = substr($html, strpos($html, 'id="mobile-menu"'), 3000);

        $this->assertStringNotContainsString(route('career'), substr($menu, 0, strpos($menu, '</nav>')));
        $this->assertStringContainsString('<a href="'.route('career').'">Careers</a>', substr($html, strpos($html, '<footer')));
    }

    public function test_admin_can_add_edit_and_delete_a_job(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin/jobs')->assertOk()->assertSee('Product Designer');
        $this->get('/admin/jobs/create')->assertOk();

        $this->post('/admin/jobs', [
            'title' => 'Laravel Developer',
            'category' => 'Developer',
            'type' => 'Remote',
            'location' => 'Dhaka, BD',
            'level' => 'Mid',
            'sections' => [
                ['title' => 'What you will do', 'text' => 'Build APIs.', 'items' => "Write tests\r\n\r\nReview code\n"],
                ['title' => '', 'text' => '', 'items' => ''],
            ],
            'is_active' => '1',
        ])->assertRedirect('/admin/jobs');

        $job = JobOpening::where('slug', 'laravel-developer')->firstOrFail();
        $this->assertCount(1, $job->sections);
        $this->assertSame(['Write tests', 'Review code'], $job->sections[0]['items']);

        $this->get('/career/laravel-developer')->assertOk()->assertSee('Build APIs.')->assertSee('Review code')->assertSee('Dhaka, BD');

        $this->get("/admin/jobs/{$job->id}/edit")->assertOk()->assertSee("Write tests\nReview code");
        $this->put("/admin/jobs/{$job->id}", ['title' => 'Laravel Developer', 'slug' => 'laravel-developer', 'type' => 'Full-time'])
            ->assertRedirect('/admin/jobs');
        $this->assertFalse($job->fresh()->is_active);
        $this->get('/career/laravel-developer')->assertNotFound();

        $this->delete("/admin/jobs/{$job->id}")->assertRedirect('/admin/jobs');
        $this->assertModelMissing($job);
    }

    public function test_non_admin_cannot_manage_jobs(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/jobs')->assertForbidden();
    }
}

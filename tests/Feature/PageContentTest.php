<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageContentTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_pages_show_default_content_with_site_name(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->get('/')->assertOk()
            ->assertSee('Websites, custom software, mobile apps')
            ->assertSee('Smart <span>Digital</span>', false)              // [word] gets the highlight colour
            ->assertSee('Website Development')                              // first services from the database
            ->assertSee('Simple <span>Process</span>, Strong Results', false)
            ->assertDontSee('{site}');
        $this->get('/about')->assertOk()->assertSee('About')->assertSee('How Our Journey Started')->assertDontSee('Lorem ipsum');
        $this->get('/service')->assertOk()->assertSee('How long does a project take?')->assertSee('Ready to grow your business?');
        $this->get('/contact')->assertOk()->assertSee('Head Office')
            ->assertSee('<option value="Website Development"', false); // subject list = services
    }

    public function test_admin_can_edit_and_reset_page_content(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin/content/home')->assertOk()->assertSee('Hero (top banner)')->assertSee('Page content');
        $this->get('/admin/content/nope')->assertNotFound();

        $this->put('/admin/content/home', [
            'hero' => ['title' => "Hello\n[World] <b>x</b>", 'text' => 'Welcome to {site}', 'button_1' => 'Go', 'button_2' => ''],
            'stats' => ['items' => [
                ['number' => '7', 'suffix' => '+', 'label' => "Big\nWins"],
                ['number' => '', 'suffix' => '', 'label' => ''], // empty rows are dropped
            ]],
        ])->assertRedirect('/admin/content/home');

        $this->get('/')->assertSee('Welcome to '.app(\App\Support\SiteSettings::class)->site_name)
            ->assertSee('&lt;b&gt;x&lt;/b&gt;', false)           // HTML is escaped
            ->assertSee('<span class="bib-stat__num">7+</span>', false)
            ->assertSee('Big Wins')
            ->assertDontSee('Our Services</a>', false);          // empty button hidden

        $this->post('/admin/content/home/hero/reset')->assertRedirect('/admin/content/home');
        $this->get('/')->assertSee('Websites, custom software, mobile apps');
        $this->get('/')->assertSee('<span class="bib-stat__num">7+</span>', false); // other sections kept
    }

    public function test_testimonials_and_faq_lists_are_editable(): void
    {
        $this->actingAs($this->admin());

        $this->put('/admin/content/shared', ['testimonials' => ['items' => [
            ['name' => 'Rahim Uddin', 'role' => 'CEO, Shop BD', 'quote' => 'Great team!'],
        ]]])->assertRedirect();
        $this->put('/admin/content/service', ['faq' => ['items' => [['question' => 'Do you work weekends?', 'answer' => 'Yes.']]]]);

        $this->get('/')->assertSee('Rahim Uddin')->assertSee('>RU<', false)->assertDontSee('Sample Client');
        $this->get('/service')->assertSee('Do you work weekends?')->assertDontSee('How long does a project take?');

        $this->put('/admin/content/shared', ['testimonials' => ['items' => []]]);
        $this->get('/')->assertDontSee('tp-testimonial-area', false); // no reviews → section hidden
    }

    public function test_non_admin_cannot_edit_content(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/admin/content/home')->assertForbidden();
        $this->put('/admin/content/home', [])->assertForbidden();
    }
}

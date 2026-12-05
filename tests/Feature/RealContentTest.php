<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Support\SiteSettings;
use Database\Seeders\ProductSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The site shows only real information: no template placeholders, sample reviews or made-up numbers. */
class RealContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ServiceSeeder::class, ProductSeeder::class]);
    }

    private function saveSettings(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        app(SiteSettings::class)->flush();
    }

    public function test_template_contact_placeholders_are_never_shown(): void
    {
        $this->saveSettings([
            'phone' => '+806 (000) 88 99', 'email' => 'contact@info.com',
            'address' => '27 Division St, New York, NY 10002, USA', 'facebook' => 'https://facebook.com',
        ]);

        foreach (['/', '/contact'] as $url) {
            $this->get($url)->assertOk()
                ->assertDontSee('+806 (000) 88 99')
                ->assertDontSee('contact@info.com')
                ->assertDontSee('Division St')
                ->assertDontSee('href="https://facebook.com"', false);
        }
        $this->get('/contact')->assertDontSee('Prefer to talk directly?');
    }

    public function test_real_contact_details_are_shown(): void
    {
        $this->saveSettings(['phone' => '+880 1700-000000', 'email' => 'hello@bibithub.com', 'address' => 'Dhaka, Bangladesh']);

        $this->get('/')->assertSee('+880 1700-000000')->assertSee('hello@bibithub.com')->assertSee('Dhaka, Bangladesh');
        $this->get('/contact')->assertSee('Prefer to talk directly?')->assertSee('mailto:hello@bibithub.com', false);
    }

    public function test_sample_reviews_are_hidden(): void
    {
        $this->get('/')->assertOk()->assertDontSee('Sample Client')->assertDontSee('bib-reviews', false);
        $this->get('/service')->assertOk()->assertDontSee('Sample Client');
    }

    public function test_home_numbers_are_counted_from_the_site(): void
    {
        $products = Product::active()->count();
        $services = Service::active()->count();
        $modules = count(Product::spotlight()->modules);

        $this->get('/')->assertOk()
            ->assertSee('<span class="bib-stat__num">'.$products.'</span>', false)
            ->assertSee('<span class="bib-stat__num">'.$services.'</span>', false)
            ->assertSee('<span class="bib-stat__num">'.$modules.'</span>', false)
            ->assertDontSee('250+')
            ->assertDontSee('98%');
    }

    public function test_home_has_industries_tabs_work_models_faq_and_articles(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Software Built For', false)
            ->assertSee('data-tab="ind-0"', false)
            ->assertSee(route('products.show', 'garments-erp'), false)
            ->assertSee('Choose How We', false)
            ->assertSee('class="bib-faq__item"', false)
            ->assertSee('Why Garments Factories Need an ERP')
            ->assertSee('data-explorer', false)
            ->assertSee('assets/js/bib.js', false);
    }

    public function test_about_shows_industries_instead_of_client_logos(): void
    {
        $this->get('/about')->assertOk()
            ->assertSee('Industries We Serve')
            ->assertDontSee('brand-inner-1.png', false)
            ->assertDontSee('250');
    }

    public function test_team_link_is_hidden_without_members(): void
    {
        TeamMember::query()->delete();

        $this->get('/')->assertDontSee('>Team</a>', false);
        $this->get('/team')->assertOk()->assertSee('Team profiles are coming soon');
    }

    public function test_career_page_has_no_template_text(): void
    {
        $this->get('/career')->assertOk()
            ->assertSee('Why Join Us')
            ->assertDontSee('Lemon')
            ->assertDontSee('Avalance')
            ->assertDontSee('ipsum');
    }
}

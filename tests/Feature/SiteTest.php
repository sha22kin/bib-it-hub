<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([\Database\Seeders\ServiceSeeder::class, \Database\Seeders\TeamMemberSeeder::class, \Database\Seeders\JobOpeningSeeder::class, \Database\Seeders\ProjectSeeder::class, \Database\Seeders\BlogPostSeeder::class]);
    }

    public static function pages(): array
    {
        return array_map(fn ($p) => [$p], [
            '/', '/about', '/service', '/service/website-development', '/team', '/team/alexa-montes', '/project', '/project/garments-erp-system',
            '/integrations', '/career', '/career/product-designer', '/blog', '/blog/designing-the-kids-space-universe',
            '/contact', '/sign-in', '/register',
        ]);
    }

    #[DataProvider('pages')]
    public function test_page_renders(string $url): void
    {
        $this->get($url)->assertOk()->assertSee('assets/css/style.css', false);
    }

    public function test_unknown_page_uses_template_404(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('Oops.! Page Not Found!');
    }

    public function test_contact_form_is_saved(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => 'Rahim', 'email' => 'rahim@example.com', 'phone' => '01700000000',
            'inquiry' => '01 Year', 'message' => 'Hello',
        ])->assertRedirect()->assertSessionHas('status_contact');

        $this->assertDatabaseHas('contact_messages', ['email' => 'rahim@example.com', 'message' => 'Hello']);
    }

    public function test_contact_form_validation_errors_are_shown(): void
    {
        $this->from('/contact')->post('/contact', ['name' => ''])->assertRedirect('/contact');
        $this->get('/contact')->assertSee('id="contact-status"', false);
    }

    public function test_newsletter_subscription_is_saved_once(): void
    {
        $this->from('/')->post('/newsletter', ['email' => 'A@Example.com'])->assertSessionHas('status_newsletter');
        $this->from('/')->post('/newsletter', ['email' => 'a@example.com']);

        $this->assertDatabaseCount('newsletter_subscribers', 1);
    }

    public function test_job_application_is_saved_with_cv(): void
    {
        Storage::fake('local');

        $this->from('/career/product-designer')->post('/career-details/apply', [
            'position' => 'Product Designer', 'name' => 'Karim', 'email' => 'karim@example.com',
            'phone' => '0180', 'address' => 'Dhaka', 'linkedin' => 'linkedin.com/in/karim',
            'website' => 'karim.dev', 'experience' => '02 Year', 'expected_salary' => '50000',
            'work_authorized' => '1', 'note' => 'Hire me', 'cv' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('status_career');

        $this->assertDatabaseHas('job_applications', ['email' => 'karim@example.com', 'work_authorized' => true, 'needs_sponsorship' => false]);
        $this->get('/career/product-designer')->assertSee('style="display: block;"', false);
    }

    public function test_blog_comment_is_saved(): void
    {
        $this->from('/blog/designing-the-kids-space-universe')->post('/blog/comments', [
            'post' => 'designing-the-kids-space-universe', 'name' => 'Jamal', 'email' => 'jamal@example.com',
            'website' => '', 'comment' => 'Nice post', 'agree' => '1',
        ])->assertSessionHas('status_comment');

        $this->assertDatabaseHas('blog_comments', ['post' => 'designing-the-kids-space-universe', 'comment' => 'Nice post']);
    }

    public function test_register_login_logout(): void
    {
        $this->post('/register', ['name' => 'Emon', 'email' => 'new@example.com', 'password' => 'secret123'])
            ->assertRedirect('/');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/sign-in', ['email' => 'new@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email', null, 'auth');
        $this->assertGuest();

        $this->post('/sign-in', ['email' => 'new@example.com', 'password' => 'secret123'])->assertRedirect('/');
        $this->assertAuthenticatedAs(User::where('email', 'new@example.com')->first());
    }
}

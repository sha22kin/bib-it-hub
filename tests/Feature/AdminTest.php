<?php

namespace Tests\Feature;

use App\Models\BlogComment;
use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_guests_are_sent_to_sign_in(): void
    {
        $this->get('/admin')->assertRedirect('/sign-in');
    }

    public function test_normal_users_are_blocked(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_admin_login_lands_on_dashboard(): void
    {
        $admin = $this->admin();
        $this->post('/sign-in', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/admin');
    }

    public function test_all_admin_pages_render(): void
    {
        $admin = $this->admin();
        $msg = ContactMessage::create(['name' => 'A', 'email' => 'a@x.com', 'phone' => '1', 'message' => 'Hi']);
        $app = JobApplication::create(['position' => 'P', 'name' => 'B', 'email' => 'b@x.com', 'phone' => '1', 'address' => 'D',
            'linkedin' => 'l', 'website' => 'w', 'expected_salary' => '1', 'note' => 'n']);
        BlogComment::create(['post' => 'blog-details', 'name' => 'C', 'email' => 'c@x.com', 'comment' => 'Nice']);
        NewsletterSubscriber::create(['email' => 's@x.com']);

        $this->actingAs($admin);
        foreach (['/admin', '/admin/messages', '/admin/applications', '/admin/comments', '/admin/comments?status=pending',
                     '/admin/subscribers', '/admin/users', "/admin/messages/{$msg->id}", "/admin/applications/{$app->id}"] as $url) {
            $this->get($url)->assertOk();
        }

        $this->assertNotNull($msg->fresh()->read_at);
        $this->assertNotNull($app->fresh()->read_at);
        $this->get('/admin/subscribers/export')->assertOk()->assertDownload('subscribers.csv');
    }

    public function test_admin_actions(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $comment = BlogComment::create(['post' => 'blog-details', 'name' => 'C', 'email' => 'c@x.com', 'comment' => 'Nice']);
        $msg = ContactMessage::create(['name' => 'A', 'email' => 'a@x.com', 'phone' => '1', 'message' => 'Hi']);

        $this->actingAs($admin);

        $this->patch("/admin/comments/{$comment->id}/toggle");
        $this->assertTrue($comment->fresh()->approved);

        $this->patch("/admin/users/{$user->id}/admin");
        $this->assertTrue($user->fresh()->is_admin);

        $this->patch("/admin/users/{$admin->id}/admin")->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->is_admin);

        $this->delete("/admin/messages/{$msg->id}");
        $this->assertModelMissing($msg);
    }
}

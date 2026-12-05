<?php

namespace Tests\Feature;

use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\BlogPostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BlogPostSeeder::class);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_menu_has_single_blog_link(): void
    {
        $this->get('/')->assertSee('<li><a href="'.route('blog').'">Blog </a></li>', false)
            ->assertDontSee('Blog List')
            ->assertDontSee('Blog Details 02');
    }

    public function test_blog_page_lists_published_posts_with_slider_and_filters(): void
    {
        BlogPost::where('slug', 'designing-the-kids-space-universe')->update(['is_active' => false]);
        BlogPost::where('slug', 'project-management-at-your-fingertips')->update(['published_at' => now()->addWeek()]);

        $this->get('/blog')->assertOk()
            ->assertSee('How Chatbots Can Help You Drive More Sales')
            ->assertSee('blog-grid-slider-title', false)
            ->assertSee('data-filter=".cat-marketing"', false)
            ->assertDontSee('Designing the Kids Space Universe')
            ->assertDontSee('Project Management at Your fingertips.');
    }

    public function test_search_category_and_tag_filters(): void
    {
        $this->get('/blog?s=chatbots')->assertOk()
            ->assertSee('How Chatbots Can Help You Drive More Sales')
            ->assertDontSee('Typing Tutorials For Kids And Beginners')
            ->assertDontSee('blog-grid-slider-title', false);

        $this->get('/blog?category=Business')->assertSee('Project Management at Your fingertips.')
            ->assertDontSee('Leveraging Feedback on Insights best.');

        $this->get('/blog?tag=Resources')->assertSee('Leveraging Feedback on Insights best.');
        $this->get('/blog?s=nothing-matches-this')->assertSee('No posts found.');
        $this->get('/blog-list?s=chatbots')->assertRedirect('/blog?s=chatbots');
    }

    public function test_pagination(): void
    {
        foreach (range(1, 6) as $i) {
            BlogPost::create(['slug' => "extra-$i", 'title' => "Extra post $i", 'is_active' => true, 'published_at' => '2020-01-0'.$i]);
        }

        $this->get('/blog')->assertSee('basic-pagination', false)->assertDontSee('Extra post 1 ');
        $this->get('/blog?page=2')->assertSee('Extra post 1 ');
    }

    public function test_details_page_renders_body_and_sidebar(): void
    {
        $this->get('/blog/leveraging-feedback-on-insights')->assertOk()
            ->assertSee('<h3 class="blog-details-banner-title">Leveraging Feedback on Insights best. </h3>', false)
            ->assertSee('<h4 class="postbox__details-title post-h4">The History Of Web Design</h4>', false)
            ->assertSee('<li><i class="fal fa-check"></i>Say goodbye to bank fees.</li>', false)
            ->assertSee('BIB IT HUB')
            ->assertSee('postbox__details-img-box', false)
            ->assertSee('Previous post')
            ->assertSee('Related Posts')
            ->assertSee(route('blog', ['category' => 'Marketing']), false)
            ->assertSee('name="post" value="leveraging-feedback-on-insights"', false);
    }

    public function test_plain_text_body_is_escaped(): void
    {
        BlogPost::where('slug', 'leveraging-feedback-on-insights')->update(['body' => "Hello <script>alert(1)</script>\n\n- <b>x</b>"]);

        $this->get('/blog/leveraging-feedback-on-insights')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;', false);
    }

    public function test_editor_html_body_is_cleaned_and_styled(): void
    {
        BlogPost::where('slug', 'leveraging-feedback-on-insights')->update(['body' => implode('', [
            '<h2>Big title</h2><p>Some <strong>bold</strong> and <a href="https://example.com">link</a>.</p>',
            '<script>alert(1)</script><p><img src="x.png" onerror="alert(2)"><a href="javascript:alert(3)">bad</a></p>',
            '<ul><li>One</li></ul><blockquote>Be kind.</blockquote><blockquote>-- Socrates</blockquote>',
            '<p>[gallery]</p><p>After gallery</p>',
        ])]);

        $html = $this->get('/blog/leveraging-feedback-on-insights')->assertOk()->getContent();
        $this->assertStringContainsString('<h2 class="postbox__details-title post-h2">Big title</h2>', $html);
        $this->assertStringContainsString('<strong>bold</strong>', $html);
        $this->assertStringContainsString('<li><i class="fal fa-check"></i>One</li>', $html);
        $this->assertStringContainsString('postbox__details-qoute', $html);
        $this->assertMatchesRegularExpression('#<p>Be kind\.\s*</p>\s*<span>Socrates\s*</span>#', $html);
        $this->assertStringNotContainsString('alert(', $html);
        $this->assertStringNotContainsString('onerror', $html);
        // gallery placed where [gallery] was, before the text after it
        $this->assertLessThan(strpos($html, 'After gallery'), strpos($html, 'postbox__details-img-box'));
    }

    public function test_admin_editor_saves_clean_html_and_uploads_images(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $post = BlogPost::where('slug', 'leveraging-feedback-on-insights')->first();

        $this->get("/admin/posts/{$post->id}/edit")->assertOk()
            ->assertSee('tinymce.min.js', false)
            ->assertSee('&lt;h4&gt;The History Of Web Design&lt;/h4&gt;', false); // old body converted for the editor

        $this->put("/admin/posts/{$post->id}", [
            'title' => $post->title, 'category' => $post->category,
            'body' => '<p onclick="x()">Hi <em>there</em></p><script>bad()</script>',
        ])->assertRedirect('/admin/posts');
        $this->assertSame('<p>Hi <em>there</em></p>', $post->fresh()->body);

        $url = $this->post('/admin/posts/upload-image', ['image' => UploadedFile::fake()->image('a.png')])
            ->assertOk()->json('url');
        $this->assertStringStartsWith('/storage/blog/content/', $url);
        Storage::disk('public')->assertExists(substr($url, strlen('/storage/')));

        $this->post('/admin/posts/upload-image', ['image' => UploadedFile::fake()->create('a.php', 1)], ['Accept' => 'application/json'])
            ->assertStatus(422);
    }

    public function test_only_approved_comments_show_and_comment_needs_real_post(): void
    {
        BlogComment::create(['post' => 'leveraging-feedback-on-insights', 'name' => 'Ayesha', 'email' => 'a@x.com', 'comment' => 'Great read'])
            ->forceFill(['approved' => true])->save();
        BlogComment::create(['post' => 'leveraging-feedback-on-insights', 'name' => 'Spammer', 'email' => 's@x.com', 'comment' => 'Buy now']);

        $this->get('/blog/leveraging-feedback-on-insights')
            ->assertSee('1 Comment')->assertSee('Great read')->assertDontSee('Buy now');

        $this->post('/blog/comments', ['post' => 'no-such-post', 'name' => 'X', 'email' => 'x@x.com', 'comment' => 'Hi', 'agree' => '1'])
            ->assertSessionHasErrors('post', null, 'comment');
    }

    public function test_hidden_scheduled_or_unknown_post_is_404_and_old_links_redirect(): void
    {
        BlogPost::where('slug', 'designing-the-kids-space-universe')->update(['is_active' => false]);
        BlogPost::where('slug', 'project-management-at-your-fingertips')->update(['published_at' => now()->addDay()]);

        $this->get('/blog/designing-the-kids-space-universe')->assertNotFound();
        $this->get('/blog/project-management-at-your-fingertips')->assertNotFound();
        $this->get('/blog/nope')->assertNotFound();
        $this->get('/blog-details')->assertRedirect('/blog/'.BlogPost::active()->latestFirst()->value('slug'));
    }

    public function test_admin_can_write_edit_and_delete_a_post(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        Category::create(['type' => 'blog', 'name' => 'News', 'slug' => 'news']);

        $this->get('/admin/posts')->assertOk()->assertSee('How Chatbots Can Help You Drive More Sales');
        $this->get('/admin/posts/create')->assertOk();

        $this->post('/admin/posts', [
            'title' => 'Hello Dhaka',
            'category' => 'News',
            'tags' => 'Laravel, News, Laravel',
            'excerpt' => 'First post.',
            'body' => "## Welcome\nWe are live.\n\n- One\n- Two",
            'author_name' => 'Emon',
            'is_active' => '1',
            'is_featured' => '1',
            'published_at' => now()->toDateString(),
            'image' => UploadedFile::fake()->image('card.jpg'),
        ])->assertRedirect('/admin/posts');

        $post = BlogPost::where('slug', 'hello-dhaka')->firstOrFail();
        $this->assertSame(['Laravel', 'News'], $post->tags);
        Storage::disk('public')->assertExists($post->image);

        $this->get('/blog')->assertSee('Hello Dhaka');
        $this->get('/blog/hello-dhaka')->assertOk()->assertSee('<h4 class="postbox__details-title post-h4">Welcome</h4>', false)->assertSee('We are live.');

        BlogComment::create(['post' => 'hello-dhaka', 'name' => 'A', 'email' => 'a@x.com', 'comment' => 'Hi']);
        $this->put("/admin/posts/{$post->id}", ['title' => 'Hello Dhaka', 'slug' => 'hello-bangladesh'])->assertRedirect('/admin/posts');
        $this->assertFalse($post->fresh()->is_active);
        $this->assertDatabaseHas('blog_comments', ['post' => 'hello-bangladesh']);

        $this->post('/admin/posts', ['title' => 'x', 'slug' => 'comments'])->assertSessionHasErrors('slug');

        $image = $post->image;
        $this->delete("/admin/posts/{$post->id}")->assertRedirect('/admin/posts');
        $this->assertModelMissing($post);
        $this->assertDatabaseMissing('blog_comments', ['post' => 'hello-bangladesh']);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_non_admin_cannot_manage_posts(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/posts')->assertForbidden();
    }
}

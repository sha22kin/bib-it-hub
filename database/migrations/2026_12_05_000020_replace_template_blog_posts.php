<?php

use App\Models\BlogPost;
use Illuminate\Database\Migrations\Migration;

/**
 * Hides the template's placeholder blog posts (lorem-style text, made-up authors) and adds
 * real articles written for BIB IT HUB (database/data/blog_posts.php). Edit them in Admin → Blog.
 */
return new class extends Migration
{
    private const TEMPLATE = [
        '2023-professional-year-in-review', 'leveraging-feedback-on-insights', 'typing-tutorials-for-kids-and-beginners',
        'project-management-at-your-fingertips', 'designing-the-kids-space-universe', 'how-chatbots-can-help-you-drive-more-sales',
    ];

    public function up(): void
    {
        BlogPost::query()->whereIn('slug', self::TEMPLATE)->where('body', 'like', '%The History Of Web Design%')->update(['is_active' => false, 'is_featured' => false]);

        $dates = ['2026-12-03', '2026-11-28', '2026-11-22', '2026-11-15', '2026-11-08', '2026-11-01'];
        foreach (require database_path('data/blog_posts.php') as $i => $post) {
            BlogPost::query()->firstOrCreate(['slug' => $post['slug']], [
                'title' => $post['title'],
                'category' => $post['category'],
                'excerpt' => $post['excerpt'],
                'image' => "assets/img/blog/bib/{$post['slug']}-thumb.jpg",
                'cover' => "assets/img/blog/bib/{$post['slug']}.jpg",
                'body' => $post['body'],
                'tags' => $post['tags'],
                'author_name' => 'BIB IT HUB Team',
                'author_role' => 'Software & IT Company',
                'author_avatar' => 'assets/img/blog/bib/author-bib.png',
                'author_bio' => 'Practical guides from the BIB IT HUB team on websites, software, ERP and digital marketing.',
                'is_featured' => $post['featured'],
                'is_active' => true,
                'published_at' => $dates[$i] ?? now()->toDateString(),
            ]);
        }
    }

    public function down(): void
    {
        BlogPost::query()->whereIn('slug', array_column(require database_path('data/blog_posts.php'), 'slug'))->delete();
        BlogPost::query()->whereIn('slug', self::TEMPLATE)->update(['is_active' => true]);
    }
};

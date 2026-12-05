<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $body = <<<'TXT'
## The History Of Web Design
While you want your sales team to be spending most of their time prospecting and selling, making sure they have the time and space to keep the CRM up to date is critical. Remember to factor in time for admin tasks when setting goals and benchmarks for them. Provide extra support where you can to ensure your sales team is spending.
Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day going forward, a new normal that has evolved.!

- Say goodbye to bank fees.
- Leverage agile frameworks to provide
- Capitalize on low hanging fruit
- Deposit funds easily, securely.

## How to Update your Theme
Felis morbi ut tristique aliquam libero. Eget purus, enim, nunc, quis tempor sed. Sed nec eget nibh et Ut eros, sagittis tellus dui congue. Aliquam laoreet nullam amet eget. In tincidunt diam tempor sed auctor odio vitae sem lobortis.

[gallery]

Felis morbi ut tristique aliquam libero. Eget purus, enim, nunc, quis tempor sed. Sed nec eget nibh et Ut eros, sagittis tellus dui congue. Aliquam laoreet nullam amet eget. In tincidunt diam tempor sed auctor odio vitae sem lobortis. Est turpis odio vitae sem lobortis.

> “Good software is built around the people who use it.
> -- BIB IT HUB

Ex erat referrentur vis. Nec ad consul molestie, eu tritani aliquando referrentur pro, erroribus gloriatur sed at. Eu illud dicam impetus ius. Cum graece fierent abhorreant id, eu veri dicta ubique vel. Ut his error similique. Ei vim blandit mediocrem, quo elaboraret quaerendum et.
TXT;

        $posts = [
            ['2023-professional-year-in-review', '2023 Professional Year In Review', 'Marketing', '2023-04-12', 1, 'Hilary Ouse', true],
            ['leveraging-feedback-on-insights', 'Leveraging Feedback on Insights best.', 'Resources', '2023-07-12', 2, 'Rudra Ghosh', true],
            ['typing-tutorials-for-kids-and-beginners', 'Typing Tutorials For Kids And Beginners', 'Crm Software', '2023-04-28', 3, 'Geraldine', true],
            ['project-management-at-your-fingertips', 'Project Management at Your fingertips.', 'Business', '2023-04-27', 4, 'Helen M.', false],
            ['designing-the-kids-space-universe', 'Designing the Kids Space Universe', 'Development', '2023-04-26', 5, 'R. Jones', false],
            ['how-chatbots-can-help-you-drive-more-sales', 'How Chatbots Can Help You Drive More Sales', 'Designing', '2023-04-25', 6, 'Frank P. Miller', false],
        ];

        foreach ($posts as [$slug, $title, $category, $date, $n, $author, $featured]) {
            BlogPost::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'category' => $category,
                'excerpt' => 'From publishing content and videos to acquire leads to gaining audience insights and making personalized content, content marketing.',
                'image' => "assets/img/blog/blog-grid-$n.jpg",
                'cover' => $featured ? 'assets/img/blog/inner-blog-'.($n).'.png' : 'assets/img/blog/blog-details-1.jpg',
                'gallery_1' => 'assets/img/blog/blog-details-2.jpg',
                'gallery_2' => 'assets/img/blog/blog-details-3.jpg',
                'body' => $body,
                'tags' => ['Development', 'Technology', $category],
                'author_name' => $author,
                'author_role' => 'Founder & CEO Dulalix',
                'author_avatar' => "assets/img/avata/avata-$n.png",
                'author_bio' => 'Ex erat referrentur vis. Nec ad consul molestie, eu tritani aliquando referrentur pro, erroribus gloriatur sed at.!',
                'is_featured' => $featured,
                'is_active' => true,
                'published_at' => $date,
            ]);
        }
    }
}

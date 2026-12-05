<?php

/*
| Extra details-page content for each service, keyed by category name and merged
| into database/data/services.php. Edit later in Admin → Services.
| deliverables[]: what the client gets · process[]: [title, text] steps · technologies[]
*/

return [
    'Garments ERP Development' => [
        'deliverables' => [
            'Garments ERP set up for your factory and users',
            'Merchandising, TNA, costing and BOM',
            'Store, inventory and purchase requisitions',
            'Line-wise cutting, sewing and finishing production',
            'Commercial: PI, export LC, BTB LC and shipping documents',
            'HR, attendance, piece-rate payroll and compliance reports',
            'Accounts and owner dashboard',
            'Data migration, floor-by-floor training and support',
        ],
        'process' => [
            ['title' => 'Factory Study', 'text' => 'We visit your factory and map how orders, materials and production move today.'],
            ['title' => 'Set Up & Adjust', 'text' => 'We configure the modules, reports and approvals around your process.'],
            ['title' => 'Data & Training', 'text' => 'We move your existing data and train each department on the floor.'],
            ['title' => 'Go Live & Support', 'text' => 'Start module by module, with our team beside you after launch.'],
        ],
        'technologies' => ['Laravel', 'PHP', 'MySQL', 'Vue.js', 'REST API', 'Android', 'Cloud / Local Server'],
    ],
    'E-Commerce Development' => [
        'deliverables' => [
            'Custom storefront design for your brand',
            'Product catalogue with categories, variants and search',
            'Cart, checkout and order confirmation by SMS / email',
            'bKash, Nagad, card and cash-on-delivery payments',
            'Courier booking and order tracking',
            'Admin dashboard for products, stock, orders and customers',
            'Coupons, flash sales and discount rules',
            'Facebook Pixel, Google Analytics and SEO setup',
        ],
        'process' => [
            ['title' => 'Plan the Store', 'text' => 'We list your products, payment and delivery options and design the shopping journey.'],
            ['title' => 'Design & Build', 'text' => 'A fast, mobile-first store with a simple dashboard to run it.'],
            ['title' => 'Add Products & Test', 'text' => 'We upload your products and test every order, payment and courier step.'],
            ['title' => 'Launch & Grow', 'text' => 'Go live, train your team and keep improving with marketing tools.'],
        ],
        'technologies' => ['Laravel', 'WooCommerce', 'Shopify', 'React', 'MySQL', 'bKash API', 'SSLCommerz', 'Courier APIs'],
    ],
    'Website Development' => [
        'deliverables' => [
            'Custom design that matches your brand',
            'Responsive layout for mobile, tablet and desktop',
            'Easy admin panel to update pages, blog and services',
            'Contact forms, WhatsApp and live chat integration',
            'On-page SEO, sitemap and Google Analytics',
            'SSL certificate, speed optimisation and backups',
            'Domain, hosting and business email setup',
            'Free training and post-launch support',
        ],
        'process' => [
            ['title' => 'Discover', 'text' => 'We learn about your business, customers and goals, and plan the pages.'],
            ['title' => 'Design', 'text' => 'You review the design in Figma and we refine it until it feels right.'],
            ['title' => 'Develop', 'text' => 'We build a fast, secure website with an admin panel and clean code.'],
            ['title' => 'Launch & Support', 'text' => 'We go live, train your team and stay with you for updates.'],
        ],
        'technologies' => ['Laravel', 'WordPress', 'React', 'Next.js', 'Tailwind CSS', 'Bootstrap', 'MySQL', 'Cloudflare'],
    ],
    'Custom Software Development' => [
        'deliverables' => [
            'Requirement analysis and workflow mapping',
            'ERP, POS, inventory, HR, school or hospital modules',
            'Role-based users and permissions',
            'Dashboards and printable / Excel reports',
            'SMS, email and payment gateway integration',
            'Data migration from Excel or your old system',
            'Cloud or local server installation',
            'User training, documentation and maintenance',
        ],
        'process' => [
            ['title' => 'Analyse', 'text' => 'We study how your business runs and agree on the features and timeline.'],
            ['title' => 'Prototype', 'text' => 'Clickable screens let your team try the workflow before we code it.'],
            ['title' => 'Build in Sprints', 'text' => 'We deliver working parts every couple of weeks for your feedback.'],
            ['title' => 'Deploy & Train', 'text' => 'We install the software, move your data and train every user.'],
        ],
        'technologies' => ['Laravel', 'PHP', 'Node.js', 'Vue.js', 'React', 'MySQL', 'PostgreSQL', 'REST API'],
    ],
    'Mobile App Development' => [
        'deliverables' => [
            'App design for Android and iOS',
            'One cross-platform codebase built with Flutter',
            'Login, profiles and push notifications',
            'Online payments, maps and live tracking',
            'Admin panel to manage users, content and orders',
            'Testing on real devices',
            'Google Play and App Store publishing',
            'Updates and support after launch',
        ],
        'process' => [
            ['title' => 'Idea & Scope', 'text' => 'We shape your idea into a clear feature list and screen flow.'],
            ['title' => 'UI/UX Design', 'text' => 'Simple, beautiful screens you can test as a prototype.'],
            ['title' => 'Development', 'text' => 'We build the app and its admin panel with regular test builds.'],
            ['title' => 'Publish', 'text' => 'We submit the app to the stores and monitor it after launch.'],
        ],
        'technologies' => ['Flutter', 'Dart', 'React Native', 'Kotlin', 'Swift', 'Firebase', 'Laravel API', 'Google Maps'],
    ],
    'UI/UX Design' => [
        'deliverables' => [
            'User research and competitor review',
            'User flows and wireframes',
            'High-fidelity designs for web and mobile',
            'Clickable Figma prototype',
            'Design system: colours, typography and components',
            'Logo and brand guideline (on request)',
            'Developer-ready files and assets',
            'Usability review of your existing product',
        ],
        'process' => [
            ['title' => 'Research', 'text' => 'We talk to your users and look at what works in your market.'],
            ['title' => 'Wireframe', 'text' => 'We plan the structure and flow of every screen.'],
            ['title' => 'Design', 'text' => 'Pixel-perfect, on-brand screens with a consistent design system.'],
            ['title' => 'Prototype & Test', 'text' => 'We test with real users and polish before handing over to developers.'],
        ],
        'technologies' => ['Figma', 'FigJam', 'Adobe Illustrator', 'Photoshop', 'Adobe XD', 'Maze', 'Lottie'],
    ],
    'Digital Marketing' => [
        'deliverables' => [
            'Marketing strategy and audience research',
            'Facebook and Instagram page management',
            'Monthly content calendar and post designs',
            'Short videos and reels',
            'Facebook, Instagram and Google ad campaigns',
            'Pixel, conversion and lead tracking setup',
            'Email and SMS campaigns',
            'Monthly performance report',
        ],
        'process' => [
            ['title' => 'Audit & Goals', 'text' => 'We review your pages and ads and set clear, measurable goals.'],
            ['title' => 'Strategy', 'text' => 'We choose the audience, channels, budget and content plan.'],
            ['title' => 'Create & Launch', 'text' => 'Our team designs the creatives and launches the campaigns.'],
            ['title' => 'Measure & Improve', 'text' => 'We track results every week and move budget to what works.'],
        ],
        'technologies' => ['Meta Ads Manager', 'Google Ads', 'Google Analytics 4', 'Tag Manager', 'Canva', 'Mailchimp', 'CapCut'],
    ],
    'SEO Services' => [
        'deliverables' => [
            'Full website SEO audit',
            'Keyword research and competitor analysis',
            'On-page optimisation of titles, content and links',
            'Technical SEO: speed, sitemap, schema and indexing',
            'Google Business Profile and local SEO',
            'SEO blog content plan and writing',
            'Safe, quality backlink building',
            'Monthly ranking and traffic report',
        ],
        'process' => [
            ['title' => 'Audit', 'text' => 'We find the technical and content problems holding your site back.'],
            ['title' => 'Keyword Plan', 'text' => 'We pick the searches that bring real customers, not just traffic.'],
            ['title' => 'Optimise', 'text' => 'We fix your pages, speed and structure and publish new content.'],
            ['title' => 'Build & Report', 'text' => 'We grow authority with quality links and report progress monthly.'],
        ],
        'technologies' => ['Google Search Console', 'Google Analytics 4', 'Ahrefs', 'SEMrush', 'Screaming Frog', 'PageSpeed Insights', 'Rank Math'],
    ],
];

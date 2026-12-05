<?php

/*
| The services of an IT company (used by ServiceSeeder and the migration that
| replaced the template's Lorem-ipsum services). Edit them later in Admin → Services.
| [category, title, icon, overview, features[], challenge, faqs[]]
| + deliverables / process / technologies from service_extras.php
*/

$services = [
    [
        'category' => 'Garments ERP Development',
        'image' => 'assets/img/products/garments-erp.jpg',
        'title' => "ERP Software Built for\nGarments Factories",
        'icon' => 'database',
        'overview' => "Run your whole factory from one system. Our Garments ERP connects merchandising, store, production, commercial, HR & payroll and accounts, so every department works from the same up-to-date data — from buyer order to shipment.\n\nWe set it up around the way your factory already works, move your existing data, train your team floor by floor and stay with you after go-live.",
        'features' => [
            ['title' => 'Order & Merchandising:', 'text' => 'Buyer, style, PO and TNA calendar in one place.'],
            ['title' => 'Store & Inventory:', 'text' => 'Fabric, yarn and trims received, issued and in stock.'],
            ['title' => 'Production Tracking:', 'text' => 'Cutting, sewing and finishing output, line by line.'],
            ['title' => 'Commercial & Payroll:', 'text' => 'Export LC, BTB LC, piece-rate wages and overtime.'],
        ],
        'challenge' => "Excel sheets, phone calls and WhatsApp groups work for a small unit, but not for a growing factory. The same data is typed again and again, materials arrive late and nobody is sure how many pieces are really finished. One shared ERP removes the guesswork and gives owners live reports instead of waiting for them.",
        'faqs' => [
            ['question' => 'Can the ERP be changed to match our factory?', 'answer' => 'Yes. We start from our ready Garments ERP and adjust modules, reports and approval steps to the way your factory works.'],
            ['question' => 'Do we have to start with every module?', 'answer' => 'No. Most factories start with merchandising, store and production, then add commercial, HR and accounts step by step.'],
            ['question' => 'Can supervisors enter production from the floor?', 'answer' => 'Yes, hourly line-wise production can be entered from a phone or tablet.'],
        ],
    ],
    [
        'category' => 'E-Commerce Development',
        'image' => 'assets/img/services/e-commerce-development.jpg',
        'title' => "Online Stores That\nSell Day and Night",
        'icon' => 'receipt',
        'overview' => "Start selling online with a fast, secure and easy-to-manage online store. We build e-commerce websites with product catalogues, cart, online payment, cash on delivery, courier integration and order tracking.\n\nManage products, stock, orders and customers from one simple dashboard, and grow with discounts, coupons and marketing tools.",
        'features' => [
            ['title' => 'Online Payments:', 'text' => 'bKash, Nagad, cards and cash on delivery.'],
            ['title' => 'Stock & Orders:', 'text' => 'Track inventory and orders in real time.'],
            ['title' => 'Courier Integration:', 'text' => 'Send parcels and share tracking with customers.'],
            ['title' => 'Marketing Tools:', 'text' => 'Coupons, offers, Facebook Pixel and Google Analytics.'],
        ],
        'challenge' => "Selling only through social media pages makes orders hard to track and limits growth. A proper online store organises everything — products, payments and deliveries — and builds trust with customers so they buy again.",
        'faqs' => [
            ['question' => 'Which payment methods can I accept?', 'answer' => 'We can add mobile banking, card payments through a payment gateway and cash on delivery.'],
            ['question' => 'Can I manage the store from my phone?', 'answer' => 'Yes, the admin dashboard works on mobile, so you can manage orders from anywhere.'],
            ['question' => 'Can you move my products from another platform?', 'answer' => 'Yes, we can import your existing products, customers and orders.'],
        ],
    ],
    [
        'category' => 'Website Development',
        'image' => 'assets/img/services/website-development.jpg',
        'title' => "Fast, Modern Websites\nThat Bring You Customers",
        'icon' => 'globe',
        'overview' => "Your website is often the first place customers meet your business. We design and build fast, secure and mobile-friendly websites that look professional, are easy to update and turn visitors into enquiries and sales.\n\nFrom a simple company profile to a large web portal, every site is built with clean code, on-page SEO, Google Analytics and an admin panel so you can manage your own content.",
        'features' => [
            ['title' => 'Custom Design:', 'text' => 'A unique look that matches your brand — no copy-paste templates.'],
            ['title' => 'Mobile Friendly:', 'text' => 'Perfect on phones, tablets and desktops.'],
            ['title' => 'Easy Admin Panel:', 'text' => 'Update texts, images, blog posts and services yourself.'],
            ['title' => 'SEO Ready:', 'text' => 'Fast loading, clean structure and meta tags for Google.'],
        ],
        'challenge' => "Many businesses have an old, slow website that doesn't work well on mobile and brings no enquiries. We fix this by planning the pages around what your customers are looking for, writing clear calls to action, and building a site that loads in seconds and is easy for you to keep up to date.",
        'faqs' => [
            ['question' => 'How long does a website take?', 'answer' => 'A business website usually takes 1–3 weeks depending on the number of pages and features.'],
            ['question' => 'Can I update the website myself?', 'answer' => 'Yes. Every website comes with an easy admin panel and a short training session.'],
            ['question' => 'Do you provide domain and hosting?', 'answer' => 'Yes, we can register your domain and set up fast, secure hosting with SSL and business email.'],
        ],
    ],
    [
        'category' => 'Custom Software Development',
        'image' => 'assets/img/services/custom-software-development.jpg',
        'title' => "Software Built Around\nthe Way You Work",
        'icon' => 'layers',
        'overview' => "Off-the-shelf software rarely fits every business. We build custom software — ERP, POS, HR & payroll, inventory, school and hospital management systems — designed around your exact workflow.\n\nAutomate repetitive work, keep all your data in one place and get clear reports that help you make better decisions every day.",
        'features' => [
            ['title' => 'Built For You:', 'text' => 'Features planned with your team, not guessed.'],
            ['title' => 'Role Based Access:', 'text' => 'Every user sees only what they need.'],
            ['title' => 'Reports & Dashboards:', 'text' => 'Sales, stock, accounts and staff at a glance.'],
            ['title' => 'Cloud or Local:', 'text' => 'Use it from anywhere, on any device.'],
        ],
        'challenge' => "Spreadsheets, paper files and disconnected apps waste hours and cause costly mistakes. We study how your business actually runs, then replace the manual work with one connected system — and we migrate your existing data so the switch is smooth.",
        'faqs' => [
            ['question' => 'Can you connect the software with my existing tools?', 'answer' => 'Yes. We can integrate payment gateways, SMS, email, accounting tools and other systems through APIs.'],
            ['question' => 'Who owns the software?', 'answer' => 'You do. After the final payment you get full ownership of the software and your data.'],
            ['question' => 'Do you offer maintenance?', 'answer' => 'Yes, we offer monthly support plans for updates, backups, bug fixes and new features.'],
        ],
    ],
    [
        'category' => 'Mobile App Development',
        'image' => 'assets/img/services/mobile-app-development.jpg',
        'title' => "Android & iOS Apps\nYour Customers Will Love",
        'icon' => 'apps',
        'overview' => "Reach your customers right on their phones. We build smooth, beautiful mobile apps for Android and iOS — from shopping and delivery apps to booking, education and business apps.\n\nUsing modern cross-platform technology like Flutter, you get one app for both platforms, faster delivery and lower cost, without losing quality.",
        'features' => [
            ['title' => 'Android & iOS:', 'text' => 'One codebase, both app stores.'],
            ['title' => 'Push Notifications:', 'text' => 'Bring users back with offers and updates.'],
            ['title' => 'Payments & Maps:', 'text' => 'Online payment, location and delivery tracking.'],
            ['title' => 'Store Publishing:', 'text' => 'We publish your app on Google Play and the App Store.'],
        ],
        'challenge' => "A slow or confusing app gets deleted in minutes. We focus on simple screens, fast performance and testing on real devices, so your users enjoy the app from the first tap and keep coming back.",
        'faqs' => [
            ['question' => 'Do I need a website as well as an app?', 'answer' => 'Not always. We can build the app and its admin panel together, and add a website later if needed.'],
            ['question' => 'Will you publish the app to the stores?', 'answer' => 'Yes. We prepare the store listing, screenshots and submit the app to Google Play and the App Store.'],
            ['question' => 'How much does an app cost?', 'answer' => 'It depends on the features. After a free consultation we send a fixed quote with a clear feature list.'],
        ],
    ],
    [
        'category' => 'UI/UX Design',
        'image' => 'assets/img/services/ui-ux-design.jpg',
        'title' => "Beautiful Designs That\nAre Easy to Use",
        'icon' => 'apps',
        'overview' => "Good design is not only about looks — it is about making things easy. Our designers create user interfaces for websites, apps and software that are clean, modern and simple to use.\n\nWe start with research and wireframes, then create pixel-perfect designs and clickable prototypes in Figma, so you can see and test your product before development begins.",
        'features' => [
            ['title' => 'User Research:', 'text' => 'Understand your users before designing.'],
            ['title' => 'Wireframes:', 'text' => 'Plan the layout and flow of every screen.'],
            ['title' => 'Figma Prototypes:', 'text' => 'Click through your product before it is built.'],
            ['title' => 'Design Systems:', 'text' => 'Consistent colours, fonts and components.'],
        ],
        'challenge' => "Confusing screens lose customers and increase support calls. By testing ideas early with real users, we find problems before they are built — which saves development time and money.",
        'faqs' => [
            ['question' => 'Will I get the design files?', 'answer' => 'Yes, you receive the full Figma files and all exported assets.'],
            ['question' => 'Can you redesign my existing app or website?', 'answer' => 'Yes. We review what works, fix what doesn’t and give it a fresh, modern look.'],
            ['question' => 'Do you also design logos and branding?', 'answer' => 'Yes, we can create your logo, colours and brand guidelines.'],
        ],
    ],
    [
        'category' => 'Digital Marketing',
        'image' => 'assets/img/services/digital-marketing.jpg',
        'title' => "Reach More Customers\nWith Smart Marketing",
        'icon' => 'chart',
        'overview' => "A great product needs to be seen. We plan and run digital marketing campaigns on Facebook, Instagram, Google and YouTube that put your business in front of the right people.\n\nFrom content and creatives to ads and reporting, we focus on results you can measure: more leads, more sales and a stronger brand.",
        'features' => [
            ['title' => 'Social Media:', 'text' => 'Content plans, posts and page management.'],
            ['title' => 'Paid Ads:', 'text' => 'Facebook, Instagram and Google ads that convert.'],
            ['title' => 'Creative Design:', 'text' => 'Eye-catching posts, banners and short videos.'],
            ['title' => 'Monthly Reports:', 'text' => 'Clear numbers on reach, leads and sales.'],
        ],
        'challenge' => "Boosting random posts often spends money without results. We define your audience, test different ads and keep improving what works, so every taka of your budget works harder.",
        'faqs' => [
            ['question' => 'What budget do I need for ads?', 'answer' => 'You can start small. We suggest a budget based on your goals and increase it once results are proven.'],
            ['question' => 'How soon will I see results?', 'answer' => 'Paid ads can bring enquiries within days; organic growth and branding take a few months.'],
            ['question' => 'Do you create the content too?', 'answer' => 'Yes, our team writes the captions and designs the images and videos.'],
        ],
    ],
    [
        'category' => 'SEO Services',
        'image' => 'assets/img/services/seo-services.jpg',
        'title' => "Rank Higher on Google\nand Get Found",
        'icon' => 'globe',
        'overview' => "When customers search for what you sell, your business should be on the first page. Our SEO services improve your website's ranking on Google with technical fixes, keyword research, quality content and local SEO.\n\nMore visibility means more free, targeted visitors — month after month.",
        'features' => [
            ['title' => 'Keyword Research:', 'text' => 'Find what your customers are searching for.'],
            ['title' => 'On-page SEO:', 'text' => 'Titles, content, speed and structure.'],
            ['title' => 'Local SEO:', 'text' => 'Google Business Profile and maps ranking.'],
            ['title' => 'Link Building:', 'text' => 'Safe, quality backlinks that build authority.'],
        ],
        'challenge' => "Many websites are invisible on Google because of slow pages, missing tags or thin content. We audit your site, fix the technical problems and build a content plan that grows your ranking step by step.",
        'faqs' => [
            ['question' => 'How long does SEO take?', 'answer' => 'Most websites see clear improvement in 3–6 months, depending on competition.'],
            ['question' => 'Can you guarantee the #1 position?', 'answer' => 'No honest agency can guarantee rankings, but we use proven methods and report progress every month.'],
            ['question' => 'Do you work on existing websites?', 'answer' => 'Yes, we can optimise any website, whatever platform it is built on.'],
        ],
    ],
];

$extras = require __DIR__.'/service_extras.php';

return array_map(fn (array $s) => $s + ($extras[$s['category']] ?? []), $services);

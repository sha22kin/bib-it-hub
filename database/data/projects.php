<?php

/*
| Sample portfolio projects (used by ProjectSeeder and a migration). They show the
| kind of work the company does — replace them with real projects, client names
| and links in Admin → Projects.
*/

return [
    [
        'slug' => 'garments-erp-system',
        'title' => 'Garments ERP System',
        'category' => 'Garments ERP',
        'image' => 'assets/img/products/garments-erp.jpg',
        'gallery_1' => 'assets/img/products/garments-erp-2.jpg',
        'gallery_2' => 'assets/img/products/garments-erp-3.jpg',
        'summary' => 'An ERP for a garments factory covering orders, production, inventory and accounts.',
        'overview' => "A garments factory was tracking buyer orders, materials and production in separate Excel files. We built a web-based ERP that connects merchandising, store, production and accounts in one system.\n\nManagers see live production and stock reports, and every department works from the same up-to-date data.",
        'points' => [
            'Buyer orders, styles and costing',
            'Fabric and accessories inventory with purchase requests',
            'Line-wise daily production tracking',
            'Accounts, payroll and management dashboards',
        ],
        'solution' => 'Reports that once took days to prepare are now available instantly, material shortages are spotted early, and management can follow every order from booking to shipment.',
    ],
    [
        'slug' => 'fashion-ecommerce-store',
        'title' => 'Fashion E-commerce Store',
        'category' => 'E-Commerce',
        'summary' => 'An online clothing store with mobile payments, cash on delivery and courier tracking.',
        'overview' => "A growing fashion brand was taking all its orders through Facebook messages, which made stock and deliveries hard to manage. We built a fast online store where customers can browse collections, choose size and colour, and pay by mobile banking, card or cash on delivery.\n\nThe owner manages products, stock, orders and coupons from one simple dashboard, and every order is booked with the courier automatically.",
        'points' => [
            'Product variants for size and colour with live stock',
            'bKash, Nagad, card and cash-on-delivery payments',
            'Automatic courier booking and SMS order updates',
            'Coupons, flash sales and Facebook Pixel tracking',
        ],
        'solution' => 'Orders now come in through one place instead of chat messages, stock is always correct, and customers can track their parcel themselves — so the team spends less time answering questions and more time growing the brand.',
    ],
    [
        'slug' => 'restaurant-website',
        'title' => 'Restaurant Website & Online Ordering',
        'category' => 'Website',
        'summary' => 'A modern restaurant website with an online menu, table booking and order-for-pickup.',
        'overview' => "A restaurant needed a website that looks as good as its food. We designed a mobile-first site with a photo menu, table reservations and online ordering for pickup and delivery.\n\nStaff can change prices, add daily specials and see new bookings from an easy admin panel.",
        'points' => [
            'Photo menu with categories and daily specials',
            'Table booking with instant confirmation',
            'Online ordering for pickup and home delivery',
            'Google Maps, reviews and WhatsApp chat',
        ],
        'solution' => 'The website loads in about two seconds on mobile, ranks for local searches and turns visitors into bookings and orders without phone calls.',
    ],
    [
        'slug' => 'clinic-appointment-app',
        'title' => 'Clinic Appointment App',
        'category' => 'Mobile App',
        'summary' => 'An Android and iOS app for booking doctor appointments and getting reminders.',
        'overview' => "Patients at a multi-doctor clinic had to call or wait in line to get a serial. We built a cross-platform app where they can see doctors' schedules, book a time slot and get reminders before their visit.\n\nThe clinic uses a web dashboard to manage doctors, schedules and daily patient lists.",
        'points' => [
            'Doctor list with specialities and available slots',
            'Booking, cancellation and push-notification reminders',
            'Online payment for consultation fees',
            'Admin dashboard for doctors and daily serials',
        ],
        'solution' => 'Waiting rooms are calmer, missed appointments are fewer thanks to reminders, and reception staff no longer spend the whole day on the phone.',
    ],
    [
        'slug' => 'school-management-portal',
        'title' => 'School Management Portal',
        'category' => 'Software',
        'summary' => 'Admissions, attendance, exams, results and fees for a school in one online portal.',
        'overview' => "A school wanted to move admissions, attendance, results and fee collection online. We built a portal for the office, teachers, students and parents, each with their own login and dashboard.\n\nParents receive SMS alerts for attendance and results and can pay fees online.",
        'points' => [
            'Online admission form and student records',
            'Daily attendance with SMS alerts to parents',
            'Exams, mark entry and printable result cards',
            'Online fee payment and due reports',
        ],
        'solution' => 'Paperwork has dropped sharply, results are published the same day, and parents stay informed without visiting the school office.',
    ],
    [
        'slug' => 'travel-agency-seo',
        'title' => 'Travel Agency SEO Campaign',
        'category' => 'SEO',
        'summary' => 'Technical fixes, local SEO and content to grow organic enquiries for a travel agency.',
        'overview' => "A travel agency had a nice website but almost no visitors from Google. We audited the site, fixed speed and indexing issues, optimised the tour pages and set up their Google Business Profile.\n\nWe then planned and wrote helpful destination guides targeting what travellers actually search for.",
        'points' => [
            'Full technical SEO audit and speed fixes',
            'Keyword research for tours and destinations',
            'On-page optimisation of every tour page',
            'Google Business Profile and local citations',
        ],
        'solution' => 'With a clear keyword plan and monthly reporting, the agency now gets steady enquiries from search instead of relying only on paid ads.',
    ],
    [
        'slug' => 'fintech-app-ui-design',
        'title' => 'Fintech App UI/UX Design',
        'category' => 'UI/UX Design',
        'summary' => 'A clean, easy-to-use interface for a digital wallet and payments app.',
        'overview' => "A digital wallet startup needed an app that first-time users could understand in seconds. We researched how people send money and pay bills, then designed simple flows for sending money, paying bills and checking history.\n\nThe result was a complete design system and a clickable Figma prototype that the development team could build from directly.",
        'points' => [
            'User research and journey mapping',
            'Wireframes for every key flow',
            'Design system with colours, type and components',
            'Clickable Figma prototype for user testing',
        ],
        'solution' => 'Testing with real users before development removed confusing steps early, which saved development time and gave the startup a polished product for launch.',
    ],
    [
        'slug' => 'food-delivery-app',
        'title' => 'Food Delivery App',
        'category' => 'Mobile App',
        'summary' => 'Customer, rider and restaurant apps with live order tracking and online payment.',
        'overview' => "We built a complete food delivery platform: a customer app for ordering, a rider app for deliveries and a dashboard for restaurants and the admin team.\n\nCustomers can follow their rider on the map, pay online or with cash, and rate their order.",
        'points' => [
            'Customer app with search, cart and order history',
            'Rider app with live location and earnings',
            'Restaurant panel for menus and incoming orders',
            'Admin dashboard, commissions and reports',
        ],
        'solution' => 'One connected platform handles ordering, dispatch and payments, so the business can add new restaurants and areas without extra manual work.',
    ],
];

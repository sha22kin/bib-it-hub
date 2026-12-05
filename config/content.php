<?php

/*
|--------------------------------------------------------------------------
| Editable page content (Admin → Page content)
|--------------------------------------------------------------------------
| page => [label, icon, sections => [section => [label, fields => [field => spec]]]]
| spec = [label, type, default, extra]
|   types: text | textarea | title | lines | items
|   title:  new line = line break, [word] = coloured/highlighted word
|   lines:  one item per line
|   items:  a list of rows; extra = [sub field => [label, text|textarea]]
| Anywhere: {site} is replaced by the site name from Settings.
*/

return [

    'home' => ['Home page', 'fa-home', [

        'hero' => ['Hero (top banner)', [
            'subtitle' => ['Small title above', 'text', 'Software & IT Company'],
            'title' => ['Title ([word] = purple)', 'title', "We Build\nSmart [Digital]\n[Solutions] For\nYour Business"],
            'text' => ['Text', 'textarea', "Websites, custom software, mobile apps and digital marketing — planned, built and supported by one dedicated team. {site} turns your idea into a product your customers love."],
            'button_1' => ['Main button', 'text', 'Get a Free Quote'],
            'button_2' => ['Second button', 'text', 'Our Services'],
        ]],

        'video' => ['Video section', [
            'title' => ['Title', 'title', "From the first idea to launch day,\nwe turn your plans into software\npeople love to use"],
            'video_url' => ['YouTube link (opens on click, optional)', 'text', ''],
        ]],

        'stats' => ['Numbers', [
            'title' => ['Title', 'text', 'Numbers that show how we work for our clients'],
            'items' => ['Counters (up to 4)', 'items', [
                ['number' => '250', 'suffix' => '+', 'label' => "Projects\nDelivered"],
                ['number' => '98', 'suffix' => '%', 'label' => "Happy\nClients"],
                ['number' => '24', 'suffix' => '/7', 'label' => "Support\nAvailable"],
                ['number' => '5', 'suffix' => '+', 'label' => "Years of
Experience"],
            ], ['number' => ['Number', 'text'], 'suffix' => ['After number (+, %)', 'text'], 'label' => ['Label (2 lines)', 'textarea']]],
        ]],

        'services' => ['Services section', [
            'subtitle' => ['Small title', 'text', 'What We Offer'],
            'title' => ['Title', 'title', "Complete\nIT Solutions\n[Under One]\n[Roof]"],
            'text' => ['Text', 'textarea', 'From a simple business website to a full ERP system, we design, develop and maintain the technology your business runs on.'],
            'button' => ['Button', 'text', 'All Services'],
        ]],

        'showcase' => ['Products & services sliders', [
            'subtitle' => ['Small title', 'text', 'What We Build'],
            'title' => ['Title', 'title', 'Our [Products] & Services'],
            'text' => ['Text', 'textarea', 'Ready-made software and complete IT services — everything your business needs to grow online.'],
        ]],

        'why' => ['Why choose us', [
            'subtitle' => ['Small title', 'text', 'Why Choose Us'],
            'title' => ['Title', 'title', "[Custom Software]\nBuilt Around You."],
            'text' => ['Text', 'textarea', 'No ready-made templates squeezed to fit. We listen to how your business really works, then build tools that save time, cut costs and grow with you.'],
            'points' => ['Check list', 'lines', "Modern, mobile-friendly design\nFast, secure and clean code\nSupport and updates after launch"],
        ]],

        'process' => ['How we work', [
            'subtitle' => ['Small title', 'text', 'Our Process'],
            'title' => ['Title', 'title', 'Simple [Process], Strong Results'],
            'items' => ['Steps', 'items', [
                ['title' => '1. Idea & Planning', 'text' => 'We start by understanding your business, your customers and your goals. Then we agree on features, timeline and budget, so there are no surprises later.'],
                ['title' => '2. Design & Development', 'text' => 'Our designers create a clean, easy-to-use interface and our developers build it with modern, reliable technology. You see the progress at every step.'],
                ['title' => '3. Testing & Launch', 'text' => 'Every page and feature is tested on real devices before going live. We handle hosting, domain and launch so your product starts smoothly.'],
                ['title' => '4. Support & Growth', 'text' => 'After launch we stay with you: updates, backups, security checks, new features and marketing to bring in more customers.'],
            ], ['title' => ['Step title', 'text'], 'text' => ['Text', 'textarea']]],
        ]],

        'testimonials' => ['Client reviews section', [
            'subtitle' => ['Small title', 'text', 'Clients & Projects'],
            'title' => ['Title', 'title', 'What Our [Clients] Say'],
        ]],

        'features' => ['Feature cards', [
            'title' => ['Title', 'title', 'Built for [Growth]'],
            'text' => ['Text', 'textarea', 'Everything you need to start, run and grow your business online — in one place.'],
            'items' => ['Cards (4)', 'items', [
                ['title' => "Responsive\nDesign", 'text' => "Looks great on mobile,\ntablet and desktop"],
                ['title' => "SEO\nReady", 'text' => "Built to rank on Google\nfrom day one"],
                ['title' => "Secure &\nFast", 'text' => "Clean code, SSL and\nregular backups"],
                ['title' => "Dedicated\nSupport", 'text' => "A real team that answers\nwhen you need help"],
            ], ['title' => ['Title (2 lines)', 'textarea'], 'text' => ['Text (2 lines)', 'textarea']]],
            'button' => ['Card button', 'text', 'Learn More'],
            'link_text' => ['Text under the cards', 'text', 'Have a project in mind?'],
            'link_label' => ['Link under the cards', 'text', 'Talk to our team'],
        ]],

        'tech' => ['Technologies', [
            'title' => ['Title', 'title', "[Technologies]\nWe Work With"],
            'text' => ['Text', 'textarea', "Laravel, React, Vue, Flutter, WordPress, Node.js and more —\nwe pick the right tools for every project."],
            'button' => ['Button', 'text', 'Start a Project'],
        ]],

        'cta' => ['Bottom call to action', [
            'subtitle' => ['Small title', 'text', 'Ready to get started?'],
            'title' => ['Title', 'title', "Let's Build Your Next\n[Big Idea] Together"],
            'button' => ['Button', 'text', 'Get a Free Quote'],
        ]],
    ]],

    'about' => ['About page', 'fa-info-circle', [

        'banner' => ['Banner', [
            'title' => ['Title (2 lines)', 'title', "About\n{site}"],
        ]],

        'brands' => ['Client logos', [
            'title' => ['Title', 'text', 'Trusted by Growing Businesses'],
            'text' => ['Text', 'text', 'Startups, shops, schools and companies rely on {site} every day'],
        ]],

        'company' => ['About the company', [
            'subtitle' => ['Small title', 'text', 'About the Company'],
            'title' => ['Title', 'title', "{site} is Made\nFor Your Growth."],
            'paragraphs' => ['Paragraphs (one per line)', 'lines', implode("\n", [
                '{site} is a full-service IT company. We help businesses of every size get online, work smarter and reach more customers — with websites, custom software, mobile apps, e-commerce stores and digital marketing.',
                'Our team of designers, developers and marketers works as one. You get one point of contact, honest advice and a product that is built to last, not just to launch.',
                '[Clear pricing, on-time delivery and real support after launch — that is our promise to every client.]',
            ])],
            'video_url' => ['Video link (YouTube, optional)', 'text', ''],
            'video_label' => ['Video button text', 'text', 'Watch Our Story'],
            'stats' => ['Numbers (3)', 'items', [
                ['top' => 'Completed', 'number' => '250', 'suffix' => '+', 'label' => 'Projects'],
                ['top' => 'Happy', 'number' => '180', 'suffix' => '+', 'label' => 'Clients'],
                ['top' => 'Experience', 'number' => '5', 'suffix' => '+', 'label' => 'Years'],
            ], ['top' => ['Small label', 'text'], 'number' => ['Number', 'text'], 'suffix' => ['After number', 'text'], 'label' => ['Label', 'text']]],
        ]],

        'mission' => ['Our mission', [
            'subtitle' => ['Small title', 'text', 'Our Mission'],
            'title' => ['Title', 'title', 'Technology That Works For Your Business'],
            'text' => ['Text', 'textarea', 'We make modern technology simple and affordable, so every business can compete online and serve its customers better.'],
            'points' => ['Check list', 'lines', "Solutions planned around your goals.\nTransparent pricing with no hidden costs.\nLong-term support after delivery."],
            'button' => ['Button', 'text', 'Contact Us'],
        ]],

        'team' => ['Team section', [
            'subtitle' => ['Small title', 'text', 'The Team'],
            'title' => ['Title', 'text', 'Meet Our Leaders'],
        ]],

        'timeline' => ['Our journey', [
            'subtitle' => ['Small title', 'text', 'Timeline'],
            'title' => ['Title', 'text', 'How Our Journey Started'],
            'items' => ['Steps', 'items', [
                ['date' => 'The Start', 'title' => "A Small Team\nWith a Big Idea", 'text' => "{site} started with a few developers who\nwanted to make technology easy for local businesses."],
                ['date' => 'First Clients', 'title' => "First Websites\nGo Live", 'text' => "Our first business websites and online\nshops launched and our clients started growing."],
                ['date' => 'Growing', 'title' => "Software &\nMobile Apps", 'text' => "We added custom software, ERP systems\nand mobile apps to our services."],
                ['date' => 'Expanding', 'title' => "Digital Marketing\nTeam", 'text' => "A dedicated SEO and marketing team joined\nto help clients reach more customers."],
                ['date' => 'Present', 'title' => "Your Trusted\nIT Partner", 'text' => "Today we serve clients at home and abroad\nwith complete, end-to-end IT solutions."],
            ], ['date' => ['Date / label', 'text'], 'title' => ['Title (2 lines)', 'textarea'], 'text' => ['Text', 'textarea']]],
        ]],

        'jobs' => ['Open jobs section', [
            'subtitle' => ['Small title', 'text', 'Current Positions'],
            'title' => ['Title', 'title', "Join Our Growing Team\nof Creators."],
        ]],
    ]],

    'service' => ['Services page', 'fa-layer-group', [

        'banner' => ['Banner', [
            'title' => ['Title (2 lines)', 'title', "Our IT\nServices"],
        ]],

        'list' => ['Services list', [
            'title' => ['Title', 'title', "Services That Help\nYour Business Grow."],
            'button' => ['Button', 'text', 'Get a Quote'],
        ]],

        'sidebar' => ['Service details: side box', [
            'title' => ['Title', 'title', "Need a Custom
IT Solution?"],
            'text' => ['Text', 'textarea', "Tell us your idea —
we reply within 24 hours."],
            'button' => ['Button', 'text', 'Work With Us'],
        ]],

        'block_1' => ['Block 1', [
            'title' => ['Title', 'text', 'Everything Your Business Needs in One Place'],
            'text' => ['Text', 'textarea', "Stop juggling different agencies for your website, software and marketing. {site} plans, builds and grows your whole online presence with one team that knows your business inside out."],
            'button' => ['Button', 'text', 'Start Your Project'],
        ]],

        'block_2' => ['Block 2', [
            'title' => ['Title', 'text', 'Quality Work, Delivered On Time'],
            'text' => ['Text', 'textarea', 'Clear plans, weekly updates and honest timelines. You always know what is done, what is next and what it costs.'],
            'points' => ['Check list (3)', 'lines', "No hidden costs.\nYour data is safe and secure.\nFree support after launch."],
        ]],

        'faq' => ['FAQ', [
            'subtitle' => ['Small title', 'text', 'Support'],
            'title' => ['Title', 'text', 'Frequently Asked Questions'],
            'text' => ['Text', 'textarea', 'Quick answers to the questions we hear most. Still not sure? Our team is happy to help.'],
            'button' => ['Button', 'text', 'Get in Touch'],
            'items' => ['Questions', 'items', [
                ['question' => 'Why should I choose {site}?', 'answer' => 'We are a complete IT team under one roof: design, development, hosting and marketing. You get honest advice, clear pricing, on-time delivery and real support after launch.'],
                ['question' => 'How much does a website or software cost?', 'answer' => 'It depends on the features you need. After a short free consultation we send you a clear, fixed quote with a detailed list of what is included — no hidden costs.'],
                ['question' => 'How long does a project take?', 'answer' => 'A business website usually takes 1–3 weeks. Online shops, custom software and mobile apps take longer; we share a timeline with milestones before we start.'],
                ['question' => 'Do you provide support after launch?', 'answer' => 'Yes. Every project includes free support for a period after launch, and we offer affordable monthly plans for updates, backups, security and new features.'],
                ['question' => 'Can you redesign or improve my existing website?', 'answer' => 'Absolutely. We can redesign it, speed it up, fix bugs, make it mobile-friendly and improve its SEO without losing your existing content.'],
                ['question' => 'Do you also help with hosting, domain and marketing?', 'answer' => 'Yes. We can register your domain, set up fast and secure hosting, business email, and run SEO, social media and ads campaigns to bring you customers.'],
            ], ['question' => ['Question', 'text'], 'answer' => ['Answer', 'textarea']]],
        ]],
    ]],

    'products' => ['Products page', 'fa-cubes', [

        'list' => ['Products list', [
            'subtitle' => ['Small title', 'text', 'Our Products'],
            'title' => ['Title', 'title', 'Ready-made Software for [Every Business]'],
            'text' => ['Text', 'textarea', 'Tested, easy-to-use software you can start using in days — and customise to fit the way you work.'],
            'button' => ['Card button', 'text', 'View Details'],
        ]],

        'details' => ['Product details page', [
            'demo_button' => ['Main button', 'text', 'Request a Free Demo'],
            'live_button' => ['Live demo button (shown when a demo link is set)', 'text', 'Try Live Demo'],
            'features_title' => ['Features title', 'title', 'Key [Features]'],
            'modules_title' => ['Modules title', 'text', 'Modules Included'],
            'ideal_title' => ['"Ideal for" title', 'text', 'Ideal For'],
            'related_title' => ['Other products title', 'text', 'More Products'],
        ]],
    ]],

    'contact' => ['Contact page', 'fa-envelope', [

        'banner' => ['Banner', [
            'title' => ['Title (2 lines)', 'title', "Get In\nTouch"],
        ]],

        'offices' => ['Offices', [
            'items' => ['Offices (up to 3, middle one = main)', 'items', [
                ['title' => 'Call Us', 'text' => "Sat – Thu, 10:00 AM – 7:00 PM\nWe reply within one working day"],
                ['title' => 'Head Office', 'text' => "See the address below\nVisits by appointment"],
                ['title' => 'Online Support', 'text' => "Email or message us anytime\nWe work with clients worldwide"],
            ], ['title' => ['Title', 'text'], 'text' => ['Text (2 lines)', 'textarea']]],
            'badge' => ['Badge on the middle box', 'text', 'Main Office'],
        ]],

        'form' => ['Contact form', [
            'subtitle' => ['Small title', 'text', 'Contact Us'],
            'title_1' => ['Title before the icon', 'title', "We'd love to\nhear from"],
            'title_2' => ['Title after the icon', 'text', 'you.'],
            'text' => ['Text', 'textarea', "Tell us about your project, and we'll get back to you\nwith ideas and a free quote."],
            'select' => ['Subject list title', 'text', 'What do you need help with?'],
            'button' => ['Button', 'text', 'Send Your Request'],
        ]],

        'direct' => ['Contact details row', [
            'title' => ['Title', 'text', 'Prefer to talk directly?'],
            'text' => ['Text', 'text', 'Call, email or visit us — we usually reply within 24 hours.'],
        ]],
    ]],

    'shared' => ['Shared blocks', 'fa-clone', [

        'cta' => ['Call to action (About, Services, Contact pages)', [
            'title' => ['Title', 'text', 'Ready to grow your business?'],
            'text' => ['Text', 'textarea', "Tell us about your idea and get a free consultation\nand quote from {site}."],
            'button' => ['Button', 'text', 'Get a Free Quote'],
        ]],

        'testimonials' => ['Client reviews (Home, Services pages)', [
            'items' => ['Reviews', 'items', [
                ['name' => 'Sample Client', 'role' => 'Business Owner', 'quote' => 'Replace this with a real review from one of your clients. Admin → Page content → Shared blocks → Client reviews.'],
                ['name' => 'Sample Client', 'role' => 'Shop Owner', 'quote' => 'Real reviews build trust: ask happy clients for one or two lines about working with {site}.'],
                ['name' => 'Sample Client', 'role' => 'Startup Founder', 'quote' => 'Add the client name, their role or company and what they liked about your work.'],
            ], ['name' => ['Name', 'text'], 'role' => ['Role / company', 'text'], 'quote' => ['Review', 'textarea']]],
        ]],
    ]],
];

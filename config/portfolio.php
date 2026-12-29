<?php

return [

    'profile' => [
        'name' => 'Dexter Edison Surillo',
        'title' => 'Full Stack Web Developer',
        'subtitle' => 'AI Engineer',
        'location' => 'Quezon City, Philippines',
        'email' => 'mytestemail@gmail.com',
        'phone' => '0997-123-4567', // '0997-561-6277',
        'linkedin' => 'https://linkedin.com/in/dexter-edison-surillo',
        'portrait' => '/assets/images/profile/dexter-portrait.png',
        'summary' => 'Full Stack Web Developer with experience building and maintaining websites, web applications, centralized multi-site platforms, APIs, and SaaS-based systems. Experienced in Laravel and PHP, with previous experience using CodeIgniter. Skilled in developing responsive interfaces, integrating third-party APIs, and supporting systems from development through maintenance.',
        'hero_intro' => 'I build backend systems, SaaS platforms, and APIs using Laravel. I also work with AI integrations to automate tasks and improve workflows.',
        'about' => [
            "I've spent the past several years building and maintaining production systems across different industries. My experience includes developing Laravel applications for financial institutions, a SaaS engagement platform for the gaming industry, and centralized admin tools supporting five live websites. I've also worked with Google Vertex AI, integrating AI capabilities into analytics and content generation workflows. I enjoy working across the full development lifecycle, from building new features to deployment and ongoing maintenance. My focus is on creating reliable, practical, and scalable solutions that continue to deliver value long after launch.",
        ],
    ],

    'skills' => [
        [
            'category' => 'Backend Development',
            'description' => 'Server-side logic, data, and the APIs that tie systems together.',
            'items' => ['PHP', 'Laravel', 'CodeIgniter', 'MySQL', 'REST API Development', 'API Integration'],
        ],
        [
            'category' => 'Frontend Development',
            'description' => 'Responsive, interactive interfaces built without unnecessary bloat.',
            'items' => ['JavaScript', 'Vue.js', 'jQuery', 'HTML5', 'CSS3', 'Bootstrap', 'AJAX'],
        ],
        [
            'category' => 'AI & Emerging Tech',
            'description' => 'Applying AI engineering to real production workflows, not demos.',
            'items' => ['Claude Code', 'Google Vertex AI', 'AI-Powered Analytics', 'AI Content Generation', 'Workflow Automation'],
        ],
        [
            'category' => 'Tools & Infrastructure',
            'description' => 'Version control, data interchange, and the plumbing behind every deploy.',
            'items' => ['Git', 'cURL', 'JSON', 'IIS'],
        ],
        [
            'category' => 'Other Technologies',
            'description' => 'Earlier and adjacent experience across desktop and embedded platforms.',
            'items' => ['C#.NET', 'VB.NET', 'Ionic Framework', 'Arduino', 'IoT'],
        ],
    ],

    'experience' => [
        [
            'company' => 'The Game Silo',
            'role' => 'Full Stack Web Developer',
            'start' => 'Apr 2025',
            'end' => 'Present',
            'current' => true,
            'points' => [
                'Built a centralized admin system that manages five live websites from one codebase.',
                'Developed the transaction API shared across all five sites.',
                'Built and maintain DragonFly CEP, a SaaS customer engagement platform.',
                'Handle third-party integrations and ongoing maintenance.',
            ],
        ],
        [
            'company' => 'Xytron International Inc.',
            'role' => 'Full Stack Web Developer',
            'start' => 'Oct 2021',
            'end' => 'May 2025',
            'current' => false,
            'points' => [
                'Translated client requirements into working web applications.',
                'Built responsive interfaces with Bootstrap, JavaScript, and jQuery.',
                'Maintained backend features in CodeIgniter and Laravel for enterprise clients, including financial institutions.',
            ],
        ],
    ],

    'education' => [
        [
            'degree' => 'Bachelor of Science in Information Technology',
            'school' => 'Colegio de Sta. Teresa de Avila Foundation Inc.',
            'period' => '2016 – 2021',
        ],
        [
            'degree' => 'Bachelor of Science in Information Technology',
            'school' => 'Quezon City Polytechnic University',
            'period' => '2015 – 2016',
        ],
    ],

    'languages' => ['Filipino', 'English'],

    // Flagship / featured projects
    'featured_projects' => [
        [
            'slug' => 'dragonfly-cep',
            'name' => 'DragonFly CEP',
            'tagline' => 'Customer Engagement Platform for gaming & casino providers',
            'flagship' => true,
            'description' => "DragonFly CEP (formerly DragonFly SaaS) is a comprehensive customer engagement platform built for gaming and casino providers. It gives clients one centralized place to manage games, marketing campaigns, promotions, and user activity — instead of juggling disconnected tools. I'm one of its principal developers.",
            'role' => 'Principal developer contributing to backend development, third-party API integrations, marketing automation, data processing, and AI integration. DragonFly CEP is a team-built platform — not a solo project.',
            'features' => [
                'Game Management — configure games and client-specific gaming settings.',
                'Marketing Automation — build and run email and SMS campaigns.',
                'Promotions Management — configure and manage client promotions.',
                'Real-Time Activity Tracking — monitor user activity across client sites and games.',
                'AI-Powered Analytics — Vertex AI turns activity data into insights and drafts campaign content automatically.',
            ],
            'integrations' => ['Mailgun', 'SendGrid', 'Custom Mail Server', 'Mobivate (SMS)', 'Google Vertex AI'],
            'tech' => ['Laravel', 'PHP', 'MySQL', 'JavaScript', 'REST APIs', 'Google Vertex AI'],
            'media' => [
                ['type' => 'video', 'src' => '/assets/videos/dragonfly-cep.mp4', 'poster' => '/assets/images/video-posters/dragonfly-cep-poster.jpg', 'label' => 'DragonFly CEP walkthrough'],
            ],
            'confidential' => true,
            'confidential_note' => 'DragonFly CEP is a commercial platform built for gaming/casino industry clients. The recording above is shown for portfolio demonstration only.',
        ],
        [
            'slug' => 'dragonfly-data-api',
            'name' => 'DragonFly Data Collection API',
            'tagline' => 'The data layer feeding DragonFly CEP',
            'flagship' => false,
            'description' => "A dedicated API I built to receive and store activity data from client websites, applications, and games. It's the collection layer that feeds DragonFly CEP's real-time tracking and AI analytics — every insight the platform surfaces starts as a request this API processed.",
            'role' => 'Designed and built the API independently as the data ingestion layer supporting the wider DragonFly ecosystem.',
            'features' => [
                'Receives activity data from external client applications and games.',
                'Validates and processes incoming API requests at scale.',
                'Stores collected user-activity data in a structured, queryable form.',
                'Feeds structured data to DragonFly CEP for reporting and AI-powered analytics.',
            ],
            'tech' => ['Laravel', 'PHP', 'MySQL', 'REST APIs'],
            'media' => [],
            'confidential' => true,
            'confidential_note' => "A Public Ingestion API designed to receive, process, and securely store interaction data from clients' websites, applications and games. For security purposes, the public API base URL cannot be disclosed.",
        ],
        [
            'slug' => 'admin-tool',
            'name' => 'Centralized Multi-Website Admin Tool',
            'tagline' => 'One admin panel managing five live websites',
            'flagship' => false,
            'description' => 'Instead of maintaining five independent admin systems for five separate gaming-offer websites, I built one centralized administration platform that manages offers and content across all of them from a single login.',
            'role' => 'Built the centralized admin architecture, content management features, and the offer-management workflows used across all five sites.',
            'features' => [
                'Centralized offer management across all five websites.',
                'Shared content management and publishing tools.',
                'Dynamic, per-site offer configuration from one dashboard.',
                'Reduced five separate codebases of admin logic down to one maintained system.',
            ],
            'tech' => ['Laravel', 'PHP', 'MySQL', 'JavaScript', 'REST APIs'],
            'media' => [
                ['type' => 'video', 'src' => '/assets/videos/admin-tool.mp4', 'poster' => '/assets/images/video-posters/admin-tool-poster.jpg', 'label' => 'Centralized admin tool walkthrough'],
            ],
            'confidential' => false,
            'confidential_note' => null,
        ],
        [
            'slug' => 'esoa-email-blast',
            'name' => 'eSOA Email Blast Systems',
            'tagline' => 'Internal enterprise applications for financial institutions',
            'flagship' => false,
            'description' => 'Internal email blast applications developed for financial institution clients, handling statement/report distribution, data processing, and reporting. See the full breakdown in the Enterprise Experience section below.',
            'role' => 'Backend development, business logic, database integration, data processing/reporting, and supporting tools in VB.NET and C#.NET.',
            'features' => [
                'Automated email blast generation and delivery.',
                'Data processing and report generation from institutional data sources.',
                'Supporting desktop tools built in VB.NET and C#.NET.',
            ],
            'tech' => ['Laravel', 'CodeIgniter', 'PHP', 'MySQL', 'VB.NET', 'C#.NET'],
            'media' => [],
            'confidential' => true,
            'confidential_note' => 'Confidential internal banking systems — jump to Enterprise Experience for details and sample screenshots.',
            'jump_to' => 'enterprise',
        ],
        [
            'slug' => 'gimme5games',
            'name' => 'Gimme5Games',
            'tagline' => 'HTML5 browser gaming platform',
            'flagship' => false,
            'description' => 'A website featuring a library of HTML5 games playable directly in the browser. I manage, maintain, and enhance the platform on an ongoing basis.',
            'role' => 'Platform maintenance, game integration, frontend functionality, and ongoing enhancements.',
            'features' => [
                'Browser-playable HTML5 game library.',
                'Game integration and catalog maintenance.',
                'Frontend functionality and performance enhancements.',
            ],
            'tech' => ['JavaScript', 'HTML5', 'CSS3', 'PHP'],
            'url' => 'https://www.gimme5games.com/',
            'media' => [
                ['type' => 'image', 'src' => '/assets/images/projects/gimme5games/homepage.jpeg', 'label' => 'Gimme5Games homepage'],
                ['type' => 'image', 'src' => '/assets/images/projects/gimme5games/game-play.jpeg', 'label' => 'In-browser gameplay'],
            ],
            'confidential' => false,
            'confidential_note' => null,
        ],
    ],

    // The five casino/gaming offer websites under the centralized admin tool
    'websites' => [
        [
            'name' => 'MyBonusHunter',
            'url' => 'https://mybonushunter.com',
            'description' => 'Casino bonus and offer listings for the MyBonusHunter audience, managed through the centralized admin platform.',
            'image' => '/assets/images/projects/mybonushunter/homepage.jpeg',
        ],
        [
            'name' => 'SpinFreeCanada',
            'url' => 'https://spinfreecanada.com',
            'description' => 'Free-spin and casino offer listings targeted at the Canadian market.',
            'image' => '/assets/images/projects/spinfreecanada/homepage.jpeg',
        ],
        [
            'name' => 'AListBonus',
            'url' => 'https://alistbonus.com',
            'description' => 'Curated casino bonus offers and reviews.',
            'image' => '/assets/images/projects/alistbonus/homepage.jpeg',
        ],
        [
            'name' => 'PokiePlaytime',
            'url' => 'https://pokieplaytime.com',
            'description' => 'Pokie (slot) game offers and bonus listings.',
            'image' => '/assets/images/projects/pokieplaytime/homepage.jpeg',
        ],
        [
            'name' => 'MySportsBonus',
            'url' => 'https://mysportsbonus.com',
            'description' => 'Sports-betting bonus and offer listings.',
            'image' => '/assets/images/projects/mysportsbonus/homepage.jpeg',
        ],
    ],

    // Enterprise / confidential banking projects
    'enterprise' => [
        'intro' => "During my time at Xytron International, I developed and maintained internal eSOA (electronic Statement of Account) email blast applications for several financial institution clients. These are confidential, internal-use systems — I don't have copies of the live applications due to company confidentiality, data privacy, and security policies. The screenshots below are sample application pages, shown strictly for portfolio demonstration, and contain no real customer or account data.",
        'clients' => [
            [
                'name' => 'Bank of Commerce',
                'description' => 'Internal eSOA email blast system covering statement processing, encryption, and delivery dashboards.',
                'images' => [
                    ['src' => '/assets/images/projects/boc/dashboard.png', 'label' => 'Application dashboard'],
                    ['src' => '/assets/images/projects/boc/pre-processing.png', 'label' => 'Statement pre-processing'],
                    ['src' => '/assets/images/projects/boc/encryptor-vbnet.png', 'label' => 'VB.NET encryption utility'],
                ],
            ],
            [
                'name' => 'Maybank',
                'description' => 'Internal eSOA email blast system for statement distribution and account management screens.',
                'images' => [
                    ['src' => '/assets/images/projects/maybank/home.png', 'label' => 'Application home'],
                    ['src' => '/assets/images/projects/maybank/credit-card.png', 'label' => 'Credit card statement module'],
                ],
            ],
            [
                'name' => 'Malayan Insurance',
                'description' => 'Internal eSOA email blast and reporting system for policy and statement distribution.',
                'images' => [
                    ['src' => '/assets/images/projects/malayan/dashboard.png', 'label' => 'Application dashboard'],
                ],
            ],
            [
                'name' => 'Security Bank',
                'description' => 'Internal eSOA email blast system maintenance and enhancements.',
                'images' => [],
                'note' => 'No screenshots available for portfolio display.',
            ],
        ],
    ],

];

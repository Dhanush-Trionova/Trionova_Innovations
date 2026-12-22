<?php

/*
|--------------------------------------------------------------------------
| Case Studies
|--------------------------------------------------------------------------
|
| Single source of truth for the /case-studies section. It drives the page
| meta tags, Open Graph / Twitter images, JSON-LD structured data and the
| project cards on the listing page. Every value here is taken from the
| content already published on the corresponding case study page.
|
| Image paths are relative to /public. Width/height are the intrinsic pixel
| sizes of the files (used for width/height attributes and og:image sizes).
|
*/

return [

    // Absolute origin used for canonical-style URLs in meta tags and JSON-LD.
    'site_url' => 'https://trionova.in',

    'organization' => [
        'name' => 'Trionova Innovations',
        'url' => 'https://trionova.in',
        'logo' => 'images/trionova/Logo-blue.png',
    ],

    'listing' => [
        'path' => '/case-studies',
        'title' => 'Software Development Case Studies & Projects | Trionova',
        'description' => 'Explore real software, mobile, web, AI, and digital projects built for businesses across industries. See our case studies and solutions.',
        'heading' => 'Case Studies',
        'image' => ['src' => 'images/case-study/main-banner.webp', 'width' => 1920, 'height' => 1080],
        'image_alt' => 'Trionova software, mobile app and web development case studies',
    ],

    // Order matches the "All Projects" tab on the listing page.
    'items' => [

        'ride-yellow' => [
            'name' => 'Ride Yellow',
            'path' => '/case-studies/ride-yellow',
            'title' => 'Ride Yellow Case Study | Corporate Travel App Development',
            'description' => 'Explore how a scalable corporate travel platform streamlined bookings, approvals, expenses, and utility management with mobile technology.',
            'headline' => 'Ride Yellow – Corporate Travel & Utility Management Platform',
            'category' => 'E-Commerce & Mobility',
            'date' => '2026-03-14',
            'hero' => ['src' => 'images/case-study/Ride-yellow/hero-banner.webp', 'width' => 1920, 'height' => 1080],
            'card' => [
                'image' => ['src' => 'images/case-study/ride-yellow.webp', 'width' => 1024, 'height' => 1024],
                'alt' => 'Ride Yellow corporate travel mobile app case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/ride-yellow.webp', 'width' => 300, 'height' => 78],
                'logo_alt' => 'Ride Yellow logo',
                'tag' => 'E-COMMERCE, 2026',
                'title_u' => 'Ride Yellow',
                'title_rest' => ' Mobility Platform',
            ],
        ],

        'dots-fashion' => [
            'name' => 'Dots Fashion',
            'path' => '/case-studies/dots-fashion',
            'title' => 'Dots Fashion Case Study | E-Commerce Platform Development',
            'description' => 'Explore the Dots Fashion case study and see how an omnichannel e-commerce platform improves sales, inventory, checkout, and customer experience.',
            'headline' => 'Dots Fashion – Omnichannel E-Commerce Storefront',
            'category' => 'Retail & E-Commerce',
            'date' => '2026-01-15',
            'hero' => ['src' => 'images/case-study/Dots/hero-banner.webp', 'width' => 1920, 'height' => 1080],
            'card' => [
                'image' => ['src' => 'images/case-study/dots.webp', 'width' => 1024, 'height' => 1024],
                'alt' => 'Dots Fashion omnichannel e-commerce storefront case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/dots.webp', 'width' => 300, 'height' => 78],
                'logo_alt' => 'Dots Fashion logo',
                'tag' => 'RETAIL & E-COMMERCE, 2026',
                'title_u' => 'Dots Fashion',
                'title_rest' => ' Storefront',
            ],
        ],

        'global-travel' => [
            'name' => 'Global Travel Engine',
            'path' => '/case-studies/global-travel',
            'title' => 'Global Travel Case Study | Travel Platform Development',
            'description' => 'Explore the Global Travel case study and discover a digital travel platform designed to simplify bookings, trip planning, and customer experiences.',
            'headline' => 'Global Travel Engine – Next-Gen Travel Aggregation Platform',
            'category' => 'Travel & Hospitality',
            'date' => '2026-03-11',
            'hero' => ['src' => 'images/case-study/BET/hero-banner.webp', 'width' => 1376, 'height' => 768],
            'card' => [
                'image' => ['src' => 'images/case-study/travel.webp', 'width' => 1024, 'height' => 1024],
                'alt' => 'Global Travel Engine travel booking platform case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/logo-300w.webp', 'width' => 300, 'height' => 99],
                'logo_alt' => 'Global Travel logo',
                'tag' => 'TRAVEL & HOSPITALITY, 2026',
                'title_u' => 'Global Travel',
                'title_rest' => ' Engine',
            ],
        ],

        'scribe-ai' => [
            'name' => 'Scribe AI',
            'path' => '/case-studies/scribe-ai',
            'title' => 'Scribe AI Case Study | Clinical Transcription AI Software',
            'description' => 'See how Trionova built Scribe AI, a medical AI assistant that turns doctor-patient conversations into structured clinical notes and EHR-ready records.',
            'headline' => 'Scribe AI – Intelligent Clinical Transcription Assistant',
            'category' => 'AI & HealthTech',
            'date' => '2026-02-28',
            'hero' => ['src' => 'images/case-study/Scribe-ai/hero-banner.webp', 'width' => 1920, 'height' => 1080],
            'card' => [
                'image' => ['src' => 'images/case-study/scribe-ai.webp', 'width' => 1024, 'height' => 1024],
                'alt' => 'Scribe AI clinical transcription assistant case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/abhi-hospital.webp', 'width' => 300, 'height' => 78],
                'logo_alt' => 'Scribe AI client logo',
                'tag' => 'AI & HEALTHTECH, 2026',
                'title_u' => 'Scribe AI',
                'title_rest' => ' Assistant',
            ],
        ],

        'ganesh-electricals' => [
            'name' => 'Ganesh Electricals',
            'path' => '/case-studies/ganesh-electricals',
            'title' => 'Ganesh Electricals Case Study | B2B Procurement App',
            'description' => 'Explore the Ganesh Electricals case study and discover a B2B procurement app designed to simplify industrial electrical sourcing and business operations.',
            'headline' => 'Ganesh Electricals – B2B Industrial Electrical Procurement App',
            'category' => 'Industrial Supply & B2B',
            'date' => '2026-03-02',
            'hero' => ['src' => 'images/case-study/Ganesh-Electricals/hero-banner.webp', 'width' => 2025, 'height' => 1080],
            'card' => [
                'image' => ['src' => 'images/case-study/ganesh-electricals.webp', 'width' => 1254, 'height' => 1254],
                'alt' => 'Ganesh Electricals B2B electrical procurement app case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/ganesh-electricals.webp', 'width' => 300, 'height' => 78],
                'logo_alt' => 'Ganesh Electricals logo',
                'tag' => 'INDUSTRIAL SUPPLY, 2026',
                'title_u' => 'Ganesh Electricals',
                'title_rest' => ' App',
            ],
        ],

        'spectrum-life-school' => [
            'name' => 'Spectrum Life School',
            'path' => '/case-studies/spectrum-life-school',
            'title' => 'Spectrum Life School Case Study | Digital Campus Portal',
            'description' => 'Explore the Spectrum Life School case study and discover a digital campus and parent engagement portal built to improve communication and school experiences.',
            'headline' => 'Spectrum Life School – Digital Campus & Parent Engagement Portal',
            'category' => 'Education & EdTech',
            'date' => '2026-02-10',
            'hero' => ['src' => 'images/case-study/spectrum-life-school/hero-banner.webp', 'width' => 1920, 'height' => 1080],
            'card' => [
                'image' => ['src' => 'images/case-study/spectrum-life-school.webp', 'width' => 1024, 'height' => 1024],
                'alt' => 'Spectrum Life School digital campus portal case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/Spectrum-life-school.png', 'width' => 135, 'height' => 48],
                'logo_alt' => 'Spectrum Life School logo',
                'tag' => 'EDUCATION & EDTECH, 2026',
                'title_u' => 'Spectrum Life',
                'title_rest' => ' School',
            ],
        ],

        'capsovision' => [
            'name' => 'CapsoVision',
            'path' => '/case-studies/capsovision',
            'title' => 'CapsoVision Case Study | Endoscopy Diagnostics Portal',
            'description' => 'Explore the CapsoVision case study and discover a capsule endoscopy diagnostics portal designed to support efficient medical imaging and clinical workflows.',
            'headline' => 'CapsoVision – Capsule Endoscopy Diagnostics Portal',
            'category' => 'MedTech & Devices',
            'date' => '2026-01-24',
            'hero' => ['src' => 'images/case-study/capso-vision/Hero-banner.webp', 'width' => 1400, 'height' => 800],
            'card' => [
                'image' => ['src' => 'images/case-study/capso-vision.webp', 'width' => 1024, 'height' => 1024],
                'alt' => 'CapsoVision capsule endoscopy diagnostics portal case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/capso-vision.webp', 'width' => 300, 'height' => 78],
                'logo_alt' => 'CapsoVision logo',
                'tag' => 'MEDTECH & DEVICES, 2026',
                'title_u' => 'CapsoVision',
                'title_rest' => ' Portal',
            ],
        ],

        'nova-cosmetics' => [
            'name' => 'Nova Cosmetics',
            'path' => '/case-studies/nova-cosmetics',
            'title' => 'Nova Cosmetics Case Study | Beauty E-Commerce Platform',
            'description' => 'Explore the Nova Cosmetics case study and discover a direct-to-consumer beauty e-commerce platform built to enhance shopping and customer experience.',
            'headline' => 'Nova Cosmetics – Direct-to-Consumer Beauty E-Commerce',
            'category' => 'Beauty & DTC E-Commerce',
            'date' => '2026-02-04',
            'hero' => ['src' => 'images/case-study/nova-cosmetics/hero-banner.webp', 'width' => 1920, 'height' => 1080],
            'card' => [
                'image' => ['src' => 'images/case-study/nova-cosmetics.webp', 'width' => 1024, 'height' => 1024],
                'alt' => 'Nova Cosmetics beauty e-commerce website case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/nova-cosmetics.png', 'width' => 135, 'height' => 90],
                'logo_alt' => 'Nova Cosmetics logo',
                'tag' => 'BEAUTY & DTC, 2026',
                'title_u' => 'Nova Cosmetics',
                'title_rest' => ' Web',
            ],
        ],

        'cliff-academy' => [
            'name' => 'Cliff Academy',
            'path' => '/case-studies/cliff-academy',
            'title' => 'Cliff Academy Case Study | Academic & Admissions Portal',
            'description' => 'Explore the Cliff Academy case study and discover an international academic and admissions portal designed to simplify student applications and engagement.',
            'headline' => 'Cliff Academy – International Academic & Admissions Portal',
            'category' => 'Academic Institution',
            'date' => '2026-01-29',
            'hero' => ['src' => 'images/case-study/cliff-school/hero-banner.webp', 'width' => 1920, 'height' => 1080],
            'card' => [
                'image' => ['src' => 'images/case-study/cliff-school.webp', 'width' => 1024, 'height' => 1024],
                'alt' => 'Cliff Academy admissions and academic portal case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/cliff-school.png', 'width' => 300, 'height' => 200],
                'logo_alt' => 'Cliff Academy logo',
                'tag' => 'ACADEMIC INSTITUTION, 2026',
                'title_u' => 'Cliff Academy',
                'title_rest' => ' Portal',
            ],
        ],

        'madhura-polymers' => [
            'name' => 'Madhura Polymers',
            'path' => '/case-studies/madhura-polymers',
            'title' => 'Madhura Polymers Case Study | B2B Manufacturing Portal',
            'description' => 'Explore the Madhura Polymers case study and discover a B2B industrial manufacturing portal designed to streamline business operations and customer interactions.',
            'headline' => 'Madhura Polymers – B2B Industrial Manufacturing Portal',
            'category' => 'B2B Manufacturing',
            'date' => '2026-03-08',
            'hero' => ['src' => 'images/case-study/madhura-polymers/hero-banner.webp', 'width' => 1920, 'height' => 1080],
            'card' => [
                'image' => ['src' => 'images/case-study/madhura-polymers.webp', 'width' => 1024, 'height' => 1024],
                'alt' => 'Madhura Polymers B2B manufacturing portal case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/madura-polymers.webp', 'width' => 300, 'height' => 78],
                'logo_alt' => 'Madhura Polymers logo',
                'tag' => 'B2B MANUFACTURING, 2026',
                'title_u' => 'Madhura Polymers',
                'title_rest' => '',
            ],
        ],

        'mangalyacheppu' => [
            'name' => 'Mangalyacheppu',
            'path' => '/case-studies/mangalyacheppu',
            'title' => 'Mangalyacheppu Case Study | Matrimony & Matchmaking App',
            'description' => 'Explore the Mangalyacheppu case study and discover a next-gen matrimony and matchmaking app designed for seamless connections and user engagement.',
            'headline' => 'Mangalyacheppu – Next-Gen Matrimony & Matchmaking App',
            'category' => 'Matrimony & Lifestyle',
            'date' => '2026-04-14',
            'hero' => ['src' => 'images/case-study/mangalyacheppu/main-banner.webp', 'width' => 1920, 'height' => 1080],
            'card' => [
                'image' => ['src' => 'images/case-study/mangalyacheppu.webp', 'width' => 1024, 'height' => 1024],
                'alt' => 'Mangalyacheppu matrimony and matchmaking app case study',
                'logo' => ['src' => 'images/mobile-app-ad/clients/mangalyacheppu.png', 'width' => 401, 'height' => 399],
                'logo_alt' => 'Mangalyacheppu logo',
                'logo_style' => 'max-height: 75px !important; max-width: 220px !important;',
                'tag' => 'MATRIMONY & LIFESTYLE, 2026',
                'title_u' => 'Mangalyacheppu',
                'title_rest' => ' Matrimony App',
            ],
        ],

    ],

];

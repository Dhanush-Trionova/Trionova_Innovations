@extends('layouts.app')
@section('title', 'Software Development Case Studies & Projects | Trionova')

@section('meta')
    <meta name="description" content="Explore real software, mobile, web, AI, and digital projects built for businesses across industries. See our case studies and solutions.">
    <link rel="canonical" href="https://trionova.in/case-studies">
    <meta property="og:title" content="Software Development Case Studies & Projects | Trionova">
    <meta property="og:description" content="Explore real software, mobile, web, AI, and digital projects built for businesses across industries. See our case studies and solutions.">
    <meta property="og:url" content="https://trionova.in/case-studies">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Software Development Case Studies & Projects | Trionova">
    <meta name="twitter:description" content="Explore real software, mobile, web, AI, and digital projects built for businesses across industries. See our case studies and solutions.">
@endsection
@section('content')
    <div class="digitak-case-wrapper">
        
        <!-- Premium Square-Style Fluid Hero Banner Section -->
        <section class="digitak-hero-liquid-banner" style="background-image: linear-gradient(180deg, rgb(9 13 22 / 39%) 0%, rgb(9 13 22 / 52%) 100%), url('{{ asset('images/case-study/main-banner.webp') }}');">
            <div class="hero-tech-grid-pattern"></div>
            <div class="fluid-blob blob-1"></div>
            <div class="fluid-blob blob-2"></div>
            <div class="fluid-blob blob-3"></div>
            <div class="fluid-blob blob-4"></div>
            <div class="digitak-hero-overlay"></div>

            <div class="container position-relative z-3 text-center">
                <!-- Square-Style Top Accent Badge -->
                <!-- <div class="square-hero-badge" data-aos="fade-down" data-aos-duration="700">
                    <span class="badge-dot"></span> PROVEN CLIENT SUCCESS &amp; INNOVATION
                </div> -->

                <!-- Main Hero Title -->
                <h1 class="digitak-main-hero-title" data-aos="fade-up" data-aos-duration="300">Case Studies</h1>

                <!-- Sleek Subtitle Text -->
                <p class="digitak-hero-subtitle" data-aos="fade-up" data-aos-delay="50" data-aos-duration="300">
                    Discover how Trionova engineers high-performance platforms, mobile apps, and enterprise solutions for market leaders.
                </p>

                <!-- Glass Breadcrumb Badge -->
                <div class="digitak-breadcrumb" data-aos="fade-up" data-aos-delay="100" data-aos-duration="300">
                    <a href="{{ url('/') }}">Home</a> <span class="dot">•</span> <span>Case Studies</span>
                </div>

            </div>
        </section>

        <!-- Category Filter Navigation Bar (Exact Video Match) -->
        <div class="container digitak-case-container">
            <div class="digitak-video-filter-bar" data-aos="fade-up" data-aos-delay="100">
                <ul class="nav nav-tabs digitak-video-nav-tabs" id="caseStudyTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#All" type="button" role="tab">
                            ALL PROJECTS
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#Web" type="button" role="tab">
                            WEB DEVELOPMENT
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#Mobile" type="button" role="tab">
                            MOBILE APP DEVELOPMENT
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Tab Contents -->
            <div class="tab-content">
                
                {{-- ALL PROJECTS --}}
                <div class="tab-pane fade show active" id="All" role="tabpanel">
                    
                    <!-- Row 1: Large Cards (520px) -->
                    <div class="row g-4 mb-4">
                        <!-- Ride Yellow -->
                        <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <a href="{{ url('/case-studies/ride-yellow') }}" class="digitak-video-card card-lg">
                                <img src="{{ asset('images/case-study/ride-yellow.webp') }}" class="video-card-bg" alt="Ride Yellow" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">E-COMMERCE, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/ride-yellow.webp') }}" class="digitak-card-logo" alt="Ride Yellow Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Ride Yellow</u> Mobility Platform</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Dots -->
                        <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-delay="200">
                            <a href="{{ url('/case-studies/dots-fashion') }}" class="digitak-video-card card-lg">
                                <img src="{{ asset('images/case-study/dots.webp') }}" class="video-card-bg" alt="Dots Fashion Store" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">RETAIL & E-COMMERCE, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/dots.webp') }}" class="digitak-card-logo" alt="Dots Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Dots Fashion</u> Storefront</h3>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Row 2: Medium Cards (440px) -->
                    <div class="row g-4 mb-4">
                        <!-- Travel -->
                        <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                            <a href="{{ url('/case-studies/global-travel') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/travel.webp') }}" class="video-card-bg" alt="Global Travel Engine" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">TRAVEL & HOSPITALITY, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/logo.png') }}" class="digitak-card-logo" alt="Travel Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Global Travel</u> Engine</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Scribe AI -->
                        <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                            <a href="{{ url('/case-studies/scribe-ai') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/scribe-ai.webp') }}" class="video-card-bg" alt="Scribe AI Assistant" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">AI & HEALTHTECH, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/abhi-hospital.webp') }}" class="digitak-card-logo" alt="Scribe AI Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Scribe AI</u> Assistant</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Ganesh Electricals -->
                        <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                            <a href="{{ url('/case-studies/ganesh-electricals') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/ganesh-electricals.webp') }}" class="video-card-bg" alt="Ganesh Electricals" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">INDUSTRIAL SUPPLY, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/ganesh-electricals.webp') }}" class="digitak-card-logo" alt="GE Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Ganesh Electricals</u> App</h3>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Row 3: Large Cards (520px) -->
                    <div class="row g-4 mb-4">
                        <!-- Spectrum Life School -->
                        <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-delay="100">
                            <a href="{{ url('/case-studies/spectrum-life-school') }}" class="digitak-video-card card-lg">
                                <img src="{{ asset('images/case-study/spectrum-life-school.webp') }}" class="video-card-bg" alt="Spectrum Life School" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">EDUCATION & EDTECH, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/Spectrum-life-school.png') }}" class="digitak-card-logo" alt="Spectrum School Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Spectrum Life</u> School</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Capso Vision -->
                        <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-delay="200">
                            <a href="{{ url('/case-studies/capsovision') }}" class="digitak-video-card card-lg">
                                <img src="{{ asset('images/case-study/capso-vision.webp') }}" class="video-card-bg" alt="Capso Vision Portal" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">MEDTECH & DEVICES, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/capso-vision.webp') }}" class="digitak-card-logo" alt="Capso Vision Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>CapsoVision</u> Portal</h3>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Row 4: Medium Cards (440px) -->
                    <div class="row g-4 mb-4">
                        <!-- Nova Cosmetics -->
                        <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                            <a href="{{ url('/case-studies/nova-cosmetics') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/nova-cosmetics.webp') }}" class="video-card-bg" alt="Nova Cosmetics" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">BEAUTY & DTC, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/nova-cosmetics.png') }}" class="digitak-card-logo" alt="Nova Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Nova Cosmetics</u> Web</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Cliff School -->
                        <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                            <a href="{{ url('/case-studies/cliff-academy') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/cliff-school.webp') }}" class="video-card-bg" alt="Cliff Academy" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">ACADEMIC INSTITUTION, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/cliff-school.png') }}" class="digitak-card-logo" alt="Cliff Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Cliff Academy</u> Portal</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Madhura Polymers -->
                        <div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                            <a href="{{ url('/case-studies/madhura-polymers') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/madhura-polymers.webp') }}" class="video-card-bg" alt="Madhura Polymers" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">B2B MANUFACTURING, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/madura-polymers.webp') }}" class="digitak-card-logo" alt="Madhura Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Madhura Polymers</u></h3>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Row 5: Full Width Single Card (1 Column) -->
                    <div class="row g-4 mt-1">
                        <!-- Mangalyacheppu -->
                        <div class="col-12" data-aos="fade-up" data-aos-delay="100">
                            <a href="{{ url('/case-studies/mangalyacheppu') }}" class="digitak-video-card card-lg">
                                <img src="{{ asset('images/case-study/mangalyacheppu.webp') }}" class="video-card-bg" alt="Mangalyacheppu Matrimony" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">MATRIMONY &amp; LIFESTYLE, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/mangalyacheppu.png') }}" style="max-height: 75px !important; max-width: 220px !important;" class="digitak-card-logo" alt="Mangalyacheppu Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Mangalyacheppu</u> Matrimony App</h3>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- WEB DEVELOPMENT TAB --}}
                <div class="tab-pane fade" id="Web" role="tabpanel">
                    <div class="row g-4 mb-4">
                        <!-- Spectrum Life School -->
                        <div class="col-12 col-lg-6">
                            <a href="{{ url('/case-studies/spectrum-life-school') }}" class="digitak-video-card card-lg">
                                <img src="{{ asset('images/case-study/spectrum-life-school.webp') }}" class="video-card-bg" alt="Spectrum Life School" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">EDUCATION & EDTECH, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/Spectrum-life-school.png') }}" class="digitak-card-logo" alt="Spectrum School Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Spectrum Life</u> School</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Capso Vision -->
                        <div class="col-12 col-lg-6">
                            <a href="{{ url('/case-studies/capsovision') }}" class="digitak-video-card card-lg">
                                <img src="{{ asset('images/case-study/capso-vision.webp') }}" class="video-card-bg" alt="Capso Vision Portal" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">MEDTECH & DEVICES, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/capso-vision.webp') }}" class="digitak-card-logo" alt="Capso Vision Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>CapsoVision</u> Portal</h3>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="row g-4">
                        <!-- Nova Cosmetics -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ url('/case-studies/nova-cosmetics') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/nova-cosmetics.webp') }}" class="video-card-bg" alt="Nova Cosmetics" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">BEAUTY & DTC, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/nova-cosmetics.png') }}" class="digitak-card-logo" alt="Nova Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Nova Cosmetics</u> Web</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Cliff School -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ url('/case-studies/cliff-academy') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/cliff-school.webp') }}" class="video-card-bg" alt="Cliff Academy" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">ACADEMIC INSTITUTION, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/cliff-school.png') }}" class="digitak-card-logo" alt="Cliff Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Cliff Academy</u> Portal</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Madhura Polymers -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ url('/case-studies/madhura-polymers') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/madhura-polymers.webp') }}" class="video-card-bg" alt="Madhura Polymers" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">B2B MANUFACTURING, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/madura-polymers.webp') }}" class="digitak-card-logo" alt="Madhura Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Madhura Polymers</u></h3>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- MOBILE APPS TAB --}}
                <div class="tab-pane fade" id="Mobile" role="tabpanel">
                    <!-- Row 1: 2 Big Cards -->
                    <div class="row g-4 mb-4">
                        <!-- Ride Yellow -->
                        <div class="col-12 col-lg-6">
                            <a href="{{ url('/case-studies/ride-yellow') }}" class="digitak-video-card card-lg">
                                <img src="{{ asset('images/case-study/ride-yellow.webp') }}" class="video-card-bg" alt="Ride Yellow" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">MOBILITY & RETAIL, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/ride-yellow.webp') }}" class="digitak-card-logo" alt="Ride Yellow Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Ride Yellow</u></h3>
                                </div>
                            </a>
                        </div>

                        <!-- Dots -->
                        <div class="col-12 col-lg-6">
                            <a href="{{ url('/case-studies/dots-fashion') }}" class="digitak-video-card card-lg">
                                <img src="{{ asset('images/case-study/dots.webp') }}" class="video-card-bg" alt="Dots Fashion Store" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">RETAIL & E-COMMERCE, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/dots.webp') }}" class="digitak-card-logo" alt="Dots Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Dots Fashion</u> Storefront</h3>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Row 2: 3 Small/Medium Cards -->
                    <div class="row g-4">
                        <!-- Global Travel Engine -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ url('/case-studies/global-travel') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/travel.webp') }}" class="video-card-bg" alt="Global Travel Engine" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">TRAVEL & HOSPITALITY, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/logo.png') }}" class="digitak-card-logo" alt="Travel Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Global Travel</u> Engine</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Scribe AI -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ url('/case-studies/scribe-ai') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/scribe-ai.webp') }}" class="video-card-bg" alt="Scribe AI Assistant" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">AI & HEALTHTECH, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/abhi-hospital.webp') }}" class="digitak-card-logo" alt="Scribe AI Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Scribe AI</u> Assistant</h3>
                                </div>
                            </a>
                        </div>

                        <!-- Ganesh Electricals -->
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="{{ url('/case-studies/ganesh-electricals') }}" class="digitak-video-card card-md">
                                <img src="{{ asset('images/case-study/ganesh-electricals.webp') }}" class="video-card-bg" alt="Ganesh Electricals" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">INDUSTRIAL SUPPLY, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/ganesh-electricals.webp') }}" class="digitak-card-logo" alt="GE Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Ganesh Electricals</u></h3>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Row 3: Full Width Single Card (1 Column) -->
                    <div class="row g-4 mt-1">
                        <!-- Mangalyacheppu -->
                        <div class="col-12">
                            <a href="{{ url('/case-studies/mangalyacheppu') }}" class="digitak-video-card card-lg">
                                <img src="{{ asset('images/case-study/mangalyacheppu.webp') }}" class="video-card-bg" alt="Mangalyacheppu Matrimony" loading="lazy" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">MATRIMONY &amp; LIFESTYLE, 2026</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset('images/mobile-app-ad/clients/mangalyacheppu.png') }}" style="max-height: 75px !important; max-width: 220px !important;" class="digitak-card-logo" alt="Mangalyacheppu Logo">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>Mangalyacheppu</u> Matrimony App</h3>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Load More Button (Only visible if active tab contains > 10 cards) -->
                <div id="digitakLoadMoreWrapper" class="digitak-load-more-container" style="display: none;" data-aos="fade-up">
                    <button type="button" id="digitakLoadMoreBtn" class="digitak-load-more-btn">
                        <i class="bi bi-arrow-repeat"></i> Load more
                    </button>
                </div>

            </div>
        </div>

        </div>
    </div>

    <!-- Call to Action Modal Container (Preserved) -->
    <div id="call-to-action" class="container subscribe-popup contact-form-style-01 position-relative text-center mfp-hide">
        <div class="row g-0 align-items-stretch">
            <!-- Left Side: Image -->
            <div class="col-lg-6 col-md-12 br-17px">
                <img src="{{ asset('images/mobile-app/cta.webp') }}" alt="App Promo" loading="lazy"
                    class="img-fluid w-100 h-100 object-fit-cover br-17px">
            </div>

            <!-- Right Side: Form -->
            <div class="col-lg-6 col-md-12 bg-white align-items-center bl-17px">
                <h5 class="text-dark pt-5 pb-1">Start Your Business</h5>
                <h3 class="text-dark pt-1 pb-1"><span class="text-blue">Mobile App </span>Development</h3>
                <div class="w-100">
                    <div id="hubspot-form-container"></div>
                </div>
            </div>
    </div>
@endsection

@section('scripts')
    <!-- Studio Freight Lenis Smooth Scroll & AOS Animations -->
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // 1. Initialize Lenis Smooth Scroll with silky 0.08 lerp
            const lenis = new Lenis({
                lerp: 0.08,
                wheelMultiplier: 1.0,
                touchMultiplier: 1.5,
                smoothWheel: true,
            });

            function raf(time) {
                lenis.raf(time);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);

            // 2. Initialize AOS Animations
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 850,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 40
                });
            }

            // 3. Dynamic Card Visibility Manager (Max 10 cards initially, Load More only if > 10 cards)
            function updateTabCardsVisibility() {
                const activeTab = document.querySelector('.tab-pane.show.active') || document.querySelector('.tab-pane.active');
                if (!activeTab) return;

                const cardCols = activeTab.querySelectorAll('.col-12');
                const totalCards = cardCols.length;
                const loadMoreWrapper = document.getElementById('digitakLoadMoreWrapper');

                if (totalCards > 10) {
                    cardCols.forEach((col, index) => {
                        if (index < 10) {
                            col.style.display = '';
                        } else {
                            col.style.display = 'none';
                        }
                    });

                    if (loadMoreWrapper) {
                        loadMoreWrapper.style.display = 'block';
                    }
                } else {
                    cardCols.forEach(col => {
                        col.style.display = '';
                    });

                    if (loadMoreWrapper) {
                        loadMoreWrapper.style.display = 'none';
                    }
                }

                if (typeof lenis !== 'undefined') lenis.resize();
                if (typeof AOS !== 'undefined') AOS.refresh();
            }

            // Initial check on load
            updateTabCardsVisibility();

            // Recalculate card visibility & layout height on tab switch
            const tabButtons = document.querySelectorAll('button[data-bs-toggle="tab"]');
            tabButtons.forEach(btn => {
                btn.addEventListener('shown.bs.tab', function () {
                    updateTabCardsVisibility();
                });
            });

            // On Click Load More Button -> Animated Reveal for Hidden Cards
            const loadMoreBtn = document.getElementById('digitakLoadMoreBtn');
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function () {
                    const activeTab = document.querySelector('.tab-pane.show.active') || document.querySelector('.tab-pane.active');
                    const loadMoreWrapper = document.getElementById('digitakLoadMoreWrapper');

                    loadMoreBtn.classList.add('is-loading');
                    loadMoreBtn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Loading...';

                    setTimeout(() => {
                        if (activeTab) {
                            const cardCols = activeTab.querySelectorAll('.col-12');
                            let revealIndex = 0;

                            cardCols.forEach((col, index) => {
                                if (col.style.display === 'none' || index >= 10) {
                                    col.style.display = '';
                                    col.classList.add('card-reveal-anim');
                                    col.style.animationDelay = `${revealIndex * 0.12}s`;
                                    revealIndex++;
                                }
                            });
                        }

                        if (loadMoreWrapper) {
                            loadMoreWrapper.style.opacity = '0';
                            loadMoreWrapper.style.transform = 'translateY(20px)';
                            setTimeout(() => {
                                loadMoreWrapper.style.display = 'none';
                                loadMoreWrapper.style.opacity = '1';
                                loadMoreWrapper.style.transform = 'none';
                                loadMoreBtn.classList.remove('is-loading');
                                loadMoreBtn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Load more';
                            }, 400);
                        }

                        if (typeof lenis !== 'undefined') lenis.resize();
                        if (typeof AOS !== 'undefined') AOS.refresh();
                    }, 350);
                });
            }
        });
    </script>
@endsection

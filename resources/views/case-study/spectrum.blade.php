@extends('layouts.app')
@section('title', 'Spectrum Life School Case Study | Digital Campus Portal')

@section('meta')
    <meta name="description" content="Explore the Spectrum Life School case study and discover a digital campus and parent engagement portal built to improve communication and school experiences.">
    <link rel="canonical" href="https://trionova.in/case-studies/spectrum-life-school">
    <meta property="og:title" content="Spectrum Life School Case Study | Digital Campus Portal">
    <meta property="og:description" content="Explore the Spectrum Life School case study and discover a digital campus and parent engagement portal built to improve communication and school experiences.">
    <meta property="og:url" content="https://trionova.in/case-studies/spectrum-life-school">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Spectrum Life School Case Study | Digital Campus Portal">
    <meta name="twitter:description" content="Explore the Spectrum Life School case study and discover a digital campus and parent engagement portal built to improve communication and school experiences.">
@endsection
@section('content')
    <!-- Liquid Fluid Hero Banner -->
    <section class="digitak-detail-hero" style="background-image: linear-gradient(180deg, rgba(9, 13, 22, 0.1) 0%, rgba(9, 13, 22, 0.22) 100%), url('{{ asset('images/case-study/spectrum-life-school/hero-banner.webp') }}');">
        <div class="fluid-blob blob-1"></div>
        <div class="fluid-blob blob-2"></div>
        <div class="fluid-blob blob-3"></div>
        <div class="fluid-blob blob-4"></div>
        <div class="digitak-hero-overlay"></div>

        <div class="container position-relative z-3 text-center">
            <div class="digitak-breadcrumb" data-aos="fade-up" data-aos-duration="300">
                <a href="{{ url('/') }}">Home</a> <span class="dot">•</span> <a href="{{ url('/case-studies') }}">Case Studies</a> <span class="dot">•</span> <span>Spectrum Life School</span>
            </div>
        </div>
    </section>

    <!-- Main Content Container -->
    <div class="container digitak-case-container digitak-detail-title-section">
        <!-- Giant Main Title (Exact Video Match) -->
        <h1 class="digitak-detail-main-title" data-aos="fade-up" data-aos-duration="300">
            Spectrum Life School – Digital Campus & Parent Engagement Portal
        </h1>

        <!-- Full Width Hero Featured Mockup Card -->
        <div class="digitak-detail-hero-card" data-aos="fade-up" data-aos-delay="50">
            <img src="{{ asset('images/case-study/spectrum-life-school/Overview-banner.webp') }}" alt="Spectrum Life School Banner" loading="lazy" decoding="async">
        </div>

        <!-- Project Overview Split Grid -->
        <div class="row g-5 align-items-start mb-5">
            <!-- Left Column: Heading & Meta -->
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Project overview</h2>
                <div class="digitak-meta-grid">
                    <div class="digitak-meta-item">
                        <div class="label">DATE:</div>
                        <div class="value">February 10, 2026</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CATEGORY:</div>
                        <div class="value">Education & EdTech</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CLIENT:</div>
                        <div class="value">Spectrum Life Institutions</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">LOCATION:</div>
                        <div class="value">Tamil Nadu, India</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Paragraph Description -->
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    Spectrum Life School sought a modern digital campus platform to connect students, teachers, and parents. Traditional communication methods created delays in sharing academic progress, fee payments, and school announcements.
                </p>
                <p class="digitak-detail-body-text">
                    Trionova built a web and mobile portal providing real-time bus tracking, digital report cards, online fee payment integration, and instant teacher-parent messaging.
                </p>
            </div>
        </div>

        <!-- Dual Showcase Gallery -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/spectrum-life-school/project-overview-1.webp') }}" alt="Spectrum Life School Overview" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/spectrum-life-school/project-overview-2.webp') }}" alt="Spectrum Digital Portal" loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <!-- Section 2: Core Technology Architecture (Square Dark Block) -->
        <div class="row g-5 align-items-start square-dark-section" data-aos="fade-up">
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Interactive learning & campus automation</h2>
            </div>
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    Teachers can record attendance and upload digital assignments in seconds. Parents receive instant mobile push notifications regarding student check-in times and homework schedules.
                </p>
                <p class="digitak-detail-body-text">
                    Integrated online payment gateways reduced manual queueing at administrative offices by 90%.
                </p>
            </div>
        </div>

        <!-- Gallery Showcase 2 -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/spectrum-life-school/project-overview-3.webp') }}" alt="Spectrum Learning Modules" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/spectrum-life-school/project-overview-4.webp') }}" alt="Spectrum Parent Dashboard" loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <!-- Section 3: Smart Insights & Results -->
        <div class="row g-5 align-items-start my-5">
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Smart insights for decisions</h2>
            </div>
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    Parent satisfaction scores surged by 95%, administrative paperwork dropped by 70%, and digital fee collection reached 98% on-time processing.
                </p>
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
            // 1. Initialize Lenis Smooth Scroll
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
        });
    </script>
@endsection

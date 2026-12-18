@extends('layouts.app')
@section('title', 'Ride Yellow Case Study | Corporate Travel App Development')

@section('meta')
    <meta name="description" content="Explore how a scalable corporate travel platform streamlined bookings, approvals, expenses, and utility management with mobile technology.">
    <link rel="canonical" href="https://trionova.in/case-studies/ride-yellow">
    <meta property="og:title" content="Ride Yellow Case Study | Corporate Travel App Development">
    <meta property="og:description" content="Explore how a scalable corporate travel platform streamlined bookings, approvals, expenses, and utility management with mobile technology.">
    <meta property="og:url" content="https://trionova.in/case-studies/ride-yellow">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Ride Yellow Case Study | Corporate Travel App Development">
    <meta name="twitter:description" content="Explore how a scalable corporate travel platform streamlined bookings, approvals, expenses, and utility management with mobile technology.">
@endsection
@section('content')
    <!-- Liquid Fluid Hero Banner -->
    <section class="digitak-detail-hero" style="background-image: linear-gradient(180deg, rgba(9, 13, 22, 0.1) 0%, rgba(9, 13, 22, 0.22) 100%), url('{{ asset('images/case-study/Ride-yellow/hero-banner.webp') }}');">
        <div class="fluid-blob blob-1"></div>
        <div class="fluid-blob blob-2"></div>
        <div class="fluid-blob blob-3"></div>
        <div class="fluid-blob blob-4"></div>
        <div class="digitak-hero-overlay"></div>

        <div class="container position-relative z-3 text-center">
            <div class="digitak-breadcrumb" data-aos="fade-up" data-aos-duration="300">
                <a href="{{ url('/') }}">Home</a> <span class="dot">•</span> <a href="{{ url('/case-studies') }}">Case Studies</a> <span class="dot">•</span> <span>Ride Yellow</span>
            </div>
        </div>
    </section>

    <!-- Main Content Container -->
    <div class="container digitak-case-container digitak-detail-title-section">
        <!-- Giant Main Title (Exact Video Match) -->
        <h1 class="digitak-detail-main-title" data-aos="fade-up" data-aos-duration="300">
            Ride Yellow – Corporate Travel & Utility Management Platform
        </h1>

        <!-- Full Width Hero Featured Mockup Card -->
        <div class="digitak-detail-hero-card" data-aos="fade-up" data-aos-delay="50">
            <img src="{{ asset('images/case-study/Ride-yellow/overview-banner.webp') }}" alt="Ride Yellow Platform Banner" loading="lazy" decoding="async">
        </div>

        <!-- Project Overview Split Grid -->
        <div class="row g-5 align-items-start mb-5">
            <!-- Left Column: Heading & Meta -->
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Project overview</h2>
                <div class="digitak-meta-grid">
                    <div class="digitak-meta-item">
                        <div class="label">DATE:</div>
                        <div class="value">March 14, 2026</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CATEGORY:</div>
                        <div class="value">E-Commerce & Mobility</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CLIENT:</div>
                        <div class="value">Ride Yellow Systems</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">LOCATION:</div>
                        <div class="value">UAE</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Paragraph Description -->
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    Ride Yellow needed a unified digital platform to streamline corporate travel and utility management, eliminating the inefficiencies of fragmented tools for booking, approvals, expenses, and bill payments. We developed a scalable cross-platform mobile app using Flutter, integrating third-party travel services and enterprise workflows into a single system.
                </p>
                <p class="digitak-detail-body-text">
                    The solution delivered a secure, user-friendly platform that boosted productivity, reduced operational costs, and enhanced Ride Yellow’s corporate travel services. Centralized dashboards provided administrators with real-time insights and automated expense tracking.
                </p>
            </div>
        </div>

        <!-- Dual Showcase Gallery -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ride-yellow/Project-overview-1.webp') }}" alt="Ride Yellow Overview" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ride-yellow/Project-overview-2.webp') }}" alt="Ride Yellow Booking Flow" loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <!-- Section 2: Core Engineering & Architecture (Square Dark Block) -->
        <div class="row g-5 align-items-start square-dark-section" data-aos="fade-up">
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Integrated corporate booking & utility platform</h2>
            </div>
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    To eliminate fragmented travel booking and delayed expense approvals, Trionova built a centralized cloud engine with automated approval workflows. Employees can book rides, track utility expenses, and receive manager approvals in real time within a unified native experience.
                </p>
                <p class="digitak-detail-body-text">
                    Automated corporate policy checks ensure that travel requests automatically enforce spending limits and corporate guidelines before dispatch.
                </p>
            </div>
        </div>

        <!-- Gallery Showcase 2 -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ride-yellow/Project-overview-3.webp') }}" alt="Analytics Dashboard" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ride-yellow/Project-overview-4.webp') }}" alt="Enterprise Integration" loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <!-- Section 3: Smart Insights & Business Results -->
        <div class="row g-5 align-items-start my-5">
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Smart insights for decisions</h2>
            </div>
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    With real-time analytics and centralized travel auditing, corporate clients reduced corporate travel administration overhead by over 45% while achieving 99.9% billing accuracy across fleet utility management.
                </p>
                <p class="digitak-detail-body-text">
                    Employees achieved 3x faster travel booking times, while administrative leaders gained total financial transparency over multi-city corporate travel accounts.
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

@extends('layouts.app')
@section('title', 'Ganesh Electricals Case Study | B2B Electrical Procurement App')

@section('meta')
    <meta name="description" content="Explore the Ganesh Electricals case study and discover a B2B procurement app designed to simplify industrial electrical sourcing and business operations.">
    <link rel="canonical" href="https://trionova.in/case-studies/ganesh-electricals">
    <meta property="og:title" content="Ganesh Electricals Case Study | B2B Electrical Procurement App">
    <meta property="og:description" content="Explore the Ganesh Electricals case study and discover a B2B procurement app designed to simplify industrial electrical sourcing and business operations.">
    <meta property="og:url" content="https://trionova.in/case-studies/ganesh-electricals">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Ganesh Electricals Case Study | B2B Electrical Procurement App">
    <meta name="twitter:description" content="Explore the Ganesh Electricals case study and discover a B2B procurement app designed to simplify industrial electrical sourcing and business operations.">
@endsection
@section('content')
    <!-- Liquid Fluid Hero Banner -->
    <section class="digitak-detail-hero" style="background-image: linear-gradient(180deg, rgba(9, 13, 22, 0.1) 0%, rgba(9, 13, 22, 0.22) 100%), url('{{ asset('images/case-study/Ganesh-Electricals/hero-banner.webp') }}');">
        <div class="fluid-blob blob-1"></div>
        <div class="fluid-blob blob-2"></div>
        <div class="fluid-blob blob-3"></div>
        <div class="fluid-blob blob-4"></div>
        <div class="digitak-hero-overlay"></div>

        <div class="container position-relative z-3 text-center">
            <div class="digitak-breadcrumb" data-aos="fade-up" data-aos-duration="300">
                <a href="{{ url('/') }}">Home</a> <span class="dot">•</span> <a href="{{ url('/case-studies') }}">Case Studies</a> <span class="dot">•</span> <span>Ganesh Electricals</span>
            </div>
        </div>
    </section>

    <!-- Main Content Container -->
    <div class="container digitak-case-container digitak-detail-title-section">
        <!-- Giant Main Title (Exact Video Match) -->
        <h1 class="digitak-detail-main-title" data-aos="fade-up" data-aos-duration="300">
            Ganesh Electricals – B2B Industrial Electrical Procurement App
        </h1>

        <!-- Full Width Hero Featured Mockup Card -->
        <div class="digitak-detail-hero-card" data-aos="fade-up" data-aos-delay="50">
            <img src="{{ asset('images/case-study/Ganesh-Electricals/overview-banner.webp') }}" alt="Ganesh Electricals Banner" loading="lazy" decoding="async">
        </div>

        <!-- Project Overview Split Grid -->
        <div class="row g-5 align-items-start mb-5">
            <!-- Left Column: Heading & Meta -->
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Project overview</h2>
                <div class="digitak-meta-grid">
                    <div class="digitak-meta-item">
                        <div class="label">DATE:</div>
                        <div class="value">March 02, 2026</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CATEGORY:</div>
                        <div class="value">Industrial Supply & B2B</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CLIENT:</div>
                        <div class="value">Ganesh Electricals Ltd.</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">LOCATION:</div>
                        <div class="value">Chennai, India</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Paragraph Description -->
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    Ganesh Electricals needed a digital ordering platform to connect industrial buyers, electrical contractors, and wholesale distributors. Manual phone orders and paper catalogs led to pricing discrepancies and fulfillment bottlenecks.
                </p>
                <p class="digitak-detail-body-text">
                    Trionova developed a cross-platform mobile app featuring real-time inventory checks, bulk order discounts, credit management, and automated GST billing integrations.
                </p>
            </div>
        </div>

        <!-- Dual Showcase Gallery -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ganesh-Electricals/project-overview-1.webp') }}" alt="Ganesh Electricals Overview" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ganesh-Electricals/project-overview-2.webp') }}" alt="Ganesh Electricals App" loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <!-- Section 2: Core Engineering Architecture (Square Dark Block) -->
        <div class="row g-5 align-items-start square-dark-section" data-aos="fade-up">
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Bulk ordering & automated ERP sync</h2>
            </div>
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    Contractors can now scan product barcodes, order switchgear, cables, and transformers directly from job sites, and track order dispatch in real time.
                </p>
                <p class="digitak-detail-body-text">
                    Direct integration with warehouse ERPs eliminated 90% of manual order entry errors and accelerated order dispatch timelines.
                </p>
            </div>
        </div>

        <!-- Gallery Showcase 2 -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ganesh-Electricals/project-overview-3.webp') }}" alt="Ganesh Electricals Catalog" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ganesh-Electricals/project-overview-4.webp') }}" alt="Ganesh Electricals Dashboard" loading="lazy" decoding="async">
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
                    Ganesh Electricals experienced a 180% increase in repeat contractor orders, reduced dispatch turnaround time from 48 hours to under 6 hours, and expanded B2B market reach across South India.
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

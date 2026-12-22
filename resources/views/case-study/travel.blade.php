@extends('layouts.app')
@section('title', config('case_studies.items.global-travel.title'))

@section('meta')
    @include('partials.case-study-seo', ['slug' => 'global-travel'])
@endsection
@section('content')
<article>
    <!-- Liquid Fluid Hero Banner -->
    <section class="digitak-detail-hero" style="background-image: linear-gradient(180deg, rgba(9, 13, 22, 0.1) 0%, rgba(9, 13, 22, 0.22) 100%), url('{{ asset('images/case-study/BET/hero-banner.webp') }}'); --hero-mobile: url('{{ asset('images/case-study/BET/hero-banner-m.webp') }}');">
        <div class="fluid-blob blob-1"></div>
        <div class="fluid-blob blob-2"></div>
        <div class="fluid-blob blob-3"></div>
        <div class="fluid-blob blob-4"></div>
        <div class="digitak-hero-overlay"></div>

        <div class="container position-relative z-3 text-center">
            <div class="digitak-breadcrumb" data-aos="fade-up" data-aos-duration="300">
                <a href="{{ url('/') }}">Home</a> <span class="dot">•</span> <a href="{{ url('/case-studies') }}">Case Studies</a> <span class="dot">•</span> <span>Global Travel Engine</span>
            </div>
        </div>
    </section>

    <!-- Main Content Container -->
    <div class="container digitak-case-container digitak-detail-title-section">
        <!-- Giant Main Title (Exact Video Match) -->
        <h1 class="digitak-detail-main-title" data-aos="fade-up" data-aos-duration="300">
            Global Travel Engine – Next-Gen Travel Aggregation Platform
        </h1>

        <!-- Full Width Hero Featured Mockup Card -->
        <div class="digitak-detail-hero-card" data-aos="fade-up" data-aos-delay="50">
            <img src="{{ asset('images/case-study/BET/overview-banner.webp') }}" srcset="{{ asset('images/case-study/BET/overview-banner-800w.webp') }} 800w, {{ asset('images/case-study/BET/overview-banner-1000w.webp') }} 1000w, {{ asset('images/case-study/BET/overview-banner.webp') }} 1400w" sizes="(min-width: 1400px) 1296px, (min-width: 1200px) 1116px, (min-width: 992px) 980px, (min-width: 768px) 700px, (min-width: 577px) 516px, max(calc(100vw - 40px), 490px)" alt="Global Travel Engine travel aggregation platform overview" width="1400" height="800" loading="eager" fetchpriority="high" decoding="async">
        </div>

        <!-- Project Overview Split Grid -->
        <div class="row g-5 align-items-start mb-5">
            <!-- Left Column: Heading & Meta -->
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Project overview</h2>
                <div class="digitak-meta-grid">
                    <div class="digitak-meta-item">
                        <div class="label">DATE:</div>
                        <div class="value">March 11, 2026</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CATEGORY:</div>
                        <div class="value">Travel & Hospitality</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CLIENT:</div>
                        <div class="value">Global Travel Group</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">LOCATION:</div>
                        <div class="value">Dubai, UAE</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Paragraph Description -->
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    Global Travel Group needed an enterprise-grade booking engine capable of aggregating flight, hotel, and car rental inventories across 100+ global GDS and API providers in real time.
                </p>
                <p class="digitak-detail-body-text">
                    Trionova engineered a <a href="{{ url('/software-development-company-chennai') }}" class="digitak-inline-link">high-concurrency microservice engine</a> with intelligent caching, multi-currency dynamic pricing, and automated booking confirmation workflows.
                </p>
            </div>
        </div>

        <!-- Dual Showcase Gallery -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/BET/project-overview-1.webp') }}" alt="Global Travel Engine booking platform project overview" width="700" height="600" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/BET/project-overview-2.webp') }}" alt="Global Travel Booking Flow" width="700" height="600" loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <!-- Section 2: Core Technology Architecture (Square Dark Block) -->
        <div class="row g-5 align-items-start square-dark-section" data-aos="fade-up">
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Low-latency API aggregation & dynamic search</h2>
            </div>
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    Using Redis distributed caching and asynchronous GraphQL APIs, Global Travel Engine delivers sub-second search results across millions of itinerary combinations.
                </p>
            </div>
        </div>

        <!-- Gallery Showcase 2 -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/BET/project-overview-3.webp') }}" alt="Global Travel analytics engine" width="700" height="600" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/BET/project-overview-4.webp') }}" alt="Global Travel API aggregator" width="700" height="600" loading="lazy" decoding="async">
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
                    The platform handles over 50,000 daily active booking searches, boosted conversion rates by 42%, and reduced API latency from 4.5 seconds down to 400 milliseconds.
                </p>
            </div>
        </div>
    </div>
</article>
@endsection

@section('scripts')
    @include('partials.case-study-scripts')
@endsection

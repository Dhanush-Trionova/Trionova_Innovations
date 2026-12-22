@extends('layouts.app')
@section('title', config('case_studies.items.dots-fashion.title'))

@section('meta')
    @include('partials.case-study-seo', ['slug' => 'dots-fashion'])
@endsection
@section('content')
<article>
    <!-- Liquid Fluid Hero Banner -->
    <section class="digitak-detail-hero" style="background-image: linear-gradient(180deg, rgba(9, 13, 22, 0.1) 0%, rgba(9, 13, 22, 0.22) 100%), url('{{ asset('images/case-study/Dots/hero-banner.webp') }}'); --hero-mobile: url('{{ asset('images/case-study/Dots/hero-banner-m.webp') }}');">
        <div class="fluid-blob blob-1"></div>
        <div class="fluid-blob blob-2"></div>
        <div class="fluid-blob blob-3"></div>
        <div class="fluid-blob blob-4"></div>
        <div class="digitak-hero-overlay"></div>

        <div class="container position-relative z-3 text-center">
            <div class="digitak-breadcrumb" data-aos="fade-up" data-aos-duration="300">
                <a href="{{ url('/') }}">Home</a> <span class="dot">•</span> <a href="{{ url('/case-studies') }}">Case Studies</a> <span class="dot">•</span> <span>Dots Fashion</span>
            </div>
        </div>
    </section>

    <!-- Main Content Container -->
    <div class="container digitak-case-container digitak-detail-title-section">
        <!-- Giant Main Title (Exact Video Match) -->
        <h1 class="digitak-detail-main-title" data-aos="fade-up" data-aos-duration="300">
            Dots Fashion – Omnichannel E-Commerce Storefront
        </h1>

        <!-- Full Width Hero Featured Mockup Card -->
        <div class="digitak-detail-hero-card" data-aos="fade-up" data-aos-delay="50">
            <img src="{{ asset('images/case-study/Dots/Overview-banner.webp') }}" srcset="{{ asset('images/case-study/Dots/Overview-banner-800w.webp') }} 800w, {{ asset('images/case-study/Dots/Overview-banner-1000w.webp') }} 1000w, {{ asset('images/case-study/Dots/Overview-banner.webp') }} 1400w" sizes="(min-width: 1400px) 1296px, (min-width: 1200px) 1116px, (min-width: 992px) 980px, (min-width: 768px) 700px, (min-width: 577px) 516px, max(calc(100vw - 40px), 490px)" alt="Dots Fashion omnichannel e-commerce storefront overview" width="1400" height="800" loading="eager" fetchpriority="high" decoding="async">
        </div>

        <!-- Project Overview Split Grid -->
        <div class="row g-5 align-items-start mb-5">
            <!-- Left Column: Heading & Meta -->
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Project overview</h2>
                <div class="digitak-meta-grid">
                    <div class="digitak-meta-item">
                        <div class="label">DATE:</div>
                        <div class="value">January 15, 2026</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CATEGORY:</div>
                        <div class="value">Retail & E-Commerce</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CLIENT:</div>
                        <div class="value">Dots Fashion Retail</div>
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
                    Dots Fashion required a high-performance <a href="{{ url('/web-development-company-chennai') }}" class="digitak-inline-link">web and mobile e-commerce platform</a> capable of handling intense flash sales, real-time multi-store inventory synchronization, and AI-driven personalized product recommendations.
                </p>
                <p class="digitak-detail-body-text">
                    Trionova engineered a microservice-based e-commerce platform paired with a lightning-fast progressive web app (PWA) and <a href="{{ url('/mobile-app-company-in-chennai') }}" class="digitak-inline-link">native mobile apps</a>, resulting in seamless checkout experiences and elevated customer retention rates.
                </p>
            </div>
        </div>

        <!-- Dual Showcase Gallery -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Dots/project-overview-1.webp') }}" srcset="{{ asset('images/case-study/Dots/project-overview-1-800w.webp') }} 800w, {{ asset('images/case-study/Dots/project-overview-1.webp') }} 1600w" sizes="(min-width: 1400px) 636px, (min-width: 1200px) 600px, (min-width: 992px) 600px, (min-width: 768px) 450px, (min-width: 577px) 516px, max(calc(100vw - 40px), 450px)" alt="Dots Fashion e-commerce platform project overview" width="1600" height="1280" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Dots/project-overview-2.webp') }}" srcset="{{ asset('images/case-study/Dots/project-overview-2-800w.webp') }} 800w, {{ asset('images/case-study/Dots/project-overview-2.webp') }} 1024w" sizes="(min-width: 1400px) 636px, (min-width: 1200px) 546px, (min-width: 992px) 480px, (min-width: 768px) 360px, (min-width: 577px) 516px, max(calc(100vw - 40px), 360px)" alt="Dots Fashion storefront showcase" width="1024" height="1024" loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <!-- Section 2: Core Engineering Architecture (Square Dark Block) -->
        <div class="row g-5 align-items-start square-dark-section" data-aos="fade-up">
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">High-velocity checkout & inventory engine</h2>
            </div>
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    By implementing sub-second page loads, 1-click checkout options, and seamless payment gateway integrations (Razorpay, Stripe, UPI), Dots Fashion eliminated cart abandonment caused by slow load times.
                </p>
                <p class="digitak-detail-body-text">
                    The backend dashboard provides store managers with automated replenishment alerts, multi-warehouse order routing, and real-time sales analytics.
                </p>
            </div>
        </div>

        <!-- Gallery Showcase 2 -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Dots/project-overview-3-optimized.webp') }}" srcset="{{ asset('images/case-study/Dots/project-overview-3-optimized-800w.webp') }} 800w, {{ asset('images/case-study/Dots/project-overview-3-optimized.webp') }} 1200w" sizes="(min-width: 1400px) 636px, (min-width: 1200px) 546px, (min-width: 992px) 456px, (min-width: 768px) 336px, (min-width: 577px) 516px, calc(100vw - 40px)" alt="Dots mobile app screen with cleaning service offers" width="1200" height="1583" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Dots/project-overview-4.webp') }}" alt="Dots Fashion web app interface" width="800" height="604" loading="lazy" decoding="async">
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
                    Following the platform launch, Dots Fashion achieved a 210% increase in mobile online sales, a 40% boost in average order value (AOV), and maintained 99.99% uptime during peak holiday sales events.
                </p>
            </div>
        </div>
    </div>
</article>
@endsection

@section('scripts')
    @include('partials.case-study-scripts')
@endsection

@extends('layouts.app')
@section('title', config('case_studies.items.ganesh-electricals.title'))

@section('meta')
    @include('partials.case-study-seo', ['slug' => 'ganesh-electricals'])
@endsection
@section('content')
<article>
    <!-- Liquid Fluid Hero Banner -->
    <section class="digitak-detail-hero" style="background-image: linear-gradient(180deg, rgba(9, 13, 22, 0.1) 0%, rgba(9, 13, 22, 0.22) 100%), url('{{ asset('images/case-study/Ganesh-Electricals/hero-banner.webp') }}'); --hero-mobile: url('{{ asset('images/case-study/Ganesh-Electricals/hero-banner-m.webp') }}');">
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
            <img src="{{ asset('images/case-study/Ganesh-Electricals/overview-banner.webp') }}" srcset="{{ asset('images/case-study/Ganesh-Electricals/overview-banner-800w.webp') }} 800w, {{ asset('images/case-study/Ganesh-Electricals/overview-banner-1000w.webp') }} 1000w, {{ asset('images/case-study/Ganesh-Electricals/overview-banner.webp') }} 1376w" sizes="(min-width: 1400px) 1296px, (min-width: 1200px) 1116px, (min-width: 992px) 1004px, (min-width: 768px) 717px, (min-width: 577px) 516px, max(calc(100vw - 40px), 502px)" alt="Ganesh Electricals B2B electrical procurement app overview" width="1376" height="768" loading="eager" fetchpriority="high" decoding="async">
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
                    Trionova developed a <a href="{{ url('/mobile-app-company-in-chennai') }}" class="digitak-inline-link">cross-platform mobile app</a> featuring real-time inventory checks, bulk order discounts, credit management, and automated GST billing integrations.
                </p>
            </div>
        </div>

        <!-- Dual Showcase Gallery -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ganesh-Electricals/project-overview-1.webp') }}" srcset="{{ asset('images/case-study/Ganesh-Electricals/project-overview-1-800w.webp') }} 800w, {{ asset('images/case-study/Ganesh-Electricals/project-overview-1.webp') }} 1264w" sizes="(min-width: 1400px) 716px, (min-width: 1200px) 716px, (min-width: 992px) 716px, (min-width: 768px) 537px, (min-width: 577px) 537px, max(calc(100vw - 40px), 537px)" alt="Ganesh Electricals procurement app project overview" width="1264" height="848" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ganesh-Electricals/project-overview-2.webp') }}" srcset="{{ asset('images/case-study/Ganesh-Electricals/project-overview-2-800w.webp') }} 800w, {{ asset('images/case-study/Ganesh-Electricals/project-overview-2.webp') }} 1024w" sizes="(min-width: 1400px) 636px, (min-width: 1200px) 546px, (min-width: 992px) 480px, (min-width: 768px) 360px, (min-width: 577px) 516px, max(calc(100vw - 40px), 360px)" alt="Ganesh Electricals mobile ordering app screens" width="1024" height="1024" loading="lazy" decoding="async">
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
                    Direct integration with <a href="{{ url('/software-development-company-chennai') }}" class="digitak-inline-link">warehouse ERPs</a> eliminated 90% of manual order entry errors and accelerated order dispatch timelines.
                </p>
            </div>
        </div>

        <!-- Gallery Showcase 2 -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ganesh-Electricals/project-overview-3.webp') }}" srcset="{{ asset('images/case-study/Ganesh-Electricals/project-overview-3-800w.webp') }} 800w, {{ asset('images/case-study/Ganesh-Electricals/project-overview-3.webp') }} 1024w" sizes="(min-width: 1400px) 636px, (min-width: 1200px) 546px, (min-width: 992px) 480px, (min-width: 768px) 360px, (min-width: 577px) 516px, max(calc(100vw - 40px), 360px)" alt="Ganesh Electricals electrical product catalog" width="1024" height="1024" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/Ganesh-Electricals/project-overview-4.webp') }}" srcset="{{ asset('images/case-study/Ganesh-Electricals/project-overview-4-800w.webp') }} 800w, {{ asset('images/case-study/Ganesh-Electricals/project-overview-4.webp') }} 1024w" sizes="(min-width: 1400px) 636px, (min-width: 1200px) 546px, (min-width: 992px) 480px, (min-width: 768px) 360px, (min-width: 577px) 516px, max(calc(100vw - 40px), 360px)" alt="Ganesh Electricals order management dashboard" width="1024" height="1024" loading="lazy" decoding="async">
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
</article>
@endsection

@section('scripts')
    @include('partials.case-study-scripts')
@endsection

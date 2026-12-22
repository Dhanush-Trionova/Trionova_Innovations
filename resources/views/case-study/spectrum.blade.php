@extends('layouts.app')
@section('title', config('case_studies.items.spectrum-life-school.title'))

@section('meta')
    @include('partials.case-study-seo', ['slug' => 'spectrum-life-school'])
@endsection
@section('content')
<article>
    <!-- Liquid Fluid Hero Banner -->
    <section class="digitak-detail-hero" style="background-image: linear-gradient(180deg, rgba(9, 13, 22, 0.1) 0%, rgba(9, 13, 22, 0.22) 100%), url('{{ asset('images/case-study/spectrum-life-school/hero-banner.webp') }}'); --hero-mobile: url('{{ asset('images/case-study/spectrum-life-school/hero-banner-m.webp') }}');">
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
            <img src="{{ asset('images/case-study/spectrum-life-school/Overview-banner.webp') }}" srcset="{{ asset('images/case-study/spectrum-life-school/Overview-banner-800w.webp') }} 800w, {{ asset('images/case-study/spectrum-life-school/Overview-banner-1000w.webp') }} 1000w, {{ asset('images/case-study/spectrum-life-school/Overview-banner.webp') }} 1400w" sizes="(min-width: 1400px) 1296px, (min-width: 1200px) 1116px, (min-width: 992px) 980px, (min-width: 768px) 700px, (min-width: 577px) 516px, max(calc(100vw - 40px), 490px)" alt="Spectrum Life School digital campus portal overview" width="1400" height="800" loading="eager" fetchpriority="high" decoding="async">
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
                    Trionova built a <a href="{{ url('/web-development-company-chennai') }}" class="digitak-inline-link">web and mobile portal</a> providing real-time bus tracking, digital report cards, online fee payment integration, and instant teacher-parent messaging.
                </p>
            </div>
        </div>

        <!-- Dual Showcase Gallery -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/spectrum-life-school/project-overview-1.webp') }}" alt="Spectrum Life School parent engagement portal project overview" width="700" height="600" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/spectrum-life-school/project-overview-2.webp') }}" alt="Spectrum Life School digital campus portal screens" width="700" height="600" loading="lazy" decoding="async">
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
                    <img src="{{ asset('images/case-study/spectrum-life-school/project-overview-3.webp') }}" alt="Spectrum Life School learning modules" width="700" height="600" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/spectrum-life-school/project-overview-4.webp') }}" alt="Spectrum Life School parent dashboard" width="700" height="600" loading="lazy" decoding="async">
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
</article>
@endsection

@section('scripts')
    @include('partials.case-study-scripts')
@endsection

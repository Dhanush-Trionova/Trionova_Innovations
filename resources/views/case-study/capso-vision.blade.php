@extends('layouts.app')
@section('title', 'CapsoVision Case Study | Capsule Endoscopy Diagnostics Portal')

@section('meta')
    <meta name="description" content="Explore the CapsoVision case study and discover a capsule endoscopy diagnostics portal designed to support efficient medical imaging and clinical workflows.">
    <link rel="canonical" href="https://trionova.in/case-studies/capsovision">
    <meta property="og:title" content="CapsoVision Case Study | Capsule Endoscopy Diagnostics Portal">
    <meta property="og:description" content="Explore the CapsoVision case study and discover a capsule endoscopy diagnostics portal designed to support efficient medical imaging and clinical workflows.">
    <meta property="og:url" content="https://trionova.in/case-studies/capsovision">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="CapsoVision Case Study | Capsule Endoscopy Diagnostics Portal">
    <meta name="twitter:description" content="Explore the CapsoVision case study and discover a capsule endoscopy diagnostics portal designed to support efficient medical imaging and clinical workflows.">
@endsection
@section('content')
    <!-- Liquid Fluid Hero Banner -->
    <section class="digitak-detail-hero" style="background-image: linear-gradient(180deg, rgba(9, 13, 22, 0.1) 0%, rgba(9, 13, 22, 0.22) 100%), url('{{ asset('images/case-study/capso-vision/Hero-banner.webp') }}');">
        <div class="fluid-blob blob-1"></div>
        <div class="fluid-blob blob-2"></div>
        <div class="fluid-blob blob-3"></div>
        <div class="fluid-blob blob-4"></div>
        <div class="digitak-hero-overlay"></div>

        <div class="container position-relative z-3 text-center">
            <div class="digitak-breadcrumb" data-aos="fade-up" data-aos-duration="300">
                <a href="{{ url('/') }}">Home</a> <span class="dot">•</span> <a href="{{ url('/case-studies') }}">Case Studies</a> <span class="dot">•</span> <span>CapsoVision</span>
            </div>
        </div>
    </section>

    <!-- Main Content Container -->
    <div class="container digitak-case-container digitak-detail-title-section">
        <!-- Giant Main Title (Exact Video Match) -->
        <h1 class="digitak-detail-main-title" data-aos="fade-up" data-aos-duration="300">
            CapsoVision – Capsule Endoscopy Diagnostics Portal
        </h1>

        <!-- Full Width Hero Featured Mockup Card -->
        <div class="digitak-detail-hero-card" data-aos="fade-up" data-aos-delay="50">
            <img src="{{ asset('images/case-study/capso-vision/overview.webp') }}" alt="CapsoVision Banner" loading="lazy" decoding="async">
        </div>

        <!-- Project Overview Split Grid -->
        <div class="row g-5 align-items-start mb-5">
            <!-- Left Column: Heading & Meta -->
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">Project overview</h2>
                <div class="digitak-meta-grid">
                    <div class="digitak-meta-item">
                        <div class="label">DATE:</div>
                        <div class="value">January 24, 2026</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CATEGORY:</div>
                        <div class="value">MedTech & Devices</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">CLIENT:</div>
                        <div class="value">CapsoVision Inc.</div>
                    </div>
                    <div class="digitak-meta-item">
                        <div class="label">LOCATION:</div>
                        <div class="value">California, USA</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Paragraph Description -->
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    CapsoVision required a high-security medical cloud portal to ingest, process, and display 360-degree capsule endoscopy video feeds for gastroenterology specialists worldwide.
                </p>
                <p class="digitak-detail-body-text">
                    Trionova developed a HIPAA-compliant cloud portal equipped with AI anomaly highlighting, high-speed DICOM imaging renderers, and secure remote diagnostic collaboration tools.
                </p>
            </div>
        </div>

        <!-- Dual Showcase Gallery -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/capso-vision/Project-overview.webp') }}" alt="CapsoVision Overview" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/capso-vision/Project-overview-1.webp') }}" alt="CapsoVision Diagnostics" loading="lazy" decoding="async">
                </div>
            </div>
        </div>

        <!-- Section 2: Core Technology Architecture (Square Dark Block) -->
        <div class="row g-5 align-items-start square-dark-section" data-aos="fade-up">
            <div class="col-12 col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <h2 class="digitak-section-heading">360° Diagnostic imaging & AI detection</h2>
            </div>
            <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-delay="200">
                <p class="digitak-detail-body-text">
                    The portal automatically parses gigabytes of high-frame-rate capsule video data, reducing physician review time by highlighting polyps and vascular lesions with high precision.
                </p>
            </div>
        </div>

        <!-- Gallery Showcase 2 -->
        <div class="row g-4 digitak-gallery-row">
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/capso-vision/Project-overview-3.webp') }}" alt="CapsoVision AI Analysis" loading="lazy" decoding="async">
                </div>
            </div>
            <div class="col-12 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="digitak-gallery-card">
                    <img src="{{ asset('images/case-study/capso-vision/Project-overview-4.webp') }}" alt="CapsoVision Portal Interface" loading="lazy" decoding="async">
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
                    Physicians achieved 50% faster diagnostic report turnaround times, while international clinics gained seamless cloud access to patient scans without specialized local hardware.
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

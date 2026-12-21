@extends('layouts.app')
@php($caseStudies = config('case_studies.items'))
@section('title', config('case_studies.listing.title'))

@section('meta')
    @include('partials.case-study-seo')
@endsection
@section('content')
    <div class="digitak-case-wrapper">

        <!-- Premium Square-Style Fluid Hero Banner Section -->
        <section class="digitak-hero-liquid-banner" style="background-image: linear-gradient(180deg, rgb(9 13 22 / 39%) 0%, rgb(9 13 22 / 52%) 100%), url('{{ asset('images/case-study/main-banner.webp') }}'); --hero-mobile: url('{{ asset('images/case-study/main-banner-m.webp') }}');">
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
            {{-- Section heading for the document outline (H1 > H2 > H3 cards); visually hidden so the design is unchanged. --}}
            <h2 class="visually-hidden">Software, web and mobile app development projects</h2>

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

            <!-- Tab Contents (cards are rendered from config/case_studies.php via partials/case-study-card) -->
            <div class="tab-content">

                {{-- ALL PROJECTS --}}
                <div class="tab-pane fade show active" id="All" role="tabpanel">

                    <!-- Row 1: Large Cards (520px) - visible on first load, so not lazy-loaded -->
                    <div class="row g-4 mb-4">
                        @include('partials.case-study-card', ['item' => $caseStudies['ride-yellow'], 'size' => 'lg', 'delay' => 100, 'eager' => true])
                        @include('partials.case-study-card', ['item' => $caseStudies['dots-fashion'], 'size' => 'lg', 'delay' => 200, 'eager' => true])
                    </div>

                    <!-- Row 2: Medium Cards (440px) -->
                    <div class="row g-4 mb-4">
                        @include('partials.case-study-card', ['item' => $caseStudies['global-travel'], 'size' => 'md', 'delay' => 100])
                        @include('partials.case-study-card', ['item' => $caseStudies['scribe-ai'], 'size' => 'md', 'delay' => 200])
                        @include('partials.case-study-card', ['item' => $caseStudies['ganesh-electricals'], 'size' => 'md', 'delay' => 300])
                    </div>

                    <!-- Row 3: Large Cards (520px) -->
                    <div class="row g-4 mb-4">
                        @include('partials.case-study-card', ['item' => $caseStudies['spectrum-life-school'], 'size' => 'lg', 'delay' => 100])
                        @include('partials.case-study-card', ['item' => $caseStudies['capsovision'], 'size' => 'lg', 'delay' => 200])
                    </div>

                    <!-- Row 4: Medium Cards (440px) -->
                    <div class="row g-4 mb-4">
                        @include('partials.case-study-card', ['item' => $caseStudies['nova-cosmetics'], 'size' => 'md', 'delay' => 100])
                        @include('partials.case-study-card', ['item' => $caseStudies['cliff-academy'], 'size' => 'md', 'delay' => 200])
                        @include('partials.case-study-card', ['item' => $caseStudies['madhura-polymers'], 'size' => 'md', 'delay' => 300])
                    </div>

                    <!-- Row 5: Full Width Single Card (1 Column) -->
                    <div class="row g-4 mt-1">
                        @include('partials.case-study-card', ['item' => $caseStudies['mangalyacheppu'], 'size' => 'full', 'delay' => 100])
                    </div>
                </div>

                {{-- WEB DEVELOPMENT TAB --}}
                <div class="tab-pane fade" id="Web" role="tabpanel">
                    <div class="row g-4 mb-4">
                        @include('partials.case-study-card', ['item' => $caseStudies['spectrum-life-school'], 'size' => 'lg'])
                        @include('partials.case-study-card', ['item' => $caseStudies['capsovision'], 'size' => 'lg'])
                    </div>

                    <div class="row g-4">
                        @include('partials.case-study-card', ['item' => $caseStudies['nova-cosmetics'], 'size' => 'md'])
                        @include('partials.case-study-card', ['item' => $caseStudies['cliff-academy'], 'size' => 'md'])
                        @include('partials.case-study-card', ['item' => $caseStudies['madhura-polymers'], 'size' => 'md'])
                    </div>
                </div>

                {{-- MOBILE APPS TAB --}}
                <div class="tab-pane fade" id="Mobile" role="tabpanel">
                    <!-- Row 1: 2 Big Cards -->
                    <div class="row g-4 mb-4">
                        @include('partials.case-study-card', ['item' => $caseStudies['ride-yellow'], 'size' => 'lg', 'tag' => 'MOBILITY & RETAIL, 2026', 'titleRest' => ''])
                        @include('partials.case-study-card', ['item' => $caseStudies['dots-fashion'], 'size' => 'lg'])
                    </div>

                    <!-- Row 2: 3 Small/Medium Cards -->
                    <div class="row g-4">
                        @include('partials.case-study-card', ['item' => $caseStudies['global-travel'], 'size' => 'md'])
                        @include('partials.case-study-card', ['item' => $caseStudies['scribe-ai'], 'size' => 'md'])
                        @include('partials.case-study-card', ['item' => $caseStudies['ganesh-electricals'], 'size' => 'md', 'titleRest' => ''])
                    </div>

                    <!-- Row 3: Full Width Single Card (1 Column) -->
                    <div class="row g-4 mt-1">
                        @include('partials.case-study-card', ['item' => $caseStudies['mangalyacheppu'], 'size' => 'full'])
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
@endsection

@section('scripts')
    @include('partials.case-study-scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Dynamic Card Visibility Manager (Max 10 cards initially, Load More only if > 10 cards)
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

                if (window.csLenis) window.csLenis.resize();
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

                        if (window.csLenis) window.csLenis.resize();
                        if (typeof AOS !== 'undefined') AOS.refresh();
                    }, 350);
                });
            }
        });
    </script>
@endsection

@extends('layouts.app')
@section('title', 'Scriberry - AI Medical Scribe | Trionova Innovations')

@section('meta')
    <meta name="description" content="Scriberry by Trionova Innovations is an AI medical scribe that captures clinical conversations and turns them into accurate notes across medical workflows.">
    <link rel="canonical" href="{{ $canonicalUrl }}" />
    <meta property="og:title" content="Scriberry - AI Medical Scribe | Trionova Innovations" />
    <meta property="og:url" content="{{ $canonicalUrl }}" />
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5JZ9G2GT');</script>
<!-- End Google Tag Manager -->
    <link rel="stylesheet" href="{{ asset('css/scriberry.css') }}" />
@endsection
@section('content')

    <body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5JZ9G2GT"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

        <div class="hero-banner style-1">
            <div class="container">
                <div class="inner-wrapper">
                    <div class="row align-items-end h-100">
                        <div class="col-lg-6 col-sm-12 align-self-center">
                            {{-- <div class="container"> --}}
                                <div class="banner-content">
                                    <nav class="breadcrumb breadcrumb-b">
                                        <a class="navigation-arr" href="/service.html"><img src="https://d3t43dynlnxdoh.cloudfront.net/assets/images/nav-arrow-black.svg"
                                                alt="Navigation arrow" loading="lazy" decoding="async"></a>
                                        <a class="breadcrumb-item" href="/">Home</a>
                                        <a class="breadcrumb-item breadcrumb-service" href="javascript:void()">Products</a>
                                        <span class="breadcrumb-item active">Scribeberry</span>
                                    </nav>
                                    <h1 class="title">The most trusted AI scribe across all medical workflows.</h1>
                                    <p class="desc">
                                        We are a AI scribe, unleashing a revolution
                                        in industry. AI scribe.
                                    </p>
                                    <div class="btn-part mt-2">
                                        <a href="javascript:void(0);" data-toggle="modal" data-target="#fluttermodal"
                                            class="readon lets-talk">Book a Demo</a>
                                    </div>
                                </div>
                            {{-- </div> --}}
                        </div>
                        <div class="col-lg-6 col-sm-12 wow fadeInRight" data-wow-delay="0.8s" data-wow-duration="0.8s">
                            <div class="hero-thumbnail" data-bottom-top="transform: translateY(-50px)"
                                data-top-bottom="transform: translateY(50px)"><img alt="Scriberry app hero banner" loading="lazy"
                                    width="900" height="900" decoding="async" data-nimg="1" class="thumbnail"
                                    style="color:transparent" src="images/scriberry/img-1.webp">
                                <div class="circle-wrapper"><span class="circle1"></span><span class="circle2"></span><span
                                        class="circle3"></span>
                                    <div class="item1"><img alt="Decorative heart icon" loading="lazy" width="42" height="67"
                                            decoding="async" data-nimg="1" style="color:transparent"
                                            src="images/scriberry/heart.png"></div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>



        <!-- start section -->
        <section class="bg-white big-section">
            <div class="container">
                <div class="row justify-content-center mb-5 md-mb-4">
                    <div class="col-xl-5 col-lg-6 col-md-12 md-mb-50px sm-mb-40px text-center text-lg-start">
                        <h3 class="fw-700 mb-0 text-dark-gray ls-minus-1px"
                            data-anime='{ "el": "lines", "translateY": [30, 0], "opacity": [0,1], "delay": 0, "staggervalue": 250, "easing": "easeOutQuad" }'>
                            Trusted by the world's fastest growing companies.</h3>
                    </div>
                    <div class="col-lg-6 offset-xl-1 text-center text-lg-start">
                        <div class="row position-relative clients-style-08">
                            <div class="col swiper text-center feather-shadow"
                                data-slider-options='{ "slidesPerView": 2, "spaceBetween":0, "speed": 4000, "loop": true, "pagination": { "el": ".slider-four-slide-pagination-2", "clickable": false }, "allowTouchMove": false, "autoplay": { "delay":1000, "disableOnInteraction": false }, "navigation": { "nextEl": ".slider-four-slide-next-2", "prevEl": ".slider-four-slide-prev-2" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "992": { "slidesPerView": 4 }, "768": { "slidesPerView": 3 } }, "effect": "slide" }'>
                                <div class="swiper-wrapper marquee-slide">
                                    <!-- start client item -->
                                    <div class="swiper-slide">
                                        <a href="#"><img src="images/images/client1.jpg" class="clientLogo"
                                                alt="Client logo" /></a>
                                    </div>
                                    <!-- end client item -->
                                    <!-- start client item -->
                                    <div class="swiper-slide">
                                        <a href="#"><img src="images/images/client2.jpg" class="clientLogo"
                                                alt="Client logo" /></a>
                                    </div>
                                    <!-- end client item -->
                                    <!-- start client item -->
                                    <div class="swiper-slide">
                                        <a href="#"><img src="images/images/client3.jpg" class="clientLogo"
                                                alt="Client logo" /></a>
                                    </div>
                                    <!-- end client item -->
                                    <!-- start client item -->
                                    <div class="swiper-slide">
                                        <a href="#"><img src="images/images/client4.jpg" class="clientLogo"
                                                alt="Client logo" /></a>
                                    </div>
                                    <!-- end client item -->
                                    <!-- start client item -->
                                    <div class="swiper-slide">
                                        <a href="#"><img src="images/images/client5.jpg" class="clientLogo"
                                                alt="Client logo" /></a>
                                    </div>
                                    <!-- end client item -->
                                    <!-- start client item -->
                                    <div class="swiper-slide">
                                        <a href="#"><img src="images/images/client6.jpg" class="clientLogo"
                                                alt="Client logo" /></a>
                                    </div>
                                    <!-- end client item -->
                                    <!-- start client item -->
                                    <div class="swiper-slide">
                                        <a href="#"><img src="images/images/client7.jpg" class="clientLogo"
                                                alt="Client logo" /></a>
                                    </div>
                                    <!-- end client item -->
                                    <!-- start client item -->
                                    <div class="swiper-slide">
                                        <a href="#"><img src="images/images/client8.jpg" class="clientLogo"
                                                alt="Client logo" /></a>
                                    </div>
                                    <!-- end client item -->
                                    <div class="swiper-slide">
                                        <a href="#"><img src="images/images/client9.jpg" class="clientLogo"
                                                alt="Client logo" /></a>
                                    </div>
                                    <div class="swiper-slide">
                                        <a href="#"><img src="images/images/client10.jpg" class="clientLogo"
                                                alt="Client logo" /></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row m-0 align-items-center justify-content-center border border-color-extra-medium-gray border-radius-30px md-border-radius-6px ps-10px pe-10px box-shadow-quadruple-large"
                    data-anime='{ "scale": [1.1, 1], "opacity": [0,1], "duration": 800, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div class="col-md-10">
                        <div class="swiper slider-one-slide testimonials-style-09"
                            data-slider-options='{ "slidesPerView": 1, "loop": true, "autoplay": { "delay": 4000, "disableOnInteraction": false }, "navigation": { "nextEl": ".slider-one-slide-next-1", "prevEl": ".slider-one-slide-prev-1" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "effect": "slide" }'>
                            <div class="swiper-wrapper">
                                <!-- start text slider item -->
                                <div class="swiper-slide">
                                    <div class="row align-items-center pt-25px pb-25px">
                                        <div class="col-lg-10 d-lg-flex align-items-center text-center text-lg-start">
                                            <img src="images/images/client6.jpg"
                                                class="rounded-circle w-100px h-100px md-mb-35px" alt="Client testimonial photo" loading="lazy" decoding="async">
                                            <span class="d-block ps-40px md-ps-0 md-mx-auto position-relative">
                                                {{-- <img src="#"
                                                    class="position-absolute left-minus-25px top-minus-15px lg-top-minus-5px md-top-minus-50px w-40px md-left-0px md-right-0px md-mx-auto"
                                                    alt="" loading="lazy" decoding="async"> --}}


                                                Their team was
                                                incredibly easy to collaborate with and helped me create outstanding
                                                websites in a remarkably short timeframe. A big thank you to everyone for
                                                all your dedication and effort. Trust me, we searched extensively, and they
                                                truly stood out.</span>
                                        </div>

                                        <div class="col-lg-6 text-center text-lg-start md-mt-15px pl-23">
                                            <span class="fs-19 ls-minus-05px fw-600 text-dark-gray d-block lh-28">Danial
                                                Richard</span>
                                            <!-- <div>Financial manager</div> -->
                                        </div>
                                    </div>
                                </div>
                                <!-- end text slider item -->
                                <!-- start text slider item -->
                                <div class="swiper-slide">
                                    <div class="row align-items-center pt-25px pb-25px">
                                        <div class="col-lg-10 d-lg-flex align-items-center text-center text-lg-start">
                                            <img src="images/images/client2.jpg"
                                                class="rounded-circle w-100px h-100px md-mb-35px" alt="Client testimonial photo" loading="lazy" decoding="async">
                                            <span class="d-block ps-40px md-ps-0 md-mx-auto position-relative">
                                                {{-- <img src="#"
                                                    class="position-absolute left-minus-25px top-minus-15px lg-top-minus-5px md-top-minus-50px w-40px md-left-0px md-right-0px md-mx-auto"
                                                    alt="" loading="lazy" decoding="async"> --}}
                                                The app was
                                                successfully delivered and significantly enhanced the experience for the
                                                organization's members. Trionova Innovations effectively managed the project,
                                                maintaining close communication with the company to provide regular updates
                                                on progress. Their flexibility throughout the process was also
                                                commendable.</span>
                                        </div>

                                        <div class="col-lg-6 text-center text-lg-start md-mt-15px pl-23">
                                            <span
                                                class="fs-19 ls-minus-05px fw-600 text-dark-gray d-block lh-28">Priya</span>
                                            <!-- <div>Financial manager</div> -->
                                        </div>
                                    </div>
                                </div>
                                <!-- end text slider item -->
                                <!-- start text slider item -->
                                <div class="swiper-slide">
                                    <div class="row align-items-center pt-25px pb-25px">
                                        <div class="col-lg-10 d-lg-flex align-items-center text-center text-lg-start">
                                            <img src="images/images/client3.jpg"
                                                class="rounded-circle w-100px h-100px md-mb-35px" alt="Client testimonial photo" loading="lazy" decoding="async">
                                            <span class="d-block ps-40px md-ps-0 md-mx-auto position-relative">
                                                {{-- <img src="#"
                                                    class="position-absolute left-minus-25px top-minus-15px lg-top-minus-5px md-top-minus-50px w-40px md-left-0px md-right-0px md-mx-auto"
                                                    alt="" loading="lazy" decoding="async"> --}}
                                                This team is
                                                outstanding; they produced an attractive and user-friendly website that
                                                effectively established the client's brand identity. Their meticulous
                                                attention to detail ensured a successful outcome, fully meeting the client's
                                                expectations.</span>
                                        </div>

                                        <div class="col-lg-6 text-center text-lg-start md-mt-15px pl-23">
                                            <span
                                                class="fs-19 ls-minus-05px fw-600 text-dark-gray d-block lh-28">Sanjay</span>
                                            <!-- <div>Chief financial</div> -->
                                        </div>
                                    </div>
                                </div>
                                <!-- end text slider item -->
                                <!-- start text slider item -->
                                <div class="swiper-slide">
                                    <div class="row align-items-center pt-25px pb-25px">
                                        <div class="col-lg-10 d-lg-flex align-items-center text-center text-lg-start">
                                            <img src="images/images/client5.jpg"
                                                class="rounded-circle w-100px h-100px md-mb-35px" alt="Client testimonial photo" loading="lazy" decoding="async">
                                            <span class="d-block ps-40px md-ps-0 md-mx-auto position-relative">
                                                {{-- <img src="#"
                                                    class="position-absolute left-minus-25px top-minus-15px lg-top-minus-5px md-top-minus-50px w-40px md-left-0px md-right-0px md-mx-auto"
                                                    alt="" loading="lazy" decoding="async"> --}}
                                                It's no surprise
                                                that Trionova is an ideal partner for any tech startup. Their passion for
                                                their work is truly remarkable, and their supportive nature makes
                                                collaboration a privilege. Working with them has been an exceptional
                                                experience.</span>
                                        </div>

                                        <div class="col-lg-6 text-center text-lg-start md-mt-15px pl-23">
                                            <span class="fs-19 ls-minus-05px fw-600 text-dark-gray d-block lh-28">Pavan
                                                Kumar</span>
                                            <!-- <div>Chief financial</div> -->
                                        </div>
                                    </div>
                                </div>
                                <!-- end text slider item -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 md-mb-25px">
                        <div class="d-flex justify-content-center">
                            <!-- start slider navigation -->
                            <div
                                class="slider-one-slide-prev-1 swiper-button-prev slider-navigation-style-04 bg-very-light-gray">
                                <i class="fa-solid fa-arrow-left icon-small text-dark-gray"></i>
                            </div>
                            <div
                                class="slider-one-slide-next-1 swiper-button-next slider-navigation-style-04 bg-very-light-gray">
                                <i class="fa-solid fa-arrow-right icon-small text-dark-gray"></i>
                            </div>
                            <!-- end slider navigation -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end section -->



        <section class="content-inner">
            <div class="container">
                <div class="section-head style-1 text-center">
                    <h2 class="title wow fadeInUp mb-4" data-wow-delay="0.2s" data-wow-duration="0.7s">Not just an AI
                        scribe</h2>
                </div>
                <div class="row">
                    <div class="col-xl-3 col-md-6 m-b30 wow fadeInUp" data-wow-delay="0.2s" data-wow-duration="0.8s">
                        <div class="pricingtable-wrapper style-3 pricingtable-detail">
                            <div class="pricing-content-box">
                                <div class="pricingtable-price">
                                    <h2 class="pricingtable-bx">Features</h2>
                                    {{-- <p class="text">Choose your workspace plan according to your organisational plan</p> --}}
                                </div>
                            </div>
                            <div class="pricingtable-list">
                                <ul class="pricingtable-features">
                                    <li>Ambient AI Scribe</li>
                                    <li>Global EMR Integrations</li>
                                    <li>Automatic Form Filling</li>
                                    <li>Voice Agents</li>
                                    <li>Over 40 Languages</li>
                                    <li>Canadian</li>
                                    <li>1-Year Free from Infoway</li>
                                    {{-- <li>Video Call Support</li> --}}
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 m-b30 wow fadeInUp" data-wow-delay="0.4s" data-wow-duration="0.8s">
                        <div class="pricingtable-wrapper style-3 undefined">
                            <div class="pricing-content-box">
                                <div class="pricingtable-price">
                                    <h2 class="pricingtable-bx"><small>Other Canadian vendors</small></h2>
                                </div>
                                {{-- <div class="pricingtable-button"><a class="btn btn-primary btn-hover1 w-100"
                                        href="#"><span>Choose This Plan</span></a></div> --}}
                            </div>
                            <div class="pricingtable-list">
                                <ul class="pricingtable-features">
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li class="disable"><img alt="Not included" loading="lazy" width="20"
                                            height="20" decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li class="disable"><img alt="Not included" loading="lazy" width="20"
                                            height="20" decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li class="disable"><img alt="Not included" loading="lazy" width="20"
                                            height="20" decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li class="disable"><img alt="Not included" loading="lazy" width="20"
                                            height="20" decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 m-b30 wow fadeInUp" data-wow-delay="0.6s" data-wow-duration="0.8s">
                        <div class="pricingtable-wrapper style-3 active">
                            <div class="pricing-content-box">
                                <div class="pricingtable-price">
                                    <h2 class="pricingtable-bx"><small>Canadian</small></h2>
                                </div>
                                {{-- <div class="pricingtable-button"><a class="btn btn-primary btn-hover1 w-100"
                                        href="#"><span>Choose This Plan</span></a></div> --}}
                            </div>
                            <div class="pricingtable-list">
                                <ul class="pricingtable-features">
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li class="disable"><img alt="Not included" loading="lazy" width="20"
                                            height="20" decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li class="disable"><img alt="Not included" loading="lazy" width="20"
                                            height="20" decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 m-b30 wow fadeInUp" data-wow-delay="0.8s" data-wow-duration="0.8s">
                        <div class="pricingtable-wrapper style-3 undefined">
                            <div class="pricing-content-box">
                                <div class="pricingtable-price">
                                    <h2 class="pricingtable-bx"><small>Canadian</small></h2>
                                </div>
                                {{-- <div class="pricingtable-button"><a class="btn btn-primary btn-hover1 w-100"
                                        href="#"><span>Choose This Plan</span></a></div> --}}
                            </div>
                            <div class="pricingtable-list">
                                <ul class="pricingtable-features">
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-6 m-b30 wow fadeInUp" data-wow-delay="0.8s" data-wow-duration="0.8s">
                        <div class="pricingtable-wrapper style-3 undefined">
                            <div class="pricing-content-box">
                                <div class="pricingtable-price">
                                    <h2 class="pricingtable-bx"><small>Canadian</small></h2>
                                </div>
                                {{-- <div class="pricingtable-button"><a class="btn btn-primary btn-hover1 w-100"
                                        href="#"><span>Choose This Plan</span></a></div> --}}
                            </div>
                            <div class="pricingtable-list">
                                <ul class="pricingtable-features">
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>
                                    <li><img alt="Included" loading="lazy" width="20" height="20"
                                            decoding="async" data-nimg="1"
                                            src="{{ asset('images/scriberry/tick.svg') }}" style="color: transparent;">
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- END SECTION --}}


        <!-- Faq Section Start -->
        <div id="rs-faq" class="rs-faq gray-color pt-50px pb-50px sm-pt-20 sm-pb-20">
            <div class="container">
                <div class="row">
                    <div class="col-3"></div>
                    <div class="col-6">
                        <div class="sec-title2 text-center mb-45">
                            <span class="sub-text style-bg">Faqs</span>
                            <h2 class="title title6">
                                Do You Have Any Questions?
                            </h2>
                        </div>
                    </div>
                    <div class="col-3"></div>
                    <div class="col-2"></div>
                    <div class="col-lg-8 pr-40 md-pr-15">
                        <div class="faq-content">
                            <div id="accordion" class="accordion">
                                <div class="card">
                                    <div class="card-header">
                                        <a class="card-link collapsed" data-toggle="collapse" href="#collapse1">1.
                                            What
                                            is Flutter, and what strategic advantages does it offer?</a>
                                    </div>
                                    <div id="collapse1" class="collapse" data-parent="#accordion">
                                        <div class="card-body">
                                            <b> Flutter,</b> Google’s open-source UI framework,<b> compiles to native code
                                            </b>and enables building<b> fast, consistent iOS/Android apps</b> using <b>one
                                                unified codebase.</b> Key advantages include accelerated development cycles
                                            (30–40%
                                            faster than native), cost efficiency, and unified brand experiences across
                                            platforms.
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header">
                                        <a class="card-link collapsed" data-toggle="collapse" href="#collapse2"
                                            aria-expanded="false">2. What is the typical development timeline for a
                                            Flutter
                                            application?</a>
                                    </div>
                                    <div id="collapse2" class="collapse" data-parent="#accordion" style="">
                                        <div class="card-body">
                                            Project timelines scale with complexity, though Flutter’s cross-platform nature
                                            typically reduces development by 30–40%. A minimum viable product (MVP) can be
                                            delivered within <b>> 8–16 weeks </b>under standard requirements.
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header">

                                        <a class="card-link collapsed" data-toggle="collapse" href="#collapse3"
                                            aria-expanded="false">3. Is Flutter viable for enterprise-scale solutions and
                                            startups?</a>
                                    </div>
                                    <div id="collapse3" class="collapse" data-parent="#accordion" style="">
                                        <div class="card-body">
                                            Yes. Flutter is engineered for both rapid MVP development (ideal for startups)
                                            and scalable, high-performance enterprise applications requiring consistent
                                            cross-platform deployment.
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header">

                                        <a class="card-link collapsed" data-toggle="collapse" href="#collapse4"
                                            aria-expanded="false">4. How does Flutter’s performance compare to native
                                            applications?</a>
                                    </div>
                                    <div id="collapse4" class="collapse" data-parent="#accordion" style="">
                                        <div class="card-body">
                                            Flutter achieves near-native performance by compiling directly to ARM machine
                                            code. This ensures smooth animations (60+ fps), rapid load times, and responsive
                                            interfaces indistinguishable from platform-specific builds.
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">

                                        <a class="card-link collapsed" data-toggle="collapse" href="#collapse5"
                                            aria-expanded="false">5. What efficiencies does Flutter offer for app
                                            maintenance and iterative updates?</a>
                                    </div>
                                    <div id="collapse5" class="collapse" data-parent="#accordion" style="">
                                        <div class="card-body">
                                            Maintenance is streamlined through a unified codebase. Updates, patches, or
                                            feature enhancements deploy<b> simultaneously</b> to iOS and Android, reducing
                                            operational costs and ensuring platform parity.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- Faq Section End -->


        <section class="feature-section pt-50px pb-50px">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 order-lg-2 mb-7 mb-lg-0">
                        <div class="mb-4 aos-init aos-animate" data-aos="fade-up">
                            <h2>Never chart again</h2>
                            <p>Conveniently drive stand-alone total linkage for process-centric content enthusiastically
                                administrate. Dramatically grow high standards in customer service for applications.</p>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-12 col-xl-6">
                                <ul class="rs-features-list">
                                    <li><i class="fa fa-check"></i><span>Build at the speed of innovation </span></li>
                                    <li><i class="fa fa-check"></i><span>Quick Results in 20 minutes</span></li>
                                    <li><i class="fa fa-check"></i><span>No Coding, No Setup</span></li>
                                    <li><i class="fa fa-check"></i><span>Drive Business Impact</span></li>
                                </ul>
                            </div>
                            <div class="col-md-6 col-sm-12 col-xl-6">
                                <ul class="rs-features-list">
                                    <li><i class="fa fa-check"></i><span>Build at the speed of innovation </span></li>
                                    <li><i class="fa fa-check"></i><span>Quick Results in 20 minutes</span></li>
                                    <li><i class="fa fa-check"></i><span>No Coding, No Setup</span></li>
                                    <li><i class="fa fa-check"></i><span>Drive Business Impact</span></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="pr-lg-4 position-relative aos-init aos-animate" data-aos="fade-up">


                            <div class="bg-light-subtle text-center rounded-custom overflow-hidden  mx-lg-auto">
                                <div class="">
                                    <h3 class="fw-medium h4">Best options to choose a Quiety, to make your own app and grow
                                        your business</h3>
                                </div>
                                <div class="position-relative w-75 mx-auto">
                                    <img class="position-relative z-2 w-100 h-auto"
                                        src="{{ asset('images/scriberry/scriberry.webp') }}" alt="Image Description" loading="lazy" decoding="async">
                                    {{-- <img class="position-absolute half-screen" src="images/scriberry/app-screen-1.jpg"
                                    alt="Image Description" loading="lazy" decoding="async"> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row pt-50px pb-50px">
                    <div class="col-md-8 ">
                        <div class="position-relative">
                            <img class="w-100 h-400 border border-primary border-5 border-radius-6px"
                                src="{{ asset('images/scriberry/sb-never-chart-again-01-782x450.webp') }}"
                                alt="Custom AI assistant for your practice" data-no-retina="" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="position-relative">
                            <video class="w-100 h-400 border border-secondary border-5 border-radius-6px" autoplay=""
                                loop="" muted="" playsinline="" preload="metadata">
                                <source src="{{ asset('images/scriberry/sb-website-animation-1.mp4') }}"
                                    type="video/mp4">
                                <source src="{{ asset('images/scriberry/sb-website-animation-1.webm') }}"
                                    type="video/webm">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                </div>
            </div>

        </section>


        <section class="feature-section pt-50px pb-50px">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 order-lg-2 mb-7 mb-lg-0">
                        <div class="mb-4 aos-init aos-animate" data-aos="fade-up">
                            <h2>Never chart again</h2>
                            <p>Conveniently drive stand-alone total linkage for process-centric content enthusiastically
                                administrate. Dramatically grow high standards in customer service for applications.</p>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-12 col-xl-6">
                                <ul class="rs-features-list">
                                    <li><i class="fa fa-check"></i><span>Build at the speed of innovation </span></li>
                                    <li><i class="fa fa-check"></i><span>Quick Results in 20 minutes</span></li>
                                    <li><i class="fa fa-check"></i><span>No Coding, No Setup</span></li>
                                    <li><i class="fa fa-check"></i><span>Drive Business Impact</span></li>
                                </ul>
                            </div>
                            <div class="col-md-6 col-sm-12 col-xl-6">
                                <ul class="rs-features-list">
                                    <li><i class="fa fa-check"></i><span>Build at the speed of innovation </span></li>
                                    <li><i class="fa fa-check"></i><span>Quick Results in 20 minutes</span></li>
                                    <li><i class="fa fa-check"></i><span>No Coding, No Setup</span></li>
                                    <li><i class="fa fa-check"></i><span>Drive Business Impact</span></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="pr-lg-4 position-relative aos-init aos-animate" data-aos="fade-up">


                            <div class="bg-light-subtle text-center rounded-custom overflow-hidden  mx-lg-auto">
                                <div class="">
                                    <h3 class="fw-medium h4">Best options to choose a Quiety, to make your own app and grow
                                        your business</h3>
                                </div>
                                <div class="position-relative w-75 mx-auto">
                                    <img class="position-relative z-2 w-100 h-auto"
                                        src="{{ asset('images/scriberry/scriberry.webp') }}" alt="Image Description" loading="lazy" decoding="async">
                                    {{-- <img class="position-absolute half-screen" src="images/scriberry/app-screen-1.jpg"
                                    alt="Image Description" loading="lazy" decoding="async"> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row pt-50px pb-50px">
                    <div class="col-md-4 ">
                        <div class="position-relative">
                            <img class="w-100 border border-secondary border-5 border-radius-6px"
                                src="{{ asset('images/scriberry/sb-customization-02-450x537.webp') }}"
                                alt="AI-powered assistant customizing templates" data-no-retina="" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="position-relative">
                            <video class="w-100  border border-secondary border-5 border-radius-6px" autoplay=""
                                loop="" muted="" playsinline="" preload="metadata">
                                <source src="{{ asset('images/scriberry/sb-custom-templates.mp4') }}" type="video/mp4">
                                <source src="{{ asset('images/scriberry/sb-custom-templates.webm') }}" type="video/webm">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                </div>

            </div>

        </section>


        <section class="feature-section pt-50px pb-50px">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 order-lg-2 mb-7 mb-lg-0">
                        <div class="mb-4 aos-init aos-animate" data-aos="fade-up">
                            <h2>Never chart again</h2>
                            <p>Conveniently drive stand-alone total linkage for process-centric content enthusiastically
                                administrate. Dramatically grow high standards in customer service for applications.</p>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-12 col-xl-6">
                                <ul class="rs-features-list">
                                    <li><i class="fa fa-check"></i><span>Build at the speed of innovation </span></li>
                                    <li><i class="fa fa-check"></i><span>Quick Results in 20 minutes</span></li>
                                    <li><i class="fa fa-check"></i><span>No Coding, No Setup</span></li>
                                    <li><i class="fa fa-check"></i><span>Drive Business Impact</span></li>
                                </ul>
                            </div>
                            <div class="col-md-6 col-sm-12 col-xl-6">
                                <ul class="rs-features-list">
                                    <li><i class="fa fa-check"></i><span>Build at the speed of innovation </span></li>
                                    <li><i class="fa fa-check"></i><span>Quick Results in 20 minutes</span></li>
                                    <li><i class="fa fa-check"></i><span>No Coding, No Setup</span></li>
                                    <li><i class="fa fa-check"></i><span>Drive Business Impact</span></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="pr-lg-4 position-relative aos-init aos-animate" data-aos="fade-up">


                            <div class="bg-light-subtle text-center rounded-custom overflow-hidden  mx-lg-auto">
                                <div class="mb-5">
                                    <h3 class="fw-medium h4">Best options to choose a Quiety, to make your own app and grow
                                        your business</h3>
                                </div>
                                <div class="position-relative w-75 mx-auto">
                                    <img class="position-relative z-2 w-100 h-auto"
                                        src="{{ asset('images/scriberry/scriberry.webp') }}" alt="Image Description" loading="lazy" decoding="async">
                                    {{-- <img class="position-absolute half-screen" src="images/scriberry/app-screen-1.jpg"
                                    alt="Image Description" loading="lazy" decoding="async"> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row pt-50px pb-50px">
                    <div class="col-md-8 sm-mb-30px">
                        <div class="position-relative">
                            <img class="w-100 h-400 border border-primary border-5 border-radius-6px"
                                src="{{ asset('images/scriberry/sb-never-chart-again-01-782x450.webp') }}"
                                alt="Custom AI assistant for your practice" data-no-retina="" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="position-relative">
                            <video class="w-100 h-400 border border-secondary border-5 border-radius-6px" autoplay=""
                                loop="" muted="" playsinline="" preload="metadata">
                                <source src="{{ asset('images/scriberry/sb-website-animation-1.mp4') }}"
                                    type="video/mp4">
                                <source src="{{ asset('images/scriberry/sb-website-animation-1.webm') }}"
                                    type="video/webm">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                </div>
            </div>

        </section>


        <section class="pt-0 border-top border-color-extra-medium-gray mt-6 md-mt-0 sm-border-top-0 d-none d-lg-block">
            <div class="container">
                <div class="row row-cols-1 row-cols-md-3 row-cols-sm-2 g-0 appear anime-child anime-complete"
                    data-anime="{ &quot;el&quot;: &quot;childs&quot;, &quot;translateX&quot;: [30, 0], &quot;opacity&quot;: [0,1], &quot;duration&quot;: 600, &quot;delay&quot;:0, &quot;staggervalue&quot;: 300, &quot;easing&quot;: &quot;easeOutQuad&quot; }">
                    <!-- start process step item -->
                    <div class="col process-step-style-06 last-paragraph-no-margin hover-box sm-mb-50px" style="">
                        <div class="process-step-icon-box position-relative top-minus-14px">
                            <span class="progress-step-separator bg-light-gray w-100 separator-line-1px opacity-1"></span>
                            <div
                                class="step-box d-flex align-items-center justify-content-center bg-white border-radius-100 w-25px h-25px position-relative border border-color-extra-medium-gray box-shadow-large">
                                <span class="w-7px h-7px bg-dark-gray border-radius-100"></span>
                            </div>
                        </div>
                        <span
                            class="d-block alt-font text-dark-gray fw-600 mb-10px mt-15px fs-22 lh-28 ls-minus-05px w-60 lg-w-75 md-w-100">Provider
                            network of over 30,000+</span>
                        <p class="w-60 lg-w-75 md-w-100 sm-w-100">With a constantly growing provider network, our AI scribe
                            has
                            a solution for every provider.</p>
                    </div>
                    <!-- end process step item -->
                    <!-- start process step item -->
                    <div class="col process-step-style-06 last-paragraph-no-margin hover-box sm-mb-50px" style="">
                        <div class="process-step-icon-box position-relative top-minus-14px">
                            <span class="progress-step-separator bg-light-gray w-100 separator-line-1px opacity-1"></span>
                            <div
                                class="step-box d-flex align-items-center justify-content-center bg-white border-radius-100 w-25px h-25px position-relative border border-color-extra-medium-gray box-shadow-large">
                                <span class="w-7px h-7px bg-dark-gray border-radius-100"></span>
                            </div>
                        </div>
                        <span
                            class="d-block alt-font text-dark-gray fw-600 mb-10px mt-15px fs-22 lh-28 ls-minus-05px w-60 lg-w-75 md-w-100">Over
                            40+ languages supported</span>
                        <p class="w-60 lg-w-75 md-w-100 sm-w-100">Have conversations or dictate in French, Mandarin,
                            Cantonese,
                            Punjabi, Hindi, German, Arabic and many more.</p>
                    </div>
                    <!-- end process step item -->
                    <!-- start process step item -->
                    <div class="col process-step-style-06 last-paragraph-no-margin hover-box" style="">
                        <div class="process-step-icon-box position-relative top-minus-14px">
                            <span class="progress-step-separator bg-light-gray w-100 separator-line-1px opacity-1"></span>
                            <div
                                class="step-box d-flex align-items-center justify-content-center bg-white border-radius-100 w-25px h-25px position-relative border border-color-extra-medium-gray box-shadow-large">
                                <span class="w-7px h-7px bg-dark-gray border-radius-100"></span>
                            </div>
                        </div>
                        <span
                            class="d-block alt-font text-dark-gray fw-600 mb-10px mt-15px fs-22 lh-28 ls-minus-05px w-60 lg-w-75 md-w-100">Saving
                            providers 2+ hours a day</span>
                        <p class="w-60 lg-w-75 md-w-100 sm-w-100">On average, Scribeberry is giving back 2 hours every day
                            to
                            our providers.</p>
                    </div>
                    <!-- end process step item -->
                </div>
            </div>
        </section>

        <!-- Process Section Start -->
        <div class="rs-process style4 bg15 pt-50px pb-50px md-pt-80 md-pb-70">
            <div class="container pt-relative">
                <div class="sec-left">
                    <h2 class="title wow fadeInDown">Working Process</h2>
                </div>
                <div class="row align-items-center">
                    <div class="col-lg-4 pr-30 md-pl-15 md-pb-100">
                        <div class="rs-step">
                            {{-- <div class=" media-icon video-item">
                                   <a class="popup-videos" href="https://www.youtube.com/watch?v=meCtmW7NrK8">
                                       <i class="fa fa-play"></i>
                                   </a>
                               </div> --}}
                        </div>
                    </div>
                    <div class="col-lg-8 pl-35 md-pl-15">
                        <div class="row">
                            <div class="col-md-6 mb-60">
                                <div class="rs-addon-number">
                                    <div class="number-text">
                                        <div class="number-area">
                                            1.
                                        </div>
                                        <div class="number-title">
                                            <h3 class="title">Troubleshooting</h3>
                                        </div>
                                        <p class="number-txt">Quisque placerat vitae lacus ut scelerisque. Fusce luctus
                                            odio ac
                                            nibh luctus, in porttitor theo lacus egestas.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-60">
                                <div class="rs-addon-number">
                                    <div class="number-text">
                                        <div class="number-area">
                                            2.
                                        </div>
                                        <div class="number-title">
                                            <h3 class="title">Drop Off Your Item</h3>
                                        </div>
                                        <p class="number-txt">Quisque placerat vitae lacus ut scelerisque. Fusce luctus
                                            odio ac
                                            nibh luctus, in porttitor theo lacus egestas.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 sm-mb-60">
                                <div class="rs-addon-number">
                                    <div class="number-text">
                                        <div class="number-area">
                                            3.
                                        </div>
                                        <div class="number-title">
                                            <h3 class="title">Pick Up Your Item</h3>
                                        </div>
                                        <p class="number-txt">Quisque placerat vitae lacus ut scelerisque. Fusce luctus
                                            odio ac
                                            nibh luctus, in porttitor theo lacus egestas.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="rs-addon-number">
                                    <div class="number-text">
                                        <div class="number-area">
                                            4.
                                        </div>
                                        <div class="number-title">
                                            <h3 class="title">Resolve Continued Issues</h3>
                                        </div>
                                        <p class="number-txt">Quisque placerat vitae lacus ut scelerisque. Fusce luctus
                                            odio ac
                                            nibh luctus, in porttitor theo lacus egestas.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Process Section End -->

        <!-- About Section Start -->
        <div class="rs-about home14-about-style  pt-50px pb-50px md-pt-0 md-pb-0">
            <div class="about-bottom-section bg25  md-pt-70 md-pb-70">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 md-mb-50">
                            <div class="about-img">
                                <img src="{{ asset('images/scriberry/about-16.jpg') }}" alt="About" loading="lazy" decoding="async">
                            </div>
                            <div class="row">
                                <div class="col-lg-6"></div>
                                <div class="col-lg-6">
                                    <div class="addon-services">
                                        <div class="icon-images">
                                            <img src="{{ asset('images/scriberry/icon.png') }}" alt="Images" loading="lazy" decoding="async">
                                        </div>
                                        <div class="services-text">
                                            <h2 class="title"> Leading Tech Agency Since 2001</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 pl-20 md-pl-15">
                            <div class="sec-title6 mb-3">
                                <h2 class="title pb-">
                                    <span> AI and healthcare </span> simply works.
                                </h2>
                                {{-- <div class="title-img">
                                        <img src="assets/images/shape.png" alt="Images" loading="lazy" decoding="async">
                                    </div> --}}
                                <div class="desc-part pt-1">
                                    A recent study conducted by OntarioMD found up to 90% of providers using AI scribes like
                                    Scribeberry spend less time on paperwork. </div>
                            </div>
                            <!-- Skillbar Section Start -->
                            <div class="rs-skillbar style1 modify3 skillbar-home14">
                                <div class="cl-skill-bar">
                                    <!-- Start Skill Bar -->
                                    <span class="skillbar-title">Reduce information overload</span>
                                    <div class="skillbar" data-percent="92">
                                        <p class="skillbar-bar"></p>
                                        <span class="skill-bar-percent"></span>
                                    </div>
                                    <!-- Start Skill Bar -->
                                    <span class="skillbar-title">Focus more on patients</span>
                                    <div class="skillbar purple-style" data-percent="80">
                                        <p class="skillbar-bar"></p>
                                        <span class="skill-bar-percent"></span>
                                    </div>
                                    <!-- Start Skill Bar -->
                                    <span class="skillbar-title">Spend less time on paperwork</span>
                                    <div class="skillbar blue-style" data-percent="95">
                                        <p class="skillbar-bar"></p>
                                        <span class="skill-bar-percent"></span>
                                    </div>
                                </div>
                            </div>
                            <!-- Skillbar Section End -->
                        </div>
                    </div>
                </div>
                <h3 class="alt-font pt-50px text-dark-gray text-center d-block fw-600 ls-minus-1px shadow-none mt-2 mb-2 shadow-in"
                    data-shadow-animation="true" data-animation-delay="600">Join the <span
                        class="text-highlight fw-800 ls-minus-3px">30,000+ providers<span
                            class="bg-gradient-emerald-blue-emerald-green h-8px bottom-10px opacity-6 separator-animation"></span></span>
                    who love using Scribeberry.</h3>

            </div>
        </div>
        <!-- About Section End -->

        <!-- Pricing section start -->
        <div class="rs-pricing style2 gray-color pt-50px pb-50px md-pt-80 md-pb-80">
            <div class="container">
                <div class="sec-title2 text-center mb-2">
                    {{-- <span class="sub-text style-bg">Pricing</span> --}}
                    <h2 class="title title2 text-center">
                        Our Pricing Plan
                    </h2>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="pricing-table new-style2">
                            <div class="pricing-badge">
                                Silver
                            </div>
                            <div class="pricing-icon">
                                <img src="{{ asset('images/scriberry/pricing.png') }}" alt="Scriberry Silver pricing plan icon" loading="lazy" decoding="async">
                            </div>
                            <div class="pricing-table-price">
                                <div class="pricing-table-bags">
                                    <span class="pricing-currency">$</span>
                                    <span class="table-price-text">29.99</span>
                                    <span class="table-period">Monthly Package</span>
                                </div>
                            </div>
                            <div class="pricing-table-body">
                                <ul>
                                    <li><i class="fa fa-check"></i><span>Powerful Admin Panel</span></li>
                                    <li><i class="fa fa-check"></i><span>1 Native Android App</span></li>
                                    <li><i class="fa fa-close"></i><span>Multi-Language Support</span></li>
                                    <li><i class="fa fa-check"></i><span>Support via E-mail and Phone</span></li>
                                </ul>
                            </div>
                            <div class="btn-part">
                                <a class="readon buy-now pricing" href="javascript:void();">Buy Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 md-mb-30 md-mt-30">
                        <div class="pricing-table primary-bg">
                            <div class="pricing-badge white-color-bg">
                                Gold
                            </div>
                            <div class="pricing-icon">
                                <img src="{{ asset('images/scriberry/pricing.png') }}" alt="Scriberry Gold pricing plan icon" loading="lazy" decoding="async">
                            </div>
                            <div class="pricing-table-price">
                                <div class="pricing-table-bags">
                                    <span class="pricing-currency">$</span>
                                    <span class="table-price-text">39.99</span>
                                    <span class="table-period">Monthly Package</span>
                                </div>
                            </div>
                            <div class="pricing-table-body">
                                <ul>
                                    <li><i class="fa fa-check"></i><span>Powerful Admin Panel</span></li>
                                    <li><i class="fa fa-check"></i><span>2 Native Android App</span></li>
                                    <li><i class="fa fa-check"></i><span>Multi-Language Support</span></li>
                                    <li><i class="fa fa-check"></i><span>Support via E-mail and Phone</span></li>
                                </ul>
                            </div>
                            <div class="btn-part">
                                <a class="readon buy-now pricing" href="javascript:void();">Buy Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="pricing-table new-style2">
                            <div class="pricing-badge">
                                Platinum
                            </div>
                            <div class="pricing-icon">
                                <img src="{{ asset('images/scriberry/pricing.png') }}" alt="Scriberry Platinum pricing plan icon" loading="lazy" decoding="async">
                            </div>
                            <div class="pricing-table-price">
                                <div class="pricing-table-bags">
                                    <span class="pricing-currency">$</span>
                                    <span class="table-price-text">79.99</span>
                                    <span class="table-period">Monthly Package</span>
                                </div>
                            </div>
                            <div class="pricing-table-body">
                                <ul>
                                    <li><i class="fa fa-check"></i><span>Powerful Admin Panel</span></li>
                                    <li><i class="fa fa-check"></i><span>3 Native Android App</span></li>
                                    <li><i class="fa fa-check"></i><span>Multi-Language Support</span></li>
                                    <li><i class="fa fa-check"></i><span>Support via E-mail and Phone</span></li>
                                </ul>
                            </div>
                            <div class="btn-part">
                                <a class="readon buy-now pricing" href="javascript:void();">Buy Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-xl-4 row-cols-lg-3 row-cols-md-2 row-cols-sm-2 justify-content-center align-items-center pt-50px appear anime-child anime-complete"
                    data-anime="{ &quot;el&quot;: &quot;childs&quot;, &quot;translateX&quot;: [30, 0], &quot;opacity&quot;: [0,1], &quot;duration&quot;: 600, &quot;delay&quot;: 0, &quot;staggervalue&quot;: 300, &quot;easing&quot;: &quot;easeOutQuad&quot; }">
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-08 text-center text-sm-start md-mb-25px" style="">
                        <div class="d-flex justify-content-center">
                            <div class="feature-box feature-box-left-icon-middle d-inline-flex align-middle">
                                <div class="feature-box-icon me-10px">
                                    <i class="bi bi-calendar-check icon-extra-medium text-dark-gray"></i>
                                </div>
                                <div class="feature-box-content">
                                    <span class="fw-500 text-dark-gray">Get a free trial</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-08 text-center text-sm-start md-mb-25px" style="">
                        <div class="d-flex justify-content-center">
                            <div class="feature-box feature-box-left-icon-middle d-inline-flex align-middle">
                                <div class="feature-box-icon me-10px">
                                    <i class="bi bi-wallet2 icon-extra-medium text-dark-gray"></i>
                                </div>
                                <div class="feature-box-content">
                                    <span class="fw-500 text-dark-gray">No hidden fees</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-08 text-center text-sm-start" style="">
                        <div class="d-flex justify-content-center">
                            <div class="feature-box feature-box-left-icon-middle d-inline-flex align-middle">
                                <div class="feature-box-icon me-10px">
                                    <i class="bi bi-clock icon-extra-medium text-dark-gray"></i>
                                </div>
                                <div class="feature-box-content">
                                    <span class="fw-500 text-dark-gray">Cancel anytime</span>
                                </div>
                            </div>
                        </div>
                        <!-- end features box item -->
                    </div>
                    <!-- end features box item -->
                </div>
            </div>
        </div>
        <!-- Pricing section end -->


    </body>
@endsection

<!DOCTYPE html>
<html lang="en">
@php($isCaseStudy = request()->is('case-stud*'))

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @yield('meta')

    <meta name="robots" content="@yield('robots', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('images/trionova/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('images/apple-touch-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('images/apple-touch-icon-114x114.png') }}">

    <!-- google fonts preconnect -->
    <!--<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>-->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if($isCaseStudy)
        {{-- Warm up the third-party origins the case study pages load render-critical files from. --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://cdn.jsdelivr.net">
        <link rel="preconnect" href="https://cdnjs.cloudflare.com">
        <link rel="preconnect" href="https://unpkg.com">
    @endif
    @if($isCaseStudy)
    {{-- Case study pages: inline the CSS they use, load the full stylesheets without blocking the first render. --}}
    @include('partials.case-study-styles')
    @else
    <!-- style sheets and font icons -->
    <!-- Font -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/icon.min.css') }}" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('css/style.min.css') }}?v=1.0.1" />
    <link rel="stylesheet" href="{{ asset('css/responsive.min.css') }}?v=1.0.1" />
    <link rel="stylesheet" href="{{ asset('css/vendors.min.css') }}?v=1.0.1" />
    <!--<link rel="stylesheet" href="{{ asset('css/new.css') }}?v=1.0.1">-->

    {{-- <link rel="stylesheet" type="text/css" href="{{ asset('/css/rs-spacing.css') }}"> --}}

    @unless($isCaseStudy)
        <link rel="stylesheet" type="text/css" href="{{ asset('/css/flutter.css') }}">
    @endunless
    <link rel="stylesheet" type="text/css" href="{{ asset('/css/new.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
    <!-- style sheets and font icons -->

    <!-- Font -->

    <!--<link-->
    <!--    href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,800&amp;display=swap"-->
    <!--    rel="stylesheet">-->
    <!--<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"-->
    <!--    rel="stylesheet">-->
    <!--<link href="https://fonts.googleapis.com/css2?family=Lily+Script+One&amp;display=swap" rel="stylesheet">-->

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lily+Script+One&display=swap"
        rel="stylesheet">

    <!-- Font -->


    {{-- <link rel="stylesheet" type="text/css" href="{{ asset('/css/off-canvas.css') }}"> --}}
    {{-- animate.css and Owl Carousel are not used on the case study pages. --}}
    @unless($isCaseStudy)
        <link rel="stylesheet" type="text/css" href="{{ asset('/css/animate.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('/css/owl.carousel.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    @endunless
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    {{-- <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}"> --}}

    @if($isCaseStudy)
        {{-- Versioned by file modification time so browsers can cache it between visits. --}}
        <link rel="stylesheet" href="{{ asset('css/casestudy.css') }}?v={{ filemtime(public_path('css/casestudy.css')) }}">
    @endif
    @unless(request()->is('thank-you', 'thank-you/*'))
        @if($isCaseStudy)
            {{-- Popup-only font: load without blocking the first render. --}}
            <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" media="print" onload="this.media='all'">
            <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap"></noscript>
        @else
            <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap">
        @endif
        <link rel="stylesheet" href="{{ asset('css/event-popup.css') }}?v=2.5.2">
    @endunless
    @endif
    @stack('head')
</head>

<body>

    {{-- start pre-loader --}}
    {{-- @include('common.preloader') --}}
    {{-- End pre-loader --}}

    @include('components.chatbot')

    {{-- Include the header --}}
    @include('partials.header')

    {{-- Page Content (semantic <main> on the case study pages) --}}
    @if($isCaseStudy)
        <main class="main-content">
            @yield('content')
        </main>
    @else
    <div class="main-content">
        @yield('content')
    </div>
    @endif

    {{-- Include the footer --}}
    @include('partials.footer')

    {{-- jQuery is only needed here by Owl Carousel, which the case study pages do not use. --}}
    @unless($isCaseStudy)
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    @endunless


    @yield('scripts')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>


    <script>
        let recaptchaLoaded = false;

        function loadRecaptcha() {
            if (recaptchaLoaded) return;

            const script = document.createElement('script');
            script.src = 'https://www.google.com/recaptcha/api.js?onload=onRecaptchaLoad&render=explicit';
            script.async = true;
            script.defer = true;

            document.body.appendChild(script);

            recaptchaLoaded = true;
        }

        // Called by Google once api.js is ready; render every contact form widget
        function onRecaptchaLoad() {
            document.querySelectorAll(".Contact-Form .g-recaptcha").forEach(function(el) {
                if (el.dataset.widgetId !== undefined) return;
                el.dataset.widgetId = grecaptcha.render(el, {
                    sitekey: el.getAttribute("data-sitekey")
                });
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            const forms = document.querySelectorAll(".Contact-Form");
            if (!forms.length) return;

            // Load when a form scrolls near the viewport
            if ("IntersectionObserver" in window) {
                const observer = new IntersectionObserver(function(entries) {
                    if (entries.some(entry => entry.isIntersecting)) {
                        loadRecaptcha();
                        observer.disconnect();
                    }
                }, { rootMargin: "300px" });
                forms.forEach(form => observer.observe(form));
            } else {
                loadRecaptcha();
            }

            // Fallback: load on first interaction with a form field
            document.querySelectorAll(".Contact-Form input, .Contact-Form textarea, .Contact-Form select").forEach(input => {
                input.addEventListener("focus", loadRecaptcha, { once: true, passive: true });
            });
        });
    </script>

    @unless($isCaseStudy)
    <script defer>
        document.addEventListener("DOMContentLoaded", function() {

            if ($('.testimonials-carousel').length) {

                $('.testimonials-carousel').owlCarousel({
                    loop: true,
                    margin: 25,
                    nav: false,
                    dots: true,
                    autoplay: true,
                    autoplayTimeout: 5000,
                    smartSpeed: 800,
                    responsive: {
                        0: {
                            items: 1
                        },
                        768: {
                            items: 2
                        },
                        1200: {
                            items: 3
                        }
                    }
                });

            }

        });
    </script>
    @endunless

    <script>
        function getParam(param) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param);
        }

        ['gclid', 'utm_source', 'utm_medium', 'utm_campaign'].forEach(function(id) {
            const field = document.getElementById(id);

            if (field) {
                field.value = getParam(id) || '';
            }
        });

        // document.getElementById('gclid').value = getParam('gclid') || '';
        // document.getElementById('utm_source').value = getParam('utm_source') || '';
        // document.getElementById('utm_medium').value = getParam('utm_medium') || '';
        // document.getElementById('utm_campaign').value = getParam('utm_campaign') || '';
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            document.querySelectorAll(".Contact-Form").forEach(function(form) {

                const phoneInput = form.querySelector(".phone-field");
                if (!phoneInput) return;

                // CAPTCHA (rendered lazily by onRecaptchaLoad)
                const captchaElement = form.querySelector(".g-recaptcha");

                form.addEventListener("submit", function(e) {

                    let valid = true;
                    form.querySelectorAll(".error").forEach(el => el.innerText = "");

                    const name = form.querySelector(".name-field").value.trim();
                    const business = form.querySelector(".business-field").value.trim();
                    const email = form.querySelector(".email-field").value.trim();
                    const phoneValue = phoneInput.value.trim();
                    const fullPhoneInput = form.querySelector(".full-phone");

                    if (name === "") {
                        form.querySelector(".name-error").innerText =
                            "Please complete this required field.";
                        valid = false;
                    } else if (name.length < 3) {
                        form.querySelector(".name-error").innerText =
                            "Name must be at least 3 characters.";
                        valid = false;
                    }

                    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i;

                    if (email.trim() === "") {
                        form.querySelector(".email-error").innerText =
                            "Please complete this required field.";
                        valid = false;
                    } else if (!emailPattern.test(email)) {
                        form.querySelector(".email-error").innerText =
                            "Enter a valid email address.";
                        valid = false;
                    } else {
                        form.querySelector(".email-error").innerText = "";
                    }

                    if (phoneValue === "") {
                        form.querySelector(".phone-error").innerText =
                            "Please complete this required field.";
                        valid = false;
                    }
                    const phonePattern = /^[6-9]\d{9}$/;

                    if (phoneValue === "") {
                        form.querySelector(".phone-error").innerText =
                            "Please complete this required field.";
                        valid = false;
                    } else if (!phonePattern.test(phoneValue)) {
                        form.querySelector(".phone-error").innerText =
                            "Enter a valid 10-digit phone number.";
                        valid = false;
                    }

                    if (business.length === 0) {
                        form.querySelector(".business-error").innerText =
                            "Please complete this required field.";
                        valid = false;
                    }

                    if (captchaElement) {
                        const widgetId = captchaElement.dataset.widgetId;
                        const captchaResponse = (widgetId !== undefined && typeof grecaptcha !== "undefined")
                            ? grecaptcha.getResponse(Number(widgetId))
                            : "";

                        if (!captchaResponse) {
                            form.querySelector(".captcha-error").innerText =
                                "Please verify that you are not a robot.";
                            valid = false;
                        }
                    }

                    if (!valid) {
                        e.preventDefault();
                        return;
                    }

                    const button = form.querySelector("#submitBtn");
                    if (button) {
                        const btnText = button.querySelector(".btn-text");
                        const btnLoader = button.querySelector(".btn-loader");

                        button.disabled = true;
                        if (btnText) btnText.style.display = "none";
                        if (btnLoader) btnLoader.style.display = "inline-block";
                    }

                });

            });

        });
    </script>

    {{-- Seasonal greeting popup (Indian Standards & Festivals) --}}
    @unless(request()->is('thank-you', 'thank-you/*'))
        @include('partials.event-popup')
        @if($isCaseStudy)
        {{-- Case study pages: both deferred, so neither holds up the page; defer keeps the order (GSAP, then the popup script that uses it). --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
        <script src="{{ asset('js/event-popup.js') }}?v=2.4.8" defer></script>
        @else
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
        <script src="{{ asset('js/event-popup.js') }}?v=2.4.8" defer></script>
        @endif
    @endunless

</body>

</html>

@if (request()->is('case-stud*'))
    @include('partials.case-study-header')
@else
    @php
        // Pages whose hero is dark at the top get white menu text over it; every other page gets navy text
        $heroDark = Route::currentRouteName() === 'home' || request()->is(
            'AI', 'DigitalPrograming', 'Engineering', 'web-development-company-chennai', 'about-us', 'business-solution',
            'copy-rights', 'flutter-app-development-company-in-canada', 'mobile-app-company-in-chennai',
            'privacypolicy', 'seo-sem-company-in-chennai', 'software-development-company-chennai', 'termsandconditions',
            'ui-ux-design', 'zoho-books'
        );
    @endphp
    <!--header start-->
    <header @class(['main-header position-absolute w-100 tn-site-header', $heroDark ? 'tn-site-header--dark' : 'tn-site-header--light'])>
        <!-- Announcement Bar -->
        <div class="announcement-bar" id="announcementBar">
            <div class="container">
                <div class="announcement-content">
                    <span class="announcement-badge">New</span>
                    <span class="announcement-text">Empowering enterprises with AI, Cloud &amp; Custom Software Solutions. <a
                            href="{{ url('/services') }}">Explore Services</a></span>
                </div>
                <button class="announcement-close" onclick="this.closest('#announcementBar').style.display='none';"
                    aria-label="Close announcement">
                    <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="1" y1="1" x2="13" y2="13"/><line x1="13" y1="1" x2="1" y2="13"/></svg>
                </button>
            </div>
        </div>

        <nav @class([
            'navbar navbar-expand-xl navbar-dark z-10',
            'home' => Route::currentRouteName() === 'home',
        ])>

            <div class="container d-flex align-items-center justify-content-lg-between position-relative">
                <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center mb-md-0 text-decoration-none">
                    @if ($heroDark)
                        <img src="{{ asset('images/trionova/head-logo.png') }}" alt="Home Logo" class="img-fluid logo-white desc-logo">
                        <img src="{{ asset('images/trionova/head-logo.png') }}" alt="Trionova LOGO"
                            class="img-fluid logo-white mobile-logo" />
                    @else
                        <img src="{{ asset('images/trionova/Logo-blue.png') }}" alt="Logo" class="img-fluid logo-white desc-logo">
                        <img src="{{ asset('images/logo.png') }}" alt="Trionova LOGO"
                            class="img-fluid logo-white mobile-logo" />
                    @endif
                </a>
                <a class="navbar-toggler position-absolute right-0 border-0" href="#offcanvasWithBackdrop">
                    <i class="flaticon-menu" data-bs-target="#offcanvasWithBackdrop" aria-controls="offcanvasWithBackdrop"
                        data-bs-toggle="offcanvas" role="button"></i>
                </a>
                <div class="clearfix"></div>
                <div class="collapse navbar-collapse justify-content-center">
                    <ul class="nav col-12 col-md-auto justify-content-center main-menu">
                        <li><a href="{{ url('/') }}" class="nav-link">Home</a></li>
                        <li><a href="{{ url('/about-us') }}" class="nav-link">About</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="javascript:void(0);" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">Services</a>
                            <div class="dropdown-menu border-0 rounded-custom shadow py-0 bg-white">
                                <div class="dropdown-grid rounded-custom width-full-3">
                                    <div class="dropdown-grid-item bg-white radius-left-side">
                                        <h6 class="drop-heading">
                                            <a href="javascript:void(0);">Business Solutions</a>
                                        </h6>
                                        <a href="{{ url('/software-development-company-chennai') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-menu"></i>
                                            </span>
                                            <div class="drop-title">Software Development</div>
                                        </a>
                                        <a href="{{ url('/mobile-app-company-in-chennai') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-layer"></i>
                                            </span>
                                            <div class="drop-title">Mobile App Development</div>
                                        </a>
                                        <a href="{{ url('/flutter-app-development-company-in-chennai') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-phone-book"></i>
                                            </span>
                                            <div class="drop-title">Flutter App Development</div>
                                        </a>
                                        <a href="{{ url('/consulting') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-flash"></i>
                                            </span>
                                            <div class="drop-title">Consulting</div>
                                        </a>
                                        <a href="{{ url('/Support') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-settings"></i>
                                            </span>
                                            <div class="drop-title">Support</div>
                                        </a>
                                    </div>
                                    <div class="dropdown-grid-item bg-white">
                                        <h6 class="drop-heading">
                                            <a href="javascript:void(0);">Engineering</a>
                                        </h6>
                                        <a href="{{ url('/cloud-service') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-clipboard"></i>
                                            </span>
                                            <div class="drop-title">Cloud Services</div>
                                        </a>
                                        <a href="{{ url('/AI') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-settings"></i>
                                            </span>
                                            <div class="drop-title">AI</div>
                                        </a>
                                        <a href="{{ url('/products') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-settings"></i>
                                            </span>
                                            <div class="drop-title">Products</div>
                                        </a>
                                        <a href="{{ url('/Data-Science') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-vector"></i>
                                            </span>
                                            <div class="drop-title">Data Science</div>
                                        </a>
                                    </div>
                                    <div class="dropdown-grid-item bg-white">
                                        <h6 class="drop-heading">
                                            <a href="javascript:void(0);">Digital Marketing</a>
                                        </h6>
                                        <a href="{{ url('/ui-ux-design') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-clipboard"></i>
                                            </span>
                                            <div class="drop-title">UI/UX designing</div>
                                        </a>
                                        <a href="{{ url('/web-development-company-chennai') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-settings"></i>
                                            </span>
                                            <div class="drop-title">Website Development</div>
                                        </a>
                                        <a href="{{ url('/seo-sem-company-in-chennai') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-settings"></i>
                                            </span>
                                            <div class="drop-title">SEO &amp; SMM</div>
                                        </a>
                                        <a href="{{ url('/google-services') }}" class="dropdown-link">
                                            <span class="me-2">
                                                <i class="flaticon-vector"></i>
                                            </span>
                                            <div class="drop-title">Google Services</div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li><a href="{{ url('/case-studies') }}" class="nav-link">Case Study</a></li>
                        <li><a href="https://trionova.in/blogs/" class="nav-link">Blogs</a></li>
                        <li><a href="{{ url('/contact') }}" class="nav-link">Contact Us</a></li>
                    </ul>
                </div>
                <div class="action-btns text-end me-5 me-xl-0 d-none d-xl-block">
                    <div class="header-icon">
                        <a class="contact-btn cta-btn">
                            <span class="text">GET STARTED <i class="fa-solid fa-arrow-right"></i> </span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!--offcanvas menu start-->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasWithBackdrop">
            <div class="offcanvas-header d-flex align-items-center mt-4">
                <a href="{{ url('/') }}" class="d-flex align-items-center mb-md-0 text-decoration-none">
                    <img src="{{ asset('images/logo.png') }}" alt="Trionova LOGO" class="img-fluid ps-2" / loading="lazy" decoding="async">
                </a>
                <button type="button" class="close-btn text-danger" data-bs-dismiss="offcanvas" aria-label="Close">
                    <i class="flaticon-cancel"></i>
                </button>
            </div>
            <div class="offcanvas-body z-10">
                <ul class="nav col-12 col-md-auto justify-content-center main-menu">
                    <li><a href="{{ url('/') }}" class="nav-link">Home</a></li>
                    <li><a href="{{ url('/about-us') }}" class="nav-link">About</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Services</a>
                        <div class="dropdown-menu border-0 rounded-custom shadow py-0 bg-white">
                            <div class="dropdown-grid rounded-custom width-full-3">
                                <div class="dropdown-grid-item bg-white radius-left-side">
                                    <h6 class="drop-heading">
                                        <a href="javascript:void(0);">Business Solutions</a>
                                    </h6>
                                    <a href="{{ url('/software-development-company-chennai') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-menu"></i></span>
                                        <div class="drop-title">Software Development</div>
                                    </a>
                                    <a href="{{ url('/mobile-app-company-in-chennai') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-layer"></i></span>
                                        <div class="drop-title">Mobile App Development</div>
                                    </a>
                                    <a href="{{ url('/flutter-app-development-company-in-chennai') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-phone-book"></i></span>
                                        <div class="drop-title">Flutter App Development</div>
                                    </a>
                                    <a href="{{ url('/consulting') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-flash"></i></span>
                                        <div class="drop-title">Consulting</div>
                                    </a>
                                    <a href="{{ url('/Support') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-settings"></i></span>
                                        <div class="drop-title">Support</div>
                                    </a>
                                </div>
                                <div class="dropdown-grid-item bg-white">
                                    <h6 class="drop-heading">
                                        <a href="javascript:void(0);">Engineering</a>
                                    </h6>
                                    <a href="{{ url('/cloud-service') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-clipboard"></i></span>
                                        <div class="drop-title">Cloud Services</div>
                                    </a>
                                    <a href="{{ url('/AI') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-settings"></i></span>
                                        <div class="drop-title">AI</div>
                                    </a>
                                    <a href="{{ url('/products') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-settings"></i></span>
                                        <div class="drop-title">Products</div>
                                    </a>
                                    <a href="{{ url('/Data-Science') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-vector"></i></span>
                                        <div class="drop-title">Data Science</div>
                                    </a>
                                </div>
                                <div class="dropdown-grid-item bg-white">
                                    <h6 class="drop-heading">
                                        <a href="javascript:void(0);">Digital Marketing</a>
                                    </h6>
                                    <a href="{{ url('/ui-ux-design') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-clipboard"></i></span>
                                        <div class="drop-title">UI/UX designing</div>
                                    </a>
                                    <a href="{{ url('/web-development-company-chennai') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-settings"></i></span>
                                        <div class="drop-title">Website Development</div>
                                    </a>
                                    <a href="{{ url('/seo-sem-company-in-chennai') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-settings"></i></span>
                                        <div class="drop-title">SEO &amp; SMM</div>
                                    </a>
                                    <a href="{{ url('/google-services') }}" class="dropdown-link">
                                        <span class="me-2"><i class="flaticon-vector"></i></span>
                                        <div class="drop-title">Google Services</div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><a href="{{ url('/case-studies') }}" class="nav-link">Case Studies</a></li>
                    <li><a href="https://trionova.in/blogs/" class="nav-link">Blogs</a></li>
                    <li><a href="{{ url('/contact') }}" class="nav-link">Contact Us</a></li>
                </ul>
            </div>
        </div>
        <!--offcanvas menu end-->
    </header>
    <script>
        // Header height as --tn-header-h, so the first section can pad its content clear of the see-through header
        (function () {
            var header = document.currentScript.previousElementSibling;
            var bar = header.querySelector('#announcementBar');
            var nav = header.querySelector('.navbar');
            function sync() {
                document.documentElement.style.setProperty('--tn-header-h', (bar ? bar.offsetHeight : 0) + nav.offsetHeight + 'px');
            }
            sync();
            if (window.ResizeObserver) {
                var ro = new ResizeObserver(sync);
                if (bar) ro.observe(bar);
                ro.observe(nav);
            }
        })();
    </script>
    <!--header end-->
@endif

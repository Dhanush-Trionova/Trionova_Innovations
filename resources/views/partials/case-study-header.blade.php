 <!--header start-->
 <header class="main-header position-absolute w-100 case-study-header">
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
         'navbar navbar-expand-xl navbar-dark sticky-header z-10',
         'home' => Route::currentRouteName() === 'home',
     ])>

         <div class="container d-flex align-items-center justify-content-lg-between position-relative">
             <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center mb-md-0 text-decoration-none">
                 <img src="{{ asset('images/trionova/head-logo.png') }}" alt="Trionova Logo" class="img-fluid desc-logo">
             </a>
             <a class="navbar-toggler position-absolute right-0 border-0" href="#offcanvasWithBackdrop" aria-label="Open menu">
                 <i class="flaticon-menu" data-bs-target="#offcanvasWithBackdrop" aria-controls="offcanvasWithBackdrop"
                     data-bs-toggle="offcanvas" role="button" aria-label="Open menu"></i>
             </a>
             <div class="clearfix"></div>
             <div class="collapse navbar-collapse justify-content-center">
                 <ul class="nav col-12 col-md-auto justify-content-center main-menu">
                     <li><a href="{{ url('/') }}" class="nav-link">Home</a></li>
                     <li><a href="{{ url('/about-us') }}" class="nav-link">About</a></li>
                     <li class="nav-item dropdown">
                         <a class="nav-link dropdown-toggle" href="{{ url('/services') }}" role="button"
                             data-bs-toggle="dropdown" aria-expanded="false">Services</a>
                         <div class="dropdown-menu border-0 rounded-custom shadow-lg py-0 cs-mega-menu">
                             <div class="cs-mega-container">
                                 <!-- Left Pane: 2 Columns of Services -->
                                 <div class="cs-mega-left">
                                     <div class="cs-mega-grid">
                                         <!-- Column 1: Engineering & Mobile -->
                                         <div class="cs-mega-col">
                                             <div class="cs-mega-heading">Engineering &amp; Mobile</div>

                                             <a href="{{ url('/mobile-app-company-in-chennai') }}" class="cs-mega-item">
                                                 <div class="cs-mega-icon"><i class="flaticon-layer"></i></div>
                                                 <div class="cs-mega-info">
                                                     <span class="cs-mega-title">Mobile App Development</span>
                                                     <span class="cs-mega-desc">iOS &amp; Android Applications</span>
                                                 </div>
                                             </a>

                                             <a href="{{ url('/software-development-company-chennai') }}" class="cs-mega-item">
                                                 <div class="cs-mega-icon"><i class="flaticon-menu"></i></div>
                                                 <div class="cs-mega-info">
                                                     <span class="cs-mega-title">Software Development</span>
                                                     <span class="cs-mega-desc">Custom Enterprise Systems</span>
                                                 </div>
                                             </a>

                                             <a href="{{ url('/flutter-app-development-company-in-chennai') }}" class="cs-mega-item">
                                                 <div class="cs-mega-icon"><i class="flaticon-phone-book"></i></div>
                                                 <div class="cs-mega-info">
                                                     <span class="cs-mega-title">Flutter App Development</span>
                                                     <span class="cs-mega-desc">Native Performance Apps</span>
                                                 </div>
                                             </a>

                                             <a href="{{ url('/cloud-service') }}" class="cs-mega-item">
                                                 <div class="cs-mega-icon"><i class="flaticon-clipboard"></i></div>
                                                 <div class="cs-mega-info">
                                                     <span class="cs-mega-title">Cloud Services</span>
                                                     <span class="cs-mega-desc">DevOps &amp; Cloud Infrastructure</span>
                                                 </div>
                                             </a>

                                             <a href="{{ url('/AI') }}" class="cs-mega-item">
                                                 <div class="cs-mega-icon"><i class="flaticon-settings"></i></div>
                                                 <div class="cs-mega-info">
                                                     <span class="cs-mega-title">AI App Development</span>
                                                     <span class="cs-mega-desc">AI &amp; Machine Learning</span>
                                                 </div>
                                             </a>
                                         </div>

                                         <!-- Column 2: Digital Growth & Products -->
                                         <div class="cs-mega-col">
                                             <div class="cs-mega-heading">Digital Growth &amp; Design</div>

                                             <a href="{{ url('/products') }}" class="cs-mega-item">
                                                 <div class="cs-mega-icon"><i class="flaticon-pie-chart"></i></div>
                                                 <div class="cs-mega-info">
                                                     <span class="cs-mega-title">Products</span>
                                                     <span class="cs-mega-desc">Turnkey Enterprise Platforms</span>
                                                 </div>
                                             </a>

                                             <a href="{{ url('/ui-ux-design') }}" class="cs-mega-item">
                                                 <div class="cs-mega-icon"><i class="flaticon-vector"></i></div>
                                                 <div class="cs-mega-info">
                                                     <span class="cs-mega-title">UI/UX Design</span>
                                                     <span class="cs-mega-desc">Product Interface &amp; Research</span>
                                                 </div>
                                             </a>

                                             <a href="{{ url('/web-development-company-chennai') }}" class="cs-mega-item">
                                                 <div class="cs-mega-icon"><i class="flaticon-settings"></i></div>
                                                 <div class="cs-mega-info">
                                                     <span class="cs-mega-title">Web Development</span>
                                                     <span class="cs-mega-desc">High-Speed Portals &amp; Apps</span>
                                                 </div>
                                             </a>

                                             <a href="{{ url('/seo-sem-company-in-chennai') }}" class="cs-mega-item">
                                                 <div class="cs-mega-icon"><i class="flaticon-flash"></i></div>
                                                 <div class="cs-mega-info">
                                                     <span class="cs-mega-title">SEO &amp; SEM</span>
                                                     <span class="cs-mega-desc">Search &amp; Performance Marketing</span>
                                                 </div>
                                             </a>

                                             <a href="{{ url('/google-services') }}" class="cs-mega-item">
                                                 <div class="cs-mega-icon"><i class="flaticon-layer"></i></div>
                                                 <div class="cs-mega-info">
                                                     <span class="cs-mega-title">Google Services</span>
                                                     <span class="cs-mega-desc">Google Cloud &amp; Ecosystem</span>
                                                 </div>
                                             </a>
                                         </div>
                                     </div>
                                 </div>

                                 <!-- Right Pane: Featured Card -->
                                 <div class="cs-mega-right">
                                     <div class="cs-mega-featured-card">
                                         <div>
                                             <span class="cs-mega-featured-badge">FEATURED SOLUTION</span>
                                             <h5 class="cs-mega-featured-title">Enterprise Digital Transformation</h5>
                                             <p class="cs-mega-featured-text">Need custom web, mobile, or cloud architecture? Speak directly with our technical leads.</p>
                                         </div>
                                         <a href="{{ url('/contact') }}" class="cs-mega-featured-btn">
                                             <span>Consult Architects</span> <i class="fa-solid fa-arrow-right"></i>
                                         </a>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </li>

                     <li><a href="{{ url('/case-studies') }}" class="nav-link">Case Studies</a></li>
                     <li><a href="https://trionova.in/blogs/" class="nav-link">Blogs</a></li>
                     <li><a href="{{ url('contact') }}" class="nav-link">Contact Us</a></li>
                 </ul>
             </div>
             <div class="action-btns text-end me-5 me-xl-0 d-none d-xl-block">
                 <div class="header-icon">
                     <a class="contact-btn cta-btn" href="{{ url('/contact') }}">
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
                 <img src="{{ asset('images/trionova/Logo-blue.png') }}" alt="Trionova LOGO" class="img-fluid ps-2" style="height: 38px;" loading="lazy" decoding="async">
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
                     <a class="nav-link" href="{{ url('/services') }}" role="button" data-bs-toggle="dropdown"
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
                                     <div class="drop-title">AI App Development</div>
                                 </a>
                                 <a href="{{ url('/products') }}" class="dropdown-link">
                                     <span class="me-2"><i class="flaticon-settings"></i></span>
                                     <div class="drop-title">Products</div>
                                 </a>
                             </div>
                             <div class="dropdown-grid-item bg-white">
                                 <h6 class="drop-heading">
                                     <a href="javascript:void(0);">Digital &amp; Design</a>
                                 </h6>
                                 <a href="{{ url('/ui-ux-design') }}" class="dropdown-link">
                                     <span class="me-2"><i class="flaticon-clipboard"></i></span>
                                     <div class="drop-title">UI/UX</div>
                                 </a>
                                 <a href="{{ url('/web-development-company-chennai') }}" class="dropdown-link">
                                     <span class="me-2"><i class="flaticon-settings"></i></span>
                                     <div class="drop-title">Web</div>
                                 </a>
                                 <a href="{{ url('/seo-sem-company-in-chennai') }}" class="dropdown-link">
                                     <span class="me-2"><i class="flaticon-settings"></i></span>
                                     <div class="drop-title">SEO &amp; SEM</div>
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
                 <li><a href="{{ url('contact') }}" class="nav-link">Contact Us</a></li>
             </ul>
         </div>
     </div>
     <!--offcanvas menu end-->

      <script>
          document.addEventListener('DOMContentLoaded', function() {
              /* Sticky Navbar Scroll Handler (Commented Out)
              var csHeader = document.querySelector('header.case-study-header');
              if (csHeader) {
                  var csNav = csHeader.querySelector('.navbar');
                  function handleCsScroll() {
                      if (window.scrollY > 40) {
                          csHeader.classList.add('affix');
                          if (csNav) csNav.classList.add('affix');
                      } else {
                          csHeader.classList.remove('affix');
                          if (csNav) csNav.classList.remove('affix');
                      }
                  }
                  window.addEventListener('scroll', handleCsScroll);
                  handleCsScroll();
              }
              */

              var dropdowns = document.querySelectorAll('.case-study-header .main-menu li.dropdown, .case-study-header .main-menu li.nav-item.dropdown');
              dropdowns.forEach(function(dd) {
                  var menu = dd.querySelector('.dropdown-menu');
                  if (!menu) return;

                  var timer;
                  dd.addEventListener('mouseenter', function() {
                      clearTimeout(timer);
                      menu.style.display = 'block';
                      setTimeout(function() {
                          menu.style.opacity = '1';
                          menu.style.visibility = 'visible';
                          menu.style.pointerEvents = 'auto';
                          menu.style.transform = 'translate(-50%, 0) scale(1)';
                      }, 10);
                  });

                  dd.addEventListener('mouseleave', function() {
                      timer = setTimeout(function() {
                          menu.style.opacity = '0';
                          menu.style.visibility = 'hidden';
                          menu.style.pointerEvents = 'none';
                          menu.style.transform = 'translate(-50%, 10px) scale(0.96)';
                          setTimeout(function() {
                              if (menu.style.opacity === '0') {
                                  menu.style.display = 'none';
                              }
                          }, 300);
                      }, 200);
                  });
              });
          });
      </script>
 </header>
 <!--header end-->

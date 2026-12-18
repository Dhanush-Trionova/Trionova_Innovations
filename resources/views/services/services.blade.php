@extends('layouts.app')

@section('title', 'IT Services & Solutions in Chennai | Trionova Innovations')

@section('content')

    <head>
        <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5JZ9G2GT');</script>
<!-- End Google Tag Manager -->

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-244KHB99SM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-244KHB99SM');
</script>

        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="author" content="ThemeZaa">
        <meta name="description" content="Trionova Innovations offers web application development, enterprise software, data analytics, AI, cloud-native deployment services from Chennai, India. Partner with us for innovative solutions.">
        <meta property="og:title" content="Trionova Innovations | Top Technology Consulting Company for Innovative Business Solutions" />
        <meta property="og:description" content="Trionova Innovations empowers businesses with AI, Mobile App Development, Cloud Services, Data Science, Web Development and product engineering solutions." />
        <meta property="og:image" content="https://trionova.in/images/logo.png" />
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="600" />
        <meta property="og:image:type" content="image/jpg" />
       
        <!-- google fonts preconnect -->
        <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        
        <link rel="canonical" href="{{ $canonicalUrl }}" />
        <meta property="og:url" content="{{ $canonicalUrl }}" />
        
        <!-- style sheets and font icons -->
    </head>
    
    
    <body data-mobile-nav-style="full-screen-menu" data-mobile-nav-bg-color="#252840">  
  
  
    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5JZ9G2GT"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


    
        <!-- start page title -->
        <section class="pt-0 cover-background ipad-top-space-margin sm-pb-0" style="background-image:url('images/images/services_img.jpg');">
            <div class="shape-image-animation bottom-0 p-0 w-100 d-none d-md-block"> 
                <svg xmlns="http://www.w3.org/2000/svg" widht="3000" height="400" viewBox="0 180 2500 200" fill="#f0f2f8"> 
                <path class="st1" d="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250">
                <animate
                    attributeName="d"
                    dur="5s"
                    values="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250;
                            M 0 250 C 400 50 400 400 3000 250 L 3000 550 L 0 550 L 0 250;
                            M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250"
                    repeatCount="indefinite"
                    />
                </path>
                </svg>
            </div>
            <div class="container">
                <div class="row align-items-center justify-content-center h-500px sm-h-300px">
                    <div class="col-12 col-xl-6 col-lg-8 col-md-10 position-relative text-center page-title-extra-large d-flex flex-wrap flex-column align-items-center justify-content-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    
                        <h1 class="mb-20px text-black fw-600 ls-minus-1px">Services</h1>
                    </div> 
                </div>
            </div>
        </section>
        <!-- end page title -->
        <!-- start section -->
        <section class="pt-3 bg-very-light-gray sm-pt-50px position-relative">
            <div class="container">
                <div class="row row-cols-1 row-cols-lg-3 row-cols-md-2 justify-content-center mb-8" data-anime='{ "el": "childs", "translateY": [30, 0], "translateX": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <!-- start services box style --> 
                    <div class="col mb-30px"> 
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('/software-development-company-chennai') }}"><img src="images/images/software.jpg" alt="Software development services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Business Solutions</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('/software-development-company-chennai') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Software Development </a>
                            
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('/software-development-company-chennai') }}" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('/mobile-app-company-in-chennai') }}" ><img src="images/images/mobileapp.jpg" alt="Mobile app development services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Business Solutions</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('/mobile-app-company-in-chennai') }}"  class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Mobile App Development </a>
                           
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('/mobile-app-company-in-chennai') }}"  class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('/consulting') }}"><img src="images/images/consulting.jpg" alt="IT consulting services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Business Solutions</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('/consulting') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Consulting</a>
                              
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('/consulting') }}" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('Support') }}"><img src="images/images/support.jpg" alt="IT support services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Business Solutions</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('Support') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Support</a>
                           
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('Support') }}" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-4px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('cloud-service') }}"><img src="images/images/CloudServices.jpg" alt="Cloud services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Engineering</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('cloud-service') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Cloud Services </a>
                                 
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('cloud-service') }}" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('AI') }}"><img src="images/images/AI.jpg" alt="AI development services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">analytics</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a  href="{{ url('AI') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">AI</a>
                                 
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a  href="{{ url('AI') }}" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('products') }}"><img src="images/images/openAI.jpg" alt="AI products and solutions" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Engineering</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('products') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Products</a>
                            
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('products') }}" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('/Data-Science') }}"><img src="images/images/DataScience.jpg" alt="Data science services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Engineering</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('/Data-Science') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Data Science</a>
                                 
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('/Data-Science') }}" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('ui-ux-design') }}"><img src="images/images/UIdesigning.jpg" alt="UI/UX design services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Digital Marketing</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('ui-ux-design') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">UI/UX designing </a>
                                 
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('ui-ux-design') }}" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('/web-development-company-chennai') }}"><img src="images/images/WebsiteDevelopment.jpg" alt="Web development services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Digital Marketing</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('/web-development-company-chennai') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Website Development  </a>
                                 
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('/web-development-company-chennai') }}" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('/seo-sem-company-in-chennai') }}"><img src="images/images/SEO.jpg" alt="SEO and SEM services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Digital Marketing</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('/seo-sem-company-in-chennai') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">SEO & SEM  </a>
                                 
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('/seo-sem-company-in-chennai') }}"  class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 last-paragraph-no-margin border-radius-6px overflow-hidden">
                            <div class="position-relative">
                                <a href="{{ url('/google-services') }}"><img src="images/images/GoogleServices.jpg" alt="Google services" loading="lazy" decoding="async"></a>
                                <a href="#" class="btn btn-very-small btn-rounded btn-dark-gray text-white btn-box-shadow ps-15px pe-15px pt-5px pb-5px lh-16 position-absolute right-30px top-30px text-uppercase">Digital Marketing</a>
                            </div>
                            <div class="bg-white">
                                <div class="ps-45px pe-45px pt-30px pb-30px text-center">
                                    <a href="{{ url('/google-services') }}" class="d-inline-block fs-18 fw-700 text-dark-gray mb-5px">Google Services </a>
                                 
                                </div> 
                                <div class="d-flex justify-content-center border-top border-color-extra-medium-gray pt-20px pb-20px ps-50px pe-50px position-relative text-center">
                                    <a href="{{ url('/google-services') }}" class="btn btn-link btn-hover-animation-switch btn-medium fw-700 text-dark-gray text-uppercase">
                                        <span>
                                            <span class="btn-text">Explore services</span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                        </span> 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
              
                
                    
                    <!-- end services box style --> 
                </div>
            </div> 
            <div class="shape-image-animation p-0 w-100 bottom-minus-40px xl-bottom-0px d-none d-md-block"> 
                <svg xmlns="http://www.w3.org/2000/svg" widht="3000" height="400" viewBox="0 180 2500 200" fill="#ffffff"> 
                <path class="st1" d="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250">
                <animate
                    attributeName="d"
                    dur="5s"
                    values="M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250;
                            M 0 250 C 400 50 400 400 3000 250 L 3000 550 L 0 550 L 0 250;
                            M 0 250 C 1200 400 1200 50 3000 250 L 3000 550 L 0 550 L 0 250"
                    repeatCount="indefinite"
                    />
                </path>
                </svg>
            </div>
        </section>
        <!-- end section -->    
       
        <!-- start scroll progress -->
        <div class="scroll-progress d-none d-xxl-block">
            <a href="#" class="scroll-top" aria-label="scroll">
                <span class="scroll-text">Scroll</span><span class="scroll-line"><span class="scroll-point"></span></span>
            </a>
        </div>
        <!-- end scroll progress -->
      
           
           
           


    </body>
@endsection
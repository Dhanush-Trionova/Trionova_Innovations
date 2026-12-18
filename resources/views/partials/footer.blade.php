@if(request()->is('case-stud*'))
    @include('partials.case-study-footer')
@else
<footer class="footer-hp">
    <div class="container">
        <div class="row justify-content-center footer-link">
            <!-- Google Tag Manager -->
            <script defer>
                (function(w, d, s, l, i) {
                    w[l] = w[l] || [];
                    w[l].push({
                        'gtm.start': new Date().getTime(),
                        event: 'gtm.js'
                    });
                    var f = d.getElementsByTagName(s)[0],
                        j = d.createElement(s),
                        dl = l != 'dataLayer' ? '&l=' + l : '';
                    j.async = true;
                    j.src =
                        'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                    f.parentNode.insertBefore(j, f);
                })(window, document, 'script', 'dataLayer', 'GTM-5JZ9G2GT');
            </script>
            <!-- End Google Tag Manager -->

            <!-- Google tag (gtag.js) -->
            <script async src="https://www.googletagmanager.com/gtag/js?id=G-244KHB99SM" defer></script>
            <script defer>
                window.dataLayer = window.dataLayer || [];

                function gtag() {
                    dataLayer.push(arguments);
                }
                gtag('js', new Date());

                gtag('config', 'G-244KHB99SM');
            </script>
            <div class="left-wp">
                <a href="https://wa.me/+919442132694" class="ani-wp" target="_blank"><i class="fa-brands fa-whatsapp"
                        aria-hidden="true"></i>
                </a>
            </div>
            <!-- filepath: c:\ux-trionova\resources\views\partials\footer.blade.php -->

            <!-- Logo & Social -->
            {{-- <div class="col-lg-3 col-sm-12  mb-2">
                <a href="{{ url('/') }}" class="footer-logo d-block mb-3">
                    <img src="{{asset('images/Trionova_Logo 1.webp')}}" data-at2x="images/logo.png" alt="Trionova Logo" loading="lazy" decoding="async">
                </a>
                <div class="elements-social">
                    <a class="facebook" href="https://www.facebook.com/trionovainnovation/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                    <a class="linkedin" href="https://www.linkedin.com/company/trionova-technologies-private-limited/" target="_blank"><i class="fa-brands fa-linkedin"></i></a>
                    <a class="twitter" href="https://x.com/TrionovaInno" target="_blank"><i class="fa-brands fa-twitter"></i></a>
                    <a class="instagram" href="https://www.instagram.com/trionova_innovations/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div> --}}
            <!-- Quick Links -->
            <div class="col-6 col-lg-3 col-sm-12 mb-2">
                <div class="footer-section-title">Quick Links</div>
                <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/about-us') }}">About Us</a></li>
                    <li><a href="{{ url('/case-studies') }}">Case Studies</a></li>
                    <li><a href="{{ url('/blogs/') }}">Blogs</a></li>
                    <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                </ul>
                <div class="elements-social">
                    <a class="facebook" href="https://www.facebook.com/trionovainnovation/" target="_blank"><i
                            class="fa-brands fa-facebook-f"></i></a>
                    <a class="linkedin" href="https://www.linkedin.com/company/trionova-technologies-private-limited/"
                        target="_blank"><i class="fa-brands fa-linkedin"></i></a>
                    <a class="twitter" href="https://x.com/TrionovaInno" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
                    <a class="instagram" href="https://www.instagram.com/trionova_innovations/" target="_blank"><i
                            class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
            <!-- Services -->
            <div class="col-6 col-lg-3 col-sm-12  mb-2">
                <div class="footer-section-title">Business Solutions</div>
                <ul>
                    <li><a href="{{ url('/software-development-company-chennai') }}">Software Development</a></li>
                    <li><a href="{{ url('/mobile-app-company-in-chennai') }}">Mobile App Development</a></li>
                    <li><a href="{{ url('/consulting') }}">Consulting</a></li>
                    <li><a href="{{ url('/Support') }}">Support</a></li>
                    <li><a href="{{ url('/flutter-app-development-company-in-chennai') }}">Flutter App Development</a>
                    </li>
                </ul>
            </div>
            <div class="col-6 col-lg-3 col-sm-12  mb-2">
                <div class="footer-section-title">Engineering</div>
                <ul>
                    <li><a href="{{ url('/cloud-service') }}">Cloud Service</a></li>
                    <li><a href="{{ url('/AI') }}">AI Development</a></li>
                    <li><a href="{{ url('/products') }}">Products</a></li>
                    <li><a href="{{ url('/Data-Science') }}">Data Science</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3 col-sm-12  mb-2">
                <div class="footer-section-title">Digital Marketing</div>
                <ul>

                    <li><a href="{{ url('/ui-ux-design') }}">UI UX Design</a></li>
                    <li><a href="{{ url('/web-development-company-chennai') }}">Web Development</a></li>
                    <li><a href="{{ url('/seo-sem-company-in-chennai') }}">SEO & SEM</a></li>
                    <li><a href="{{ url('/google-services') }}">Google Services</a></li>
                </ul>
            </div>
        </div>

        <!-- Offices & Contact -->
        <style>
            .footer-hp .footer-contact-row {
                border-top: 1px solid rgba(2, 34, 121, 0.15);
                margin-top: 20px;
                padding-top: 30px;
            }
            .footer-hp .footer-contact-row .footer-section-title {
                display: flex;
                align-items: center;
                margin-bottom: 12px;
            }
            .footer-hp .footer-contact-row p {
                color: #022279;
                font-size: 1rem;
                line-height: 1.7;
            }
            .footer-hp .footer-contact-row a {
                color: #022279;
                text-decoration: none;
            }
            .footer-hp .footer-contact-row a:hover {
                text-decoration: underline;
            }
        </style>
        <div class="row footer-contact-row">
            <div class="col-12 col-sm-6 col-lg-3 mb-4">
                <div class="footer-section-title">
                    <i class="feather icon-feather-map-pin me-2"></i>Headquarters
                </div>
                <p class="mb-0">128, 2nd Floor, Second Street,<br>Shanthi Nagar, Chromepet,<br>Chennai – 600044</p>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 mb-4">
                <div class="footer-section-title">
                    <i class="feather icon-feather-map-pin me-2"></i>Branch Office
                </div>
                <p class="mb-0">VISTAS, East Coast Road,<br>Thiruvalluvar Nagar, Thiruvanmiyur,<br>Chennai – 600041</p>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 mb-4">
                <div class="footer-section-title">
                    <i class="feather icon-feather-phone-call me-2"></i>Sales &amp; Enquiries
                </div>
                <p class="mb-1"><a href="tel:+919442132694" class="theme">+91 94421 32694</a></p>
                <p class="mb-1"><a href="tel:+917550011695" class="theme">+91 75500 11695</a></p>
                <p class="mb-0"><a href="mailto:info@trionova.in" class="theme">info@trionova.in</a></p>
            </div>
            <div class="col-12 col-sm-6 col-lg-3 mb-4">
                <div class="footer-section-title">
                    <i class="feather icon-feather-briefcase me-2"></i>Job Enquiries
                </div>
                <p class="mb-1"><a href="tel:+917550011694" class="theme">+91 75500 11694</a></p>
                <p class="mb-0"><a href="mailto:hr@trionova.in" class="theme">hr@trionova.in</a></p>
            </div>
        </div>
        <div class="footer-divider"></div>
        <div class="footer-bottom">
            <div>
                © Copyright 2026. All Rights Reserved by Trionova
            </div>
            <ul class="footer-navbar">
                <li><a href="{{ url('/privacypolicy') }}">Privacy policy</a></li>
                <li><a href="{{ url('/termsandconditions') }}">Terms and conditions</a></li>
                <li><a href="{{ url('/copy-rights') }}">Copyright</a></li>
            </ul>
        </div>
    </div>

    {{-- <script type="text/javascript" src="{{ asset('js/jquery.js') }}" defer></script>
    <script src="{{ asset('js/bootstrap.min.js') }}" defer></script>
     <script src="{{ asset('js/owl.carousel.min.js') }}" defer></script>
    <script src="{{ asset('js/wow.min.js') }}" defer></script> --}}

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>

    {{-- <script type="text/javascript" src="{{ asset('js/vendors.min.js') }}" defer></script> --}}

    <script defer>  
        window.addEventListener("load", function () {

    // Manual popup trigger
    $('.cta-btn').magnificPopup({
        items: {
            src: '#call-to-action',
            type: 'inline'
        },
        mainClass: 'my-mfp-zoom-in',
        fixedContentPos: true,
        callbacks: {
            close: function () {
                if ($('#newsletter-off').is(':checked')) {
                    setCookie('crafto-promo-popup', 'shown', 30);
                }
            }
        }
    });

    // ✅ AUTO POPUP 
    // setTimeout(function () {
    //     $.magnificPopup.open({
    //         items: {
    //             src: '#call-to-action'
    //         },
    //         type: 'inline',
    //         mainClass: 'my-mfp-zoom-in'
    //     });
    // }, 15000);

    // setTimeout(function () {
    //     $.magnificPopup.open({
    //         items: {
    //             src: '#call-to-action'
    //         },
    //         type: 'inline',
    //         mainClass: 'my-mfp-zoom-in'
    //     });
    // }, 40000); 

});
        </script>
    
    {{-- <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" defer></script> --}}
    {{-- <script type="text/javascript" src="{{ asset('js/skill.bars.jquery.js') }}" defer></script> --}}
    {{-- <script type="text/javascript" src="{{ asset('js/main.js') }}" defer></script> --}}


    <script src="{{ asset('js/main.bundle.js') }}" defer></script>


    {{-- <style>
              .popup-one .modal-body{
            width: 100% !important;
        }
    </style> --}}

    <!-- Modal -->
    <div class="modal fade" id="contact-us-modal" tabindex="-1" aria-labelledby="creativeModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-lg popup-one">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <img src="{{ asset('images/flutter/error.png') }}" loading="lazy" decoding="async"> </button>
            <div class="modal-content">
                <div class="row g-0">
                    <!-- Left Side: Image -->
                    <div class="col-md-6 d-none d-md-block">
                        <div class="dev-left">
                            <div class="dev_left_cont flutter_app">
                                <h6 class="text-dark">start your business</h6>
                                <h4 class="text-dark"><span>Contact </span>us </h4>
                            </div>
                            <img src="{{ asset('images/ui-ux-design/demo-contact.jpg') }}" alt="devops-img"
                                loading="lazy">
                        </div>
                    </div>

                    <!-- Right Side: Form -->
                    <div class="col-md-6">
                        <div class="modal-body">
                            {{-- <form id="mailform" method="POST" action="{{ route('send.greeting') }}">
                                 @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="">
                                            <label for="nameInput" class="form-label">Enter Your Name</label>
                                            <input type="text" class="form-control custom-input" name="cname" id="nameInput"
                                                placeholder="Enter Your Full Name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="">
                                            <label for="emailInput" class="form-label">Enter Your Email</label>
                                            <input type="email" class="form-control custom-input" name="cemail" id="emailInput"
                                                placeholder="Enter Your Email" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="">
                                        <label for="mobileInput" class="form-label">Enter Your Mobile No</label>
                                        <input type="text" class="form-control custom-input" name="cnumber" id="mobileInput"
                                            placeholder="Enter Mobile Number" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="">
                                        <label class="form-label">Where did you find us?</label>
                                        <div class="purpose_radio">
                                            <div class="check-opt"><input type="radio" name="popup_referral"
                                                    value="Google" required>
                                                <p>Google</p>
                                            </div>
                                            <div class="check-opt"><input type="radio" name="popup_referral"
                                                    value="Social Media" required>
                                                <p>Social Media</p>
                                            </div>
                                            <div class="check-opt"><input type="radio" name="popup_referral"
                                                    value="Friends" required>
                                                <p>Friends</p>
                                            </div>
                                            <div class="check-opt"><input type="radio" name="popup_referral"
                                                    value="Referral" required>
                                                <p>Referral</p>
                                            </div>
                                            <div class="check-opt" style="margin-right: 0px;"><input type="radio"
                                                    name="popup_referral" value="Others" required>
                                                <p>Others</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="">
                                    <label for="messageInput" class="form-label">Message</label>
                                    <textarea class="form-control custom-input" id="messageInput" name="cmessage" rows="3" placeholder="Write Your message..."
                                        required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Send Message</button>
                            </form> --}}
                            {{-- @include('common.contact-form') --}}
                            {{-- <div class="hs-form-frame" data-region="na2" data-form-id="2be776aa-a75e-429d-bec8-2fba71890dc0" data-portal-id="243292117"></div> --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>





    <style>
        .ml2 .letter {
            line-height: 1em;
        }
    </style>

    <script defer>
        document.addEventListener("DOMContentLoaded", function() {

    const textWrapper = document.querySelector('.ml2');
    if (textWrapper) {
        textWrapper.innerHTML = textWrapper.textContent.replace(/\S/g, "<span class='letter'>$&</span>");
        anime.timeline({ loop: true })
            .add({
                targets: '.ml2 .letter',
                scale: [4, 1],
                opacity: [0, 1],
                easing: "easeOutExpo",
                duration: 5050,
                delay: (el, i) => 70 * i
            });
    }

    if (typeof $ !== "undefined" && $('.skillbar').length) {
        if ("IntersectionObserver" in window) {
            const skillObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        $(entry.target).skillBars();
                        observer.unobserve(entry.target);
                    }
                });
            }, { rootMargin: "50px" });
            document.querySelectorAll('.skillbar').forEach(function(el) { skillObserver.observe(el); });
        } else {
            $('.skillbar').skillBars();
        }
    }

});

    </script>

</footer>   
@endif




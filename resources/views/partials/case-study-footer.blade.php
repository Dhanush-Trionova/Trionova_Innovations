<footer class="qutiiz-case-footer">
@include('partials.analytics', ['deferUntilInteraction' => true])
    <!-- Top Callout Header Bar (2-Column Split Hero Card) -->
    <div class="qutiiz-footer-top-bar">
        <div class="container">
            <div class="row g-4 align-items-center">
                <!-- Left Column: Logo & About Us -->
                <div class="col-12 col-lg-7">
                    <div class="qutiiz-top-about-box">
                        <div class="d-flex align-items-center mb-3">
                            <a href="{{ url('/') }}" class="d-inline-block">
                                <img src="{{ asset('images/trionova/head-logo.png') }}" alt="Trionova Logo" class="img-fluid" style="height: 52px;" loading="lazy" decoding="async">
                            </a>
                            <!-- <span class="qutiiz-about-badge">ABOUT US</span> -->
                        </div>
                        <p class="qutiiz-footer-desc mb-0 pe-lg-4">
                            Trionova Innovations engineers high-concurrency cloud engines, native mobile applications, and enterprise AI solutions for market leaders worldwide.
                        </p>
                    </div>
                </div>

                <!-- Right Column: Glassmorphic CTA Card -->
                <div class="col-12 col-lg-5">
                    <div class="qutiiz-top-cta-card">
                        <div class="qutiiz-cta-card-header">
                            <span class="qutiiz-cta-sub">LET'S WORK TOGETHER</span>
                            <a href="mailto:info@trionova.in" class="qutiiz-cta-email">
                                info@trionova.in
                            </a>
                        </div>
                        <div class="qutiiz-cta-card-divider"></div>
                        <div class="qutiiz-social-links">
                            <a href="https://x.com/TrionovaInno" target="_blank" title="Twitter / X"><i class="fa-brands fa-twitter"></i></a>
                            <a href="https://www.facebook.com/trionovainnovation/" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="https://www.linkedin.com/company/trionova-technologies-private-limited/" target="_blank" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                            <a href="https://www.instagram.com/trionova_innovations/" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer Body Section -->
    <div class="qutiiz-footer-body">
        <div class="container">
            <div class="row g-4">
                <!-- Column 1: Quick Links -->
                <div class="col-6 col-md-3 col-lg-3">
                    <h4 class="qutiiz-footer-title">LINKS</h4>
                    <ul class="qutiiz-footer-links">
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/about-us') }}">About Us</a></li>
                        <li><a href="{{ url('/case-studies') }}">Case Studies</a></li>
                        <li><a href="{{ url('/blogs/') }}">Blogs</a></li>
                        <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Column 2: Solutions & Services -->
                <div class="col-6 col-md-3 col-lg-4">
                    <h4 class="qutiiz-footer-title">SOLUTIONS</h4>
                    <ul class="qutiiz-footer-links">
                        <li><a href="{{ url('/mobile-app-company-in-chennai') }}">Mobile App Development</a></li>
                        <li><a href="{{ url('/software-development-company-chennai') }}">Software Development</a></li>
                        <li><a href="{{ url('/cloud-service') }}">Cloud Services</a></li>
                        <li><a href="{{ url('/AI') }}">AI Solutions</a></li>
                        <li><a href="{{ url('/web-development-company-chennai') }}">Web Development</a></li>
                        <li><a href="{{ url('/ui-ux-design') }}">UI/UX Design</a></li>
                    </ul>
                </div>

                <!-- Column 3: Dark Newsletter Glass Card -->
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="qutiiz-newsletter-card">
                        <h4 class="qutiiz-footer-title mb-3">NEWSLETTER</h4>
                        <p class="qutiiz-newsletter-subtext mb-3">
                            Subscribe for the latest case studies, tech insights &amp; engineering updates.
                        </p>
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" id="qutiiz-newsletter-form">
                            @csrf
                            {{-- Bot checks, invisible to visitors: bots fill in every field (people never see this one)
                                 and submit instantly (the encrypted time the form was shown is checked on the server). --}}
                            <div aria-hidden="true" style="position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden;">
                                <label for="qutiiz-nl-website">Leave this field empty</label>
                                <input type="text" id="qutiiz-nl-website" name="nl_website" value="" tabindex="-1" autocomplete="off">
                            </div>
                            <input type="hidden" name="form_ts" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
                            <div class="qutiiz-newsletter-box mb-3">
                                <input type="email" name="email" class="qutiiz-newsletter-input" placeholder="Enter email address..." required>
                                <button type="submit" class="qutiiz-newsletter-btn">
                                    <span>Join</span>
                                    <i class="fa-solid fa-arrow-right ms-1"></i>
                                </button>
                            </div>
                            <label class="qutiiz-checkbox-text mb-0" for="qutiiz-terms-check">
                                <input type="checkbox" id="qutiiz-terms-check" name="terms" checked required class="qutiiz-custom-checkbox">
                                <span>I agree to all terms and privacy policies</span>
                            </label>
                            <div id="qutiiz-newsletter-msg" class="mt-2" style="display: none; font-size: 12px; font-weight: 600;"></div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Offices & Contact -->
            <style>
                .qutiiz-footer-contact-row {
                    border-top: 1px solid rgba(255, 255, 255, 0.08);
                    margin-top: 45px;
                    padding-top: 40px;
                }
            </style>
            <div class="row g-4 qutiiz-footer-contact-row">
                <div class="col-12 col-sm-6 col-lg-3">
                    <h4 class="qutiiz-footer-title">Headquarters</h4>
                    <ul class="qutiiz-contact-list">
                        <li>
                            <i class="feather icon-feather-map-pin"></i>
                            <span>128, 2nd Floor, Second Street,<br>Shanthi Nagar, Chromepet,<br>Chennai – 600044</span>
                        </li>
                    </ul>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <h4 class="qutiiz-footer-title">Branch Office</h4>
                    <ul class="qutiiz-contact-list">
                        <li>
                            <i class="feather icon-feather-map-pin"></i>
                            <span>VISTAS, East Coast Road,<br>Thiruvalluvar Nagar, Thiruvanmiyur,<br>Chennai – 600041</span>
                        </li>
                    </ul>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <h4 class="qutiiz-footer-title">Sales &amp; Enquiries</h4>
                    <ul class="qutiiz-contact-list">
                        <li>
                            <i class="feather icon-feather-phone-call"></i>
                            <a href="tel:+919442132694">+91 94421 32694</a>
                        </li>
                        <li>
                            <i class="feather icon-feather-phone-call"></i>
                            <a href="tel:+917550011695">+91 75500 11695</a>
                        </li>
                        <li>
                            <i class="feather icon-feather-mail"></i>
                            <a href="mailto:info@trionova.in">info@trionova.in</a>
                        </li>
                    </ul>
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <h4 class="qutiiz-footer-title">Job Enquiries</h4>
                    <ul class="qutiiz-contact-list">
                        <li>
                            <i class="feather icon-feather-phone-call"></i>
                            <a href="tel:+917550011694">+91 75500 11694</a>
                        </li>
                        <li>
                            <i class="feather icon-feather-mail"></i>
                            <a href="mailto:hr@trionova.in">hr@trionova.in</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('qutiiz-newsletter-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = form.querySelector('.qutiiz-newsletter-btn');
            const msgBox = document.getElementById('qutiiz-newsletter-msg');
            const emailInput = form.querySelector('.qutiiz-newsletter-input');
            const termsCheck = document.getElementById('qutiiz-terms-check');
            const tokenEl = form.querySelector('input[name="_token"]');

            if (!emailInput || !emailInput.value.trim()) {
                if (msgBox) {
                    msgBox.style.display = 'block';
                    msgBox.style.color = '#F87171';
                    msgBox.textContent = 'Please enter a valid email address.';
                }
                return;
            }

            if (termsCheck && !termsCheck.checked) {
                if (msgBox) {
                    msgBox.style.display = 'block';
                    msgBox.style.color = '#F87171';
                    msgBox.textContent = 'Please agree to all terms and privacy policies.';
                }
                return;
            }

            if (btn) {
                btn.disabled = true;
                btn.style.opacity = '0.7';
            }

            fetch("{{ route('newsletter.subscribe') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": tokenEl ? tokenEl.value : '',
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify({
                    email: emailInput.value.trim(),
                    nl_website: (form.querySelector('[name="nl_website"]') || {}).value || '',
                    form_ts: (form.querySelector('[name="form_ts"]') || {}).value || ''
                })
            })
            .then(res => res.json())
            .then(data => {
                if (msgBox) {
                    msgBox.style.display = 'block';
                    msgBox.style.color = data.success ? '#60A5FA' : '#F87171';
                    msgBox.textContent = data.message || 'Thank you for subscribing!';
                }
                if (data.success) {
                    emailInput.value = '';
                }
            })
            .catch(err => {
                if (msgBox) {
                    msgBox.style.display = 'block';
                    msgBox.style.color = '#F87171';
                    msgBox.textContent = 'Something went wrong. Please try again.';
                }
            })
            .finally(() => {
                if (btn) {
                    btn.disabled = false;
                    btn.style.opacity = '1';
                }
            });
        });
    }
});
</script>

    <!-- Bottom Copyright & Legal Links -->
    <div class="qutiiz-footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-md-6">
                    <p class="qutiiz-copyright-text">
                        &copy; Copyright 2026. All Rights Reserved by Trionova Innovations
                    </p>
                </div>
                <div class="col-12 col-md-6 text-md-end">
                    <ul class="qutiiz-bottom-nav">
                        <li><a href="{{ url('/termsandconditions') }}">Terms &amp; Conditions</a></li>
                        <li><a href="{{ url('/privacypolicy') }}">Privacy Policy</a></li>
                        <li><a href="{{ url('/copy-rights') }}">Copyright</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

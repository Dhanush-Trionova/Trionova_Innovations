{{--
    Shared scripts for all /case-studies pages: Lenis smooth scroll + AOS.
    Loaded with defer so they no longer block parsing; deferred scripts still
    run before DOMContentLoaded, so the init below behaves as before.
    The Lenis instance is exposed as window.csLenis for page scripts.
--}}
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js" defer></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // 1. Initialize Lenis Smooth Scroll
            if (typeof Lenis !== 'undefined') {
                const lenis = new Lenis({
                    lerp: 0.08,
                    wheelMultiplier: 1.0,
                    touchMultiplier: 1.5,
                    smoothWheel: true,
                });
                window.csLenis = lenis;

                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);
            }

            // 2. Initialize AOS Animations
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 850,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 40
                });
                // The full stylesheets load in the background; once everything has loaded,
                // re-measure the animated elements' positions.
                window.addEventListener('load', function () {
                    AOS.refresh();
                });
            }
        });
    </script>

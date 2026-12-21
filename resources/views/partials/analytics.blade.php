{{--
    Google Tag Manager + Google tag (gtag.js).

    @include('partials.analytics')                              loads immediately (default, rest of the site)
    @include('partials.analytics', ['deferUntilIdle' => true])  case study pages: the dataLayer / gtag queue is
        set up immediately (so the page view and any early events are kept), but the two tag scripts are only
        downloaded once the page has loaded and the browser is idle, or on the visitor's first interaction.
--}}
@if(!empty($deferUntilIdle))
            <!-- Google Tag Manager + Google tag (gtag.js), loaded after the page is idle -->
            <script>
                (function(w, d) {
                    w.dataLayer = w.dataLayer || [];
                    w.gtag = w.gtag || function() {
                        w.dataLayer.push(arguments);
                    };
                    w.dataLayer.push({
                        'gtm.start': new Date().getTime(),
                        event: 'gtm.js'
                    });
                    w.gtag('js', new Date());
                    w.gtag('config', 'G-244KHB99SM');

                    var loaded = false;
                    var triggers = ['scroll', 'pointerdown', 'keydown', 'touchstart'];

                    function addScript(src) {
                        var s = d.createElement('script');
                        s.async = true;
                        s.src = src;
                        d.head.appendChild(s);
                    }

                    function loadTags() {
                        if (loaded) return;
                        loaded = true;
                        triggers.forEach(function(t) {
                            w.removeEventListener(t, loadTags);
                        });
                        addScript('https://www.googletagmanager.com/gtm.js?id=GTM-5JZ9G2GT');
                        addScript('https://www.googletagmanager.com/gtag/js?id=G-244KHB99SM');
                    }

                    // Load on the visitor's first interaction, if that comes before idle.
                    triggers.forEach(function(t) {
                        w.addEventListener(t, loadTags, { once: true, passive: true });
                    });

                    // Otherwise load once the page has finished loading and the browser is idle.
                    function whenIdle() {
                        if ('requestIdleCallback' in w) {
                            w.requestIdleCallback(loadTags, { timeout: 4000 });
                        } else {
                            setTimeout(loadTags, 2000);
                        }
                    }
                    if (d.readyState === 'complete') {
                        whenIdle();
                    } else {
                        w.addEventListener('load', whenIdle, { once: true });
                    }
                })(window, document);
            </script>
            <!-- End Google Tag Manager + Google tag -->
@else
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
@endif

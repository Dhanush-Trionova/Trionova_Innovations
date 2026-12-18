# Site-wide Technical SEO Audit: trionova.in (impact on /software-development and /Web-Development)

Method: read-only review of the local Laravel working copy (D:/Applications/Laragon/www/trionovaLive_update, git HEAD 07ab830 plus uncommitted changes) and live HTTP checks against https://trionova.in on 2026-10-29 (curl status, redirects, headers, and HTML of 38 live routes). The live site already serves the working-copy state: /case-studies returns 200 and the deleted city views return 500, so treat live as roughly equal to the working copy, not to HEAD. The PageSpeed Insights API returned HTTP 429 (anonymous daily quota exhausted), so there are no lab or field CWV numbers here. See Gaps.

## Ranked issues: which most likely hold back the two service pages?

### Takeaway
The highest-impact problems are structural and site-wide, not on-page: (1) a full duplicate copy of the site under /public/ that self-canonicalizes and is created by the site's own trailing-slash redirect; (2) the `<title>` element is rendered inside `<body>` on every page using layouts/app; (3) a sitemap where 74% of URLs are 301 redirects; (4) near-duplicate city/country doorway pages, 6 of which now return HTTP 500; (5) other pages whose titles target "Software Development" and cannibalize the money page; (6) heavy render-blocking CSS/JS and multi-MB video.

### Cited Findings
Ranked by likely impact on /software-development and /Web-Development (High, then Medium, then Low):

1. **HIGH: duplicate site under /public/ with self-referencing canonicals.** https://trionova.in/public/software-development and https://trionova.in/public/Web-Development return 200. Their HTML contains `<link rel="canonical" href="https://trionova.in/public/software-development" />` and the matching og:url. The canonical is built with `{{ url()->current() }}` (software.blade.php line 48, web-development.blade.php line 33), so it echoes whatever host and path was requested. Worse, the site's own trailing-slash rule sends real visitors and bots there: https://trionova.in/software-development/ returns 301 to https://trionova.in/public/software-development, and /Web-Development/ and /case-studies/ return 301 to /public/... The cause is the root `.htaccess` (`RewriteRule ^(.*)$ public/$1 [L]`) combined with `public/.htaccess` lines "Remove Trailing Slash" (`RewriteRule ^ %1 [L,R=301]`), which computes the redirect target from the internally rewritten URI. Google treats redirects as "a strong signal that the target of the redirect should become canonical" and rel=canonical as "a strong signal". Here both point to the /public/ duplicate. — [Google: consolidate duplicate URLs](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls); live: https://trionova.in/software-development/ ; files: D:/Applications/Laragon/www/trionovaLive_update/.htaccess, D:/Applications/Laragon/www/trionovaLive_update/public/.htaccess (Remove Trailing Slash block)
2. **HIGH: `<title>` emitted inside `<body>` site-wide.** layouts/app.blade.php has no `<title>` in `<head>` (lines 4-71). The title comes from partials/header.blade.php line 6 (`<title>@yield('title')</title>`) inside `<header>`, which is included after `<body>` (app.blade.php line 82). Live check: on /software-development the title sits at byte 32449 while `<body` starts at byte 14442. /Web-Development and the home page show the same pattern. The HTML spec requires `<title>` in `<head>`. A parser that hits body content closes head early, so any later head-only tags are also misplaced. Case-study pages instead use partials/case-study-header.blade.php line 3, the same pattern. — files: resources/views/layouts/app.blade.php, resources/views/partials/header.blade.php:6; live HTML of https://trionova.in/software-development
3. **HIGH: sitemap points mostly at redirects.** Live https://trionova.in/sitemap.xml has 120 `<loc>` entries and is identical to local public/sitemap.xml. 89 entries are /blogs/ URLs, and 88 of those (every blog post) answer 301 to a different, shorter slug. Example: `/blogs/software-development/top-10-software-development-companies-in-chennai-2026/` redirects to `/top-software-development-companies-chennai-2026/`. So the sitemap lists non-canonical URLs, which contradicts Google's guidance to "choose the URL you prefer and include that in the sitemap". Google uses `<lastmod>` only if it is "consistently and verifiably" accurate. Here the newest lastmod is 2026-03-27, yet the file's HTTP Last-Modified is 23 Oct 2026, and the service pages were changed after March. — [Google: build a sitemap](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap); file: public/sitemap.xml
4. **HIGH/MEDIUM: doorway-style location pages, now partly broken.** routes/web.php lines 18-24 still register /mobile-app-development-company-in-{dubai,uae,tamilnadu,coimbatore,salem,erode}, but those views are deleted (`git status` shows `D resources/views/services/Business Solutions/mobile-app-*.blade.php`). All six return **HTTP 500 "Server Error"** live. just-build-it.blade.php lines 496-500 still link to them. They are not in the sitemap (HEAD or working copy). The remaining geo pages overlap heavily. /flutter-app-development-company-in-canada shares 324 of its 450 distinct long text lines (about 72%) with /flutter-app-development-company-in-chennai. There are two Chennai mobile-app pages with near-identical titles ("Mobile App Development Company in Chennai | Trionova Innovations" on /mobile-app-company-in-chennai and "... | Trionova" on /mobile-app-development-company-in-chennai). Google's doorway definition includes "pages targeted at specific regions or cities that funnel users to one page" and "substantially similar pages". — [Google spam policies: doorway abuse, scaled content abuse](https://developers.google.com/search/docs/essentials/spam-policies); live curl results 2026-10-29
5. **MEDIUM: title cannibalization of the Software Development page.** These live titles compete for "software development" queries: /contact, /services, /scriberry and /thank-you all use "Top Software Development & IT Consulting in Toronto | Trionova Innova…". /tech-AI and /zoho-books use "Best Software Development Company - Trionova Innovations". /case-studies uses "Software Development Case Studies & Projects". /AI-course duplicates /digital-marketing's title ("Top Digital Marketing Program in Chennai"). /thank-you is indexable (robots "index, follow"). — live sweep of 38 routes (see Q3)
6. **MEDIUM: render-blocking weight (performance/CWV).** Detailed in Q5. Each page loads 18-19 stylesheets in `<head>`, all render-blocking. style.min.css is 1,081,457 B raw (230 KB brotli). /software-development autoplays a 7.4 MB MP4 plus a 1.1 MB logo WebM.
7. **MEDIUM: canonical/URL-case policy.** Mixed-case canonical URLs (/Web-Development, /AI, /Data-Science, /Support, /Engineering, /DigitalPrograming, /power-BI). Lowercase variants (/web-development, /ai, /data-science, /support) return 404 rather than 301. Google: "Google Search's URL handling is case sensitive." This does not cause duplication, since the variants 404, but any external links or typed URLs in lowercase are lost. — [Google URL structure](https://developers.google.com/search/docs/crawling-indexing/url-structure)
8. **MEDIUM/LOW: structured data problems.** Self-serving AggregateRating 4.7/110 on /Web-Development, missing NAP fields, and inconsistent org names (see Q6). FAQPage markup is on most service pages.
9. **LOW: redirect chains and headers.** http://www.trionova.in/ takes 2 hops (http://www, then https://www, then https://trionova.in). Responses carry no HSTS, no X-Content-Type-Options and no X-Frame-Options (only `Content-Security-Policy: upgrade-insecure-requests`). HTML is sent with `Cache-Control: no-cache, private` and sets 2 cookies on every anonymous GET. Server: LiteSpeed (Hostinger), PHP 8.3.36 exposed via X-Powered-By. — live `curl -I https://trionova.in/software-development`

### Inferences
- Issue 1 is the most likely single technical cause of weak or unstable rankings for both target pages. Any crawler following a trailing-slash link (common in external links, WordPress output and Elementor menus) is 301-redirected to a /public/ URL that declares itself canonical. That can split or misroute signals for /software-development and /Web-Development. Inferred from the mechanism; actual index state not verified (see Gaps).
- Issues 2 and 3 likely reduce Google's trust in the site's hints (title, sitemap) rather than causing a penalty.
- The 500 errors on six registered URLs plus the overlapping geo pages are a site-quality signal. Persistent 5xx also slows crawl rate for the whole host.

### Gaps
- Google Search Console data (indexed /public/ URLs, the canonical Google selected, coverage errors) was not available. A `site:trionova.in/public` WebSearch returned no trionova.in results, which is inconclusive.
- PSI/CrUX numbers are unavailable (API 429).

## Canonicalization: www, http, trailing slash, case, duplicates, index.php, query strings

### Takeaway
Protocol and www consolidation works, but the trailing-slash redirect leaks to /public/. The /public/ and /index.php duplicates return 200. Canonicals are self-referential, built from the request URL, so they replicate any duplicate URL instead of fixing it. Query strings are handled correctly only because url()->current() drops them.

### Cited Findings
- http://trionova.in/ → 301 https://trionova.in/. https://www.trionova.in/ → 301 https://trionova.in/. http://www.trionova.in/software-development takes 2 redirects to reach https://trionova.in/software-development. The www rule is public/.htaccess "Redirect www → non-www". The HTTPS-forcing rule in public/.htaccess is commented out, so the host or LiteSpeed handles HTTP→HTTPS. — live curl; public/.htaccess
- Trailing slash: /software-development/ → 301 /public/software-development (200, canonical = /public/software-development). Same for /Web-Development/ and /case-studies/. — live curl
- https://trionova.in/index.php → 200 and https://trionova.in/index.php?x=1 → 200 (duplicate of home). /index.php/software-development → 404. https://trionova.in/public/ → 200. — live curl
- Case: /Software-Development, /WEB-DEVELOPMENT, /web-development, /ai, /data-science and /support all → 404 (no case-normalizing redirect). — live curl
- Query variant /software-development?utm_source=x → 200 with canonical https://trionova.in/software-development, because url()->current() strips the query. — software.blade.php:48; live
- Canonical tags: all 38 swept live routes have one except /mobile-app-development-company-in-chennai, /zoho-books and /scriberry, which have none. Most use `{{ url()->current() }}`. The case-study views hard-code absolute canonicals (e.g. `https://trionova.in/case-studies/ride-yellow`). The home canonical is "https://trionova.in" with no slash, which is equivalent. — live sweep; grep of resources/views
- Duplicate routes: routes/web.php gives `->name('mobile-app')` to 8 different routes (lines 18-24 and 63). Two distinct Chennai mobile-app URLs serve different views targeting the same keyword. — routes/web.php
- Google: add a self-referential canonical, use absolute URLs, link internally to the canonical, and do not send mixed canonical signals. — [Google consolidate duplicate URLs](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls)

### Inferences
- A hard-coded base (config('app.url') plus the route path) for canonicals, plus fixing the trailing-slash rule so it does not see the rewritten /public/ path, would close the leak. This is the most important single fix; implementation is outside this read-only audit.

### Gaps
- Whether Google has indexed any /public/ or /index.php URLs is unknown without GSC.

## Sitemap and robots.txt

### Takeaway
robots.txt is permissive and references the sitemap. The sitemap includes both target pages at their canonical URLs, but 88 of 120 entries redirect, lastmod values are stale or manual, and it does not include several live indexable pages.

### Cited Findings
- Live robots.txt: `User-agent: * / Allow: / / Sitemap: https://trionova.in/sitemap.xml`. In HEAD the file also had `Disallow: /privacypolicy`, `/termsandconditions` and `/copy-rights`. These were removed in the working copy and the removal is already live. Previously those pages were disallowed yet listed in the sitemap, a conflict now resolved. — https://trionova.in/robots.txt; `git show HEAD:public/robots.txt`
- The sitemap has https://trionova.in/software-development and https://trionova.in/Web-Development (exact case, matching their canonicals). Count went from 108 at HEAD to 120 in the working copy (added /case-studies and 11 case-study URLs). — public/sitemap.xml
- 88 of 89 /blogs/ URLs return 301 (full list captured in curl sweep; e.g. `/blogs/software-development/what-does-custom-software-development-include-in-2026/` → `/blogs/software-development/what-custom-software-development-includes-2026/`). All 31 non-blog URLs return 200. — live curl sweep
- The sitemap omits live 200 indexable pages: /business-solution, /Engineering, /DigitalPrograming, /services, /flutter-app-development-company-in-canada, /mobile-app-development-company-in-chennai, /scriberry, /zoho-books, /tech-AI, /just-build-it, tech-school course pages, and /thank-you. The 500-error city pages are not listed. — comparison of routes/web.php vs public/sitemap.xml
- A hand-maintained static sitemap duplicates WordPress's own blog sitemap (WordPress 7.0.8 with Site Kit is live at /blogs/). Google reads lastmod only when "consistently and verifiably accurate". — [Google build sitemap](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap); /blogs/ HTML generator meta

### Inferences
- Replacing the blog block with a reference to the WordPress sitemap index (e.g. /blogs/wp-sitemap.xml or the SEO plugin's index) would stop the redirecting entries. Confirming which plugin generates the blog sitemap was not done.

### Gaps
- No check was made of whether a WordPress sitemap (e.g. /blogs/sitemap_index.xml) exists or is submitted in GSC.

## Thin, doorway and near-duplicate pages

### Takeaway
The site has a pattern of geo-variant service pages: Chennai mobile-app ×2, Canada Flutter, six now-broken city pages, plus many "Top 10 companies in <city>" blog listicles. This matches Google's doorway and scaled-content definitions and can depress site-wide quality, including the two target pages.

### Cited Findings
- Doorway abuse includes "pages targeted at specific regions or cities that funnel users to one page" and "substantially similar pages that are closer to search results than a clearly defined, browseable hierarchy". Scaled content abuse is "many pages are generated for the primary purpose of manipulating search rankings". — [Google spam policies](https://developers.google.com/search/docs/essentials/spam-policies)
- /flutter-app-development-company-in-canada vs /flutter-app-development-company-in-chennai: 324 shared distinct text lines out of 450 on the Canada page (about 72%). /mobile-app-company-in-chennai vs /mobile-app-development-company-in-chennai: 75 shared of 292 (different templates, same intent and title). — live HTML diff (lines >40 chars)
- Six city routes (Dubai, UAE, Tamil Nadu, Coimbatore, Salem, Erode) return 500 because their views were deleted but the routes and controller methods remain (routes/web.php:18-24; PagesController.php:39-61). just-build-it.blade.php:496-500 links to four of them. — live curl; files
- The sitemap contains about 40 "Top 10 X companies in <city> <year>" blog URLs across Chennai, Bangalore, India, Canada, Toronto, Delhi, Mumbai, Hyderabad, Ahmedabad and Coimbatore, for mobile, software, AI and Flutter. — public/sitemap.xml
- `/contact`, `/services` and `/scriberry` titles target "Toronto" while the content and NAP are Chennai. — live sweep

### Inferences
- Removing the six routes or returning 410 for them, merging the two Chennai mobile-app pages via 301, and either differentiating or noindexing the Canada Flutter clone would reduce doorway signals. The city listicles are covered more by content researchers, but they matter here because site-wide quality systems evaluate the whole host.

### Gaps
- No manual action or GSC "Security & Manual actions" data was available.

## Duplicate titles, meta and H1; hreflang

### Takeaway
The two target pages have unique titles, descriptions and a single H1. Site-wide, layout defaults cause misplaced titles, multiple H1s, a duplicate robots meta on home, no `lang` attribute, and repeated titles. No hreflang is used anywhere, which is fine given there is no language variant.

### Cited Findings
- /software-development: title "Software Development Company in Chennai | Trionova Innovations", 1 H1 "Software Development Company in Chennai", 16 H2. /Web-Development: title "Web Development Company in Chennai | Trionova Innovations", 1 H1 "Web Development Company in Chennai", 13 H2. — live HTML
- H1 counts elsewhere: home 5 (including "Let's get you set up." and "More than four million businesses around the world."), /flutter-app-development-company-in-chennai 4, and /contact, /consulting, /Support, /cloud-service, /products, /ui-ux-design, /seo-sem-company-in-chennai, /google-services and /flutter-…-canada 3 each. /tech-AI has 0. — live sweep
- `<html>` has no `lang` on app-layout pages (app.blade.php line 2). landing.blade.php has `lang="en"`. No `<meta charset>` in app.blade.php; each view adds it inside @section('meta') after the GTM script (byte 895 on software, under the 1024-byte limit). — files; live HTML
- Home emits `<meta name="robots">` twice: once from app.blade.php:8 and once from the view. — live home HTML
- Typos in titles: "Trionova Innovative" (/google-services), "Trionova Innovation" (/contact), "Chennai &amp; amp Coimbatore" double-escaped (/Fullstack-Developer-Training-Placement). — live sweep
- No hreflang tags were found on swept pages. og:locale is en_US on an India-targeted site. — live HTML

### Inferences
- The body-placed `<title>` (Q1, issue 2) is the main site-wide head defect. Moving the title into app.blade.php `<head>` fixes every page at once.

### Gaps
- None material.

## Performance and Core Web Vitals

### Takeaway
Every page ships about 18-19 render-blocking stylesheets (around 2 MB raw CSS, including a 1.08 MB main stylesheet), duplicate Owl Carousel CSS, three font requests, synchronous jQuery and Owl Carousel, GTM loaded 2-3 times, and large autoplay videos. Compression and long-term caching are configured correctly. Lab and field metrics could not be fetched.

### Cited Findings
- Stylesheets in `<head>` on /software-development (18) and /Web-Development (19): mobile.css, (flutter-canada.css 44 KB on Web-Development only), Bootstrap 5.3.0 CDN, icon.min.css, Font Awesome 6.5.1 all.min.css, style.min.css (1,081,457 B; 230,082 B brotli), responsive.min.css (328,935 B), vendors.min.css (378,988 B), new.css loaded twice (with and without ?v=1.0.1), flutter.css, chatbot.css, two Google Fonts requests (Lily Script One requested twice), animate.css (74,602 B), owl.carousel.css (local) plus owl.carousel.min.css (CDN) duplicated, owl.theme.default.min.css, and aos.css. Source is app.blade.php lines 20-60 plus each view's meta section. — live HTML; `curl -I` sizes
- Scripts: jquery-3.6.0 and owl.carousel 2.3.4 load without async/defer (app.blade.php:92-93). main.bundle.js is 623,854 B (174 KB br) with defer. Bootstrap bundle and AOS are deferred. GSAP 3.12.5 is loaded synchronously on all non-thank-you pages for the seasonal event popup (app.blade.php:309). /Web-Development also loads swiper@10 synchronously. Home loads Swiper 8.4.5 twice plus a relative `./script.js` that returns 404. — live HTML; curl https://trionova.in/script.js → 404
- Tag duplication: GTM-5JZ9G2GT appears 3 times per page (view meta section, partials/footer.blade.php lines 8-22, plus noscript), and gtag G-244KHB99SM 2-4 times. 40 blade files contain the GTM ID. — live HTML; grep
- Media: /software-development references images/mobile-app/Untitled-design.mp4 (7,419,554 B) and images/logo-animation4.webm (1,124,382 B, site-wide). Home uses trio-vdo.webm (1.62 MB), trio-mob.webm (426 KB) and We-bring-our-vision.mp4 (1.39 MB). The local working copy deleted trio-vdo.mp4 and trio-mob.mp4, but the live site uses the .webm versions. — `curl -I`; git status
- Images: /software-development has 152 `<img>`, 16 with loading="lazy", 138 without width/height attributes (CLS risk), 29 without alt. /Web-Development has 72 img, 2 lazy, 72 without width, 35 without alt. — live HTML
- HTML size: /software-development is 285 KB raw (51.6 KB brotli) and /Web-Development 168 KB. TTFB/total around 2.0 s from this client. — curl timing
- Compression: brotli is active. Static assets get `Cache-Control: public, max-age=31536000, immutable`. — `curl -I` (css/style.min.css)
- The preloader is disabled (app.blade.php:76 commented out). reCAPTCHA is lazy-loaded on form visibility (app.blade.php:101-148). HubSpot forms embed (js-na2.hsforms.net) appears on about, contact and case-study. — files
- Core Web Vitals thresholds and definitions — [web.dev Web Vitals](https://web.dev/articles/vitals) (not re-fetched this session)

### Inferences
- With roughly 2 MB of render-blocking CSS and synchronous jQuery, Owl and GSAP, mobile LCP on both service pages is likely poor. This is inferred, not measured. Removing duplicate Owl/new.css/font requests, deferring jQuery, Owl and GSAP, purging style.min.css, and lazy-loading or poster-izing the 7.4 MB video are the biggest levers.

### Gaps
- PSI API returned 429 RESOURCE_EXHAUSTED for both URLs, so no LCP/CLS/INP/TBT values or opportunity list. Re-run with an API key: `https://www.googleapis.com/pagespeedonline/v5/runPagespeed?url=https%3A%2F%2Ftrionova.in%2Fsoftware-development&strategy=mobile&key=...`.
- CrUX field data not checked.

## Mobile-friendliness and JS-rendered content

### Takeaway
Content of both service pages is server-rendered (Blade), so there is no JS-rendering dependency for indexing. Mobile risk comes from weight and layout shift, not rendering.

### Cited Findings
- About 3,700 visible words on /software-development and about 2,000 on /Web-Development are present in the raw server HTML (H1/H2 present without JS). — live HTML word count
- Duplicate viewport meta: app.blade.php:5 plus the view meta section (software.blade.php line 27). It is harmless but redundant. — files
- Many elements use AOS/WOW animation classes (e.g. `class="title wow fadeinup"` on the software H1, software.blade.php:285). If CSS hides them until JS runs, the LCP element may paint late. — file
- Nav "Services" dropdown is `href="javascript:void(0);"` (8 per page). The service links themselves are real `<a href>` in the HTML, so they are crawlable. — live HTML

### Inferences
- A hero H1 animated with wow/fadeInUp can delay LCP on mobile. Worth verifying in a PSI trace.

### Gaps
- No rendered mobile screenshot or Lighthouse mobile audit (PSI quota).

## Structured data and NAP consistency

### Takeaway
Main-site schema consistently uses "Trionova Innovations". The legal/social entities and some titles use "Trionova Technologies" or "Trionova". Address markup differs between pages, and /Web-Development carries a self-serving AggregateRating that is ineligible and risky.

### Cited Findings
- /software-development: Service plus LocalBusiness "Trionova Innovations", telephone +91-9442132694, two PostalAddress entries (streetAddress "128, 2nd Floor", Chromepet 600044; "VISTAS, East Coast Road, Thiruvalluvar Nagar", Thiruvanmiyur 600041). Also FAQPage and BreadcrumbList. — software.blade.php ~lines 73-120; live
- Home: organization with streetAddress "128, 2nd Floor, Second Street, Shanthi Nagar, Chromepet", telephone +919442132694, one name entry "Trionova Innovations " with a trailing space. — live home HTML
- /Web-Development: Service (provider "Trionova Innovations", no telephone or address) plus SoftwareApplication "Web Application Development" with `aggregateRating 4.7 / reviewCount 110`, with no visible review source. Google: when the entity "controls the reviews about itself", pages using LocalBusiness/Organization markup "are ineligible for star review feature". Self-serving ratings on a SoftwareApplication that is really a service is a misrepresentation risk. — web-development.blade.php ~lines 44-75; [Google review snippet guidelines](https://developers.google.com/search/docs/appearance/structured-data/review-snippet)
- Phones on service pages: +91 94421 32694, +91 75500 11695 and +91 75500 11694 (three numbers in visible text and links). — live HTML
- Name variants: social links in partials/footer.blade.php:51-54 point to facebook.com/trionovatechnologies, linkedin "trionova-technologies-private-limited" and instagram "trionova_technologies". WordPress /blogs/ Organization schema name is "Trionova" (@id https://trionova.in/blogs/#organization). Blog posts mention "Trionova Technologies Pvt Ltd". Third-party listings (Design Nominees, Product Hunt) use "Trionova Technologies" / "Trionova Technology". — files; live /blogs/ HTML; [Design Nominees](https://www.designnominees.com/sites/trionova-technologies); [Product Hunt](https://www.producthunt.com/products/trionova-technology/launches)
- FAQPage is present on most service pages. Google limited FAQ rich results to authoritative government/health sites in Aug 2023, so it gives no SERP benefit. — [Google Search Central blog, Aug 2023](https://developers.google.com/search/blog/2023/08/howto-faq-changes) (from prior knowledge; not re-fetched)

### Inferences
- A single Organization/LocalBusiness `@id` (e.g. https://trionova.in/#organization) with one canonical name, the GBP-matching address and phone, `sameAs` to the social profiles, and a legalName of "Trionova Technologies Pvt Ltd" would reconcile the variants. Remove the AggregateRating.

### Gaps
- The Google Business Profile listing name, address and phone were not verified, so NAP match with GBP is unconfirmed.

## Internal linking architecture

### Takeaway
Both target pages get site-wide links from the header mega-menu (desktop plus off-canvas mobile) and the footer, with exact-match anchors, about 3 links per page. Contextual in-content links come from the home, about and services pages only. Blog posts link to them only via WordPress nav and footer. Nav links to /blogs, /case-studies and four city pages generate redirects or errors.

### Cited Findings
- Header: /software-development at partials/header.blade.php:43 (desktop) and :173 (off-canvas). /Web-Development at :113 and :223. Footer: footer.blade.php:81 "Software Development" and :103 "Web Development". Case-study header and footer have the equivalents. — files
- Contextual links: home.blade.php:966 (software) and :1224 (web). about.blade.php:183/191 (software) and :313/320 (web). services/services.blade.php:94/99/103 (software) and :301/306/310 (web, written `url('Web-Development')` without a leading slash, which still resolves). mobile-app-chennai.blade.php:763/787. — files
- Live link counts to each target per page: 3 (header ×2 plus footer) on almost every page; 4 on home; 5 on about; 6 on /services; 0 on /just-build-it (landing layout); 1 on /mobile-app-development-company-in-chennai. — live sweep
- WordPress /blogs/ links to https://trionova.in/software-development and /Web-Development (2 each, nav/footer). — live /blogs/ HTML
- Broken or redirecting internal links: footer `{{ url('/blogs/') }}` renders "https://trionova.in/blogs", which redirects 301 to /blogs/ (footer.blade.php:64). Header uses the absolute https://trionova.in/blogs/ (200). /case-studies is now live with 200 (no longer broken). just-build-it.blade.php:496-500 links to 500-error city pages. Any trailing-slash internal link would redirect to /public/ (none found in Blade, but possible from WordPress/Elementor content). — files; live
- Google: "link to the canonical URL rather than a duplicate URL". — [Google consolidate duplicate URLs](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls)

### Inferences
- Navigation equity is adequate. The gap is topical internal links from the many software- and web-development blog posts (about 25 in the sitemap) to the two service pages with descriptive anchors. Checking the blog post bodies is within the content researcher's scope.

### Gaps
- Blog post body links were not crawled individually.

## HTTP status, security headers, redirects and error pages

### Takeaway
Real 404s return 404 (no soft-404s on the Laravel side). Six routed URLs return 500. Security headers are minimal. Redirect chains exist for http+www and for every blog sitemap URL.

### Cited Findings
- /this-page-does-not-exist-xyz → 404 with title "Not Found" (Laravel default, 6.6 KB, no navigation back into the site). — live
- Six city routes → 500 "Server Error". — live
- /thank-you → 200, indexable, title "Top Software Development & IT Consulting in Toronto…". — live
- Headers on /software-development: `X-Powered-By: PHP/8.3.36`, `Cache-Control: no-cache, private`, `Content-Security-Policy: upgrade-insecure-requests`, LiteSpeed/Hostinger, HTTP/3 advertised. No Strict-Transport-Security, X-Content-Type-Options, Referrer-Policy or X-Frame-Options. Sets XSRF-TOKEN and laravel_session cookies on anonymous GET. — `curl -I`
- Repository hygiene, visible only because the web root equals the project root with a rewrite to public/: the root contains error_log, __MACOSX, demos, python, vino, vinoth.r, reports and others. The root .htaccess rewrites everything to public/, so these are not served directly. This was not probed further. — directory listing of D:/Applications/Laragon/www/trionovaLive_update
- Google treats persistent 5xx as a signal to slow crawling, and URLs returning 5xx can be dropped. — [Google: HTTP status codes and network errors](https://developers.google.com/search/docs/crawling-indexing/http-network-errors) (from prior knowledge; not re-fetched)

### Inferences
- A custom 404 page with navigation, plus 410 or 301 for the six dead city routes, would recover crawl budget and user paths.

### Gaps
- No probing of sensitive files (e.g. .env) was done, by design. Server-level config (Hostinger docroot) was not inspectable.

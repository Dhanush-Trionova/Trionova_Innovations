# On-page SEO audit: Web Development service page (https://trionova.in/Web-Development)

Scope and method. Sources: local files under D:/Applications/Laragon/www/trionovaLive_update (read-only), `git show HEAD:` and `git diff`, and live HTML fetched with curl on 2026-10-29 (browser UA; 168,409 bytes). Line numbers ("L") refer to the local working copy unless marked "live L" (line in the served HTML) or "HEAD L".
- View: `resources/views/services/Digital-Marketing/web-development.blade.php` (1,773 lines)
- Route: `routes/web.php` L40 `Route::get('/Web-Development', [PagesController::class, 'webDevelopment']);`
- Controller: `app/Http/Controllers/PagesController.php` L121-122 `return view('services.Digital-Marketing.web-development');`
- Layout: `resources/views/layouts/app.blade.php` (yields `meta` in `<head>` at L6; includes `partials.header` in `<body>` at L82)
- Google documentation URLs below come from prior knowledge of Search Central. They were not re-fetched in this session (I kept to the tool budget), so the report writer should treat them as standard references, not as quotes checked today.

## 1. URL, duplicates, canonical, robots, indexability

### Takeaway
The page is indexable and self-canonicalizes, but the `/Web-Development/` trailing-slash redirect is broken: it 301s to `https://trionova.in/public/Web-Development`, which returns 200 and canonicalizes to itself. That makes a live duplicate URL. The lowercase variant returns 404, and the mixed-case URL does not match the lowercase-hyphen pattern used by the sibling service pages.

### Cited Findings
- `https://trionova.in/Web-Development` returns 200 (LiteSpeed/Hostinger, `Cache-Control: no-cache, private`) — [live](https://trionova.in/Web-Development)
- `https://trionova.in/web-development` (lowercase) returns **404**. Laravel routes are case-sensitive, so the lowercase URL does not create duplicate content, but any link or backlink in lowercase is dead. `resources/views/services/just-build-it.blade.php` L477 links to `href="/web-development"`, an internal link to a 404 — [live](https://trionova.in/web-development)
- `https://trionova.in/Web-Development/` returns **301 to `https://trionova.in/public/Web-Development`**. That URL returns **200** and emits `<link rel="canonical" href="https://trionova.in/public/Web-Development" />` and `og:url` of the same. The cause is `public/.htaccess` L95-97 (strip trailing slash with `RewriteRule ^ %1 [L,R=301]`), which on this host prepends the `/public` docroot path. The canonical tag is `{{ url()->current() }}` (L33), so it echoes whatever URL was requested and never consolidates — [live](https://trionova.in/Web-Development/)
- `https://trionova.in/Web-Development?utm=x` returns 200, with canonical `https://trionova.in/Web-Development`. Query strings are handled correctly because `url()->current()` drops the query — [live](https://trionova.in/Web-Development?utm=x)
- www to non-www and http to https both 301 correctly to `https://trionova.in/Web-Development` (`.htaccess` L79-80) — [live](http://trionova.in/Web-Development)
- Robots meta comes from the layout (`app.blade.php` L8): `index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1`. There is no noindex. `public/robots.txt` is `Allow: /` — local files
- The sitemap lists the page at `public/sitemap.xml` L139 with priority 0.9 and no `<lastmod>`. Other entries do have lastmod, e.g. L181 `2026-03-27` — local file
- A request with a spoofed Googlebot smartphone UA got **403 Forbidden** (787 bytes). This is most likely LiteSpeed/Hostinger bot protection blocking fake Googlebots from non-Google IPs. The page is indexed, so real Googlebot is presumably allowed. Verify in Search Console URL Inspection — [Google: verifying Googlebot](https://developers.google.com/search/docs/crawling-indexing/verifying-googlebot)
- Google treats URLs as case-sensitive and recommends simple, consistent URL structures. It consolidates duplicates using canonicals and redirects, and a self-referencing canonical on a duplicate weakens that signal — [URL structure](https://developers.google.com/search/docs/crawling-indexing/url-structure); [Consolidate duplicate URLs](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls)

### Inferences
- **HIGH**: the `/public/Web-Development` duplicate is self-canonical and reachable from any trailing-slash link. If Google has discovered it, signals may be split. The same bug probably affects every route on the site. Fix the `.htaccess` redirect and hardcode the canonical to `https://trionova.in/Web-Development`.
- **LOW-MEDIUM**: the URL is mixed-case and generic (`/Web-Development`), while siblings use keyword slugs (`/seo-sem-company-in-chennai`, `/mobile-app-company-in-chennai`). Changing the URL costs more than it gains while the page is indexed. Recommend keeping it, or at most adding a 301 from lowercase to the canonical URL to catch lowercase backlinks.

### Gaps
- Whether Google has indexed `/public/...` URLs (needs a `site:` search or GSC). The real Googlebot response is not verifiable from here.

## 2. Title, meta description, OG/Twitter, and invalid `<title>` placement

### Takeaway
The title text is well targeted, but **the `<title>` element is emitted inside `<body>`** (inside `<header>`), not in `<head>`. The `<head>` has no title at all. The meta description and OG/Twitter tags are fine and unique.

### Cited Findings
- `@section('title', 'Web Development Company in Chennai | Trionova Innovations')` (L2; 57 chars). The live title is identical — local and [live](https://trionova.in/Web-Development)
- The layout never yields `title` in `<head>` (`app.blade.php` L1-71 contain no `<title>`). The title comes from `resources/views/partials/header.blade.php` L6 `<title>@yield('title')</title>`, inside `<header class="main-header">`, and the header is included in `<body>` (`app.blade.php` L82). In the live HTML, `</head>` is at live L205 and `<title>` is at **live L834**, inside the body. This is site-wide, because every page uses this header partial — local + live
- Google says title links are generated mainly from the `<title>` element, which belongs in `<head>`. Browsers' HTML parsers keep a body `<title>` in the body. Google may still read it, but this is invalid markup and increases the chance that Google rewrites the title from H1/anchors — [Title links](https://developers.google.com/search/docs/appearance/title-link)
- Meta description (L15-16, 197 chars): "Looking for a Web Development Company in Chennai? Trionova Innovations builds responsive, SEO-friendly, and scalable websites..." It contains the keyword and is unique, but will be truncated at about 155-160 chars — local
- OG/Twitter (L17-42): title, description, image `images/web-development/Website-Development-Company-in-Chennai.webp`, `og:url`/`twitter:url` = `url()->current()`. Live values resolve to `https://trionova.in/Web-Development` — live L20-45
- In HEAD (git) the title was "Best Web Development Company in Chennai, India | Trionova", and og:title was a copy-pasted "Trionova Technology | Best Software Development Company | Top Software Developers" (`git diff HEAD`). Both are fixed in the working copy and on live
- Minor head issues: `<meta charset="utf-8">` sits after GTM script (live L16), and the spec wants it in the first 1024 bytes. There are two viewport metas (layout L5 + view L14). The view file starts with a UTF-8 BOM (bytes `EF BB BF` at offset 0 of the live response), followed by `<!-- Font -->` before `<!DOCTYPE html>`. That comment comes from view L145, which sits outside any section. Favicon is declared twice with different paths (view L25 `images/favicon.png`, layout L10 `images/trionova/favicon.png`) — live HTML

### Inferences
- **HIGH (site-wide)**: move `<title>` into `<head>`, e.g. `<title>@yield('title')</title>` in app.blade.php. This is a cheap, sitewide fix to a structural defect. It probably does not cause the ranking stagnation on its own, since Google is lenient, but it is a clear blocker to clean signals.
- **LOW**: shorten the meta description to 155 chars or fewer, and remove the duplicate viewport and the BOM.

### Gaps
- What title Google actually shows in SERPs (needs a `site:trionova.in/Web-Development` check).

## 3. Heading structure

### Takeaway
There is one clean H1 on live, but the hierarchy is noisy. Six H6s from the nav come before the H1. FAQ questions are H5s, and the popup and boilerplate add unrelated H2s ("More than four million businesses around the world."). The keyword appears in the H1 and in one H2.

### Cited Findings
- Live H1 (live L1088): "Web Development Company in Chennai". The local H1 (L163) is "**Custom** Web Development Company in Chennai", and the HEAD H1 (HEAD L160) is "**Best** Web Development Company in Chennai". So the live H1 matches neither the local copy nor git HEAD — live/local/git
- In HEAD, `<h1>Let's get you set up.</h1>` (HEAD L1482) and `<h1>More than four million businesses around the world.</h1>` (HEAD L1489) made three H1s. Live and local now use H2 for these (local L1467, L1474) — git
- Live heading order (comments stripped): H6×6 nav ("Business Solutions/Engineering/Digital Marketing", twice for desktop and mobile) → H1 → H2 "Web Application Development Services" → H2 "Web Development Solutions We Provide" (H3 ×6: Web Application Development, API Development & Integration, Data Security, CMS Development, Testing & Quality Assurance, E-commerce Development) → H2 "What Sets Us Apart" (H5×3) → H3 "Serving businesses across multiple industries." → H2 "Why Choose Us as Your Website Development Company in Chennai?" (H3×6) → H2 "Web Development Process Highlights" → H3 "Website Development Cost in Chennai" → H5 "FAQ" → H2 "Do You Have Any Questions?" (10 FAQ questions as **H5**) → H3 "Website Development Company Charges in Chennai" → H3 "How we can help you?" → H2 "Let's get you set up." → H2 "More than four million businesses around the world." → H5 "Start your business" → H2 "Service Details and Costing in Chennai" → H2 "Industry-Wise Costing & Timelines" → H4 "Key Features Influencing Website Development Cost" → H6 → H4 "Contact us" — live HTML
- About 30% of the body HTML (by grep counts) is inside HTML/Blade comments (e.g., L227-254, L420-612 old H3/paragraph variants). Google ignores comments, so this has no SEO effect, but it shows the copy has been rewritten several times — local

### Inferences
- **LOW-MEDIUM**: heading levels are not a strong ranking factor. The weak part is the content: there are no H2/H3 sections for technologies, WordPress/Laravel/React, eCommerce platforms, portfolio, or Chennai-specific signals. Also, "More than four million businesses around the world" is an unsupported, irrelevant claim (see section 7).

### Gaps
- None material.

## 4. Content depth, boilerplate, topical coverage

### Takeaway
About 1,650 words are visible in the main area, but most of it is generic, short-card copy. Roughly 40% is form/popup or pricing-table text, and much of it is shared site-wide boilerplate. There is no portfolio, no case studies linked from the page, no named tech-stack sections, no Chennai-specific proof, and no author/team. The copy does not show first-hand expertise.

### Cited Findings
- Visible words from the banner to the footer on live: **~1,661** (1,867 including nav/footer). This includes two duplicate contact forms, the "Service Details and Costing" popup tables (local L1600-1772), and the "Let's get you set up" block — live HTML text extraction
- Service cards are 1-2 sentences each, e.g., "We develop secure and scalable e-commerce platforms that help businesses establish and grow their digital presence in competitive markets." — live
- Process section uses dated/odd copy: "Our team builds an online community for timely interactions & adopts pathological empathy." and "We assure 100% accessibility from different platforms impeccably." — live (local ~L970-990)
- "Why Choose Us" items are fragments of 5-10 words, e.g. "SEO & Performance Focus — Optimized websites for ranking and faster loading speed" — live
- Tech stack is mentioned only in passing: "React.js, Angular, Next.js, PHP, Node.js, and WordPress" (cost CTA), plus one FAQ ("HTML, CSS, JavaScript, React, Angular ... Node.js, Django, and Laravel ... MySQL, PostgreSQL, and MongoDB") — live
- Pricing is in a click-to-open popup and is internally inconsistent. The service table says "Static Website (5 Pages) Rs 25,000", but the industry table says "Corporate & Portfolio Websites — Basic Website Cost (Approx) Rs 1,50,000" and "E-commerce & Retail Websites Rs 2,50,000 / Rs 8,00,000 / 3 – 6 Months" — live
- Boilerplate shared across pages: the "Let's get you set up." + "More than four million businesses around the world." block appears in 24 views (home, about, contact, privacy, terms, thank-you, and every service page including software.blade.php and ui-ux.blade.php). The "Service Details and Costing" popup pattern appears on 5 service pages (mobile-app, software, seo-sem, web-development, mobile-app-dubai). `@include('common.industry')` (L731) is shared with home, mobile-app, seo-sem, ui-ux, mobile-app-dubai — grep across `resources/views`
- Content unique to this page: the process copy ("It all starts with asking the right questions", "We detest bugs, too!", "A relationship beyond the finish line"), the 10 FAQs, and "What Sets Us Apart". These strings appear only in web-development.blade.php — grep
- The client-logo slider (28 `sponsor-card` imgs, no alt) is under the "four million businesses" heading, and no client names or projects are tied to web development — live
- Google's helpful-content guidance asks whether content provides "original information, reporting, research, or analysis", "substantial, complete or comprehensive description of the topic", and evidence of first-hand expertise — [Creating helpful content](https://developers.google.com/search/docs/fundamentals/creating-helpful-content)

### Inferences
- **HIGH**: the content is thin and generic for a competitive commercial query like "web development company in Chennai", where the ranking pages typically show portfolios, case studies, tech pages, and reviews. This is probably the main on-page reason the page is indexed but not climbing.
- Missing topics: WordPress/Shopify/WooCommerce/Laravel/React specifics, portfolio of websites built (live URLs, screenshots), linked case studies (the site has 11 case studies under `/case-studies/*`, e.g. dots-fashion, nova-cosmetics, which are eCommerce, but none are linked from this page), team or author, Chennai office/NAP in the body, timelines per package in visible text, and comparisons (website vs web app is covered in one FAQ only).

### Gaps
- No competitor SERP comparison was done (out of this page-scoped brief).

## 5. Keyword cannibalization

### Takeaway
There is a **direct exact-match competitor on the same domain**: a blog post titled "Web Development Company in Chennai | Trusted Experts" at `/blogs/website-development/web-development-company-chennai/`, plus at least one more "web development services in Chennai" post. The sitemap still lists the old blog URLs, which now 301.

### Cited Findings
- Old sitemap URL `https://trionova.in/blogs/website-development-company/best-web-development-company-in-chennai-trusted-by-businesses-for-quality-innovation/` 301s to `https://trionova.in/blogs/website-development/web-development-company-chennai/`. That page's `<title>` is "**Web Development Company in Chennai | Trusted Experts**", and its canonical is self. It links back to the service page with the anchor "Website Development" — [live](https://trionova.in/blogs/website-development/web-development-company-chennai/)
- `.../professional-web-development-services-in-chennai-empowering-brands-with-scalable-solutions/` 301s to `https://trionova.in/blogs/website-development/web-development-services-chennai/` — [live](https://trionova.in/blogs/website-development/web-development-services-chennai/)
- `public/sitemap.xml` L292, L298, L356, L362, L368, L542 still list the pre-redirect `/blogs/website-development-company/...` URLs, so the sitemap points Google at redirects — local file
- `/software-development` live title "Software Development Company in Chennai | Trionova Innovations" (H1 "Software Development Company in Chennai"). It uses "web application" 7 times and "web development" twice, which is a low cannibalization risk. The home title is "Trionova Innovations | Top Tech Consulting Company", no conflict. `/services` has the copy-pasted title "Top Software Development & IT Consulting in Toronto | Trionova Innovations" (wrong city), a separate issue — live fetches
- The WordPress `blogs/` directory is deleted in the local working copy (git status shows `D blogs/...`), but the blog is live — git status + live

### Inferences
- **HIGH**: the blog post competes for the exact head term with an exact-match title. Google may alternate between the two URLs or prefer the blog. Re-target the blog titles to informational intent (e.g., "How to choose a web development company in Chennai"), and add a prominent contextual link with keyword anchor text to `/Web-Development`. Regenerate the sitemap with the final URLs.

### Gaps
- Which URL Google actually ranks for "web development company in Chennai" (needs GSC Performance > Queries by page).

## 6. Structured data (JSON-LD)

### Takeaway
All three JSON-LD blocks parse, but two contain policy problems: a self-serving `AggregateRating` (4.7/110) on a `SoftwareApplication` that is not a real app, which is also copy-pasted on five other pages, and `FAQPage` markup whose questions do not match the visible FAQs.

### Cited Findings
- Block 1 (L44-80) `@graph`: `Service` "Web Development Company in Chennai" (provider Organization "Trionova Innovations", areaServed Place "Chennai"), and `SoftwareApplication` "Web Application Development" with `offers` (only `availability`, no `price`) and `aggregateRating {"ratingValue":"4.7","reviewCount":"110"}` — local + live L49-85
- The identical `"ratingValue":"4.7","reviewCount":"110"` appears in flutter-canada (L75-76), flutter (L78-79), mobile-app (L106-107, plus a second "4.9"/"310" at L526-528), and ui-ux (L98-99). No visible reviews on the page back this up — grep
- Google: review snippets for `LocalBusiness`/`Organization` where the entity reviews itself ("self-serving") are not eligible. Ratings must reflect reviews visible on the page. `SoftwareApplication` rich results require `offers.price` and either rating or review. Misleading markup can lead to a manual action for spammy structured data — [Review snippet](https://developers.google.com/search/docs/appearance/structured-data/review-snippet); [Making review rich results more helpful (2019)](https://developers.google.com/search/blog/2019/09/making-review-rich-results-more-helpful); [Software app](https://developers.google.com/search/docs/appearance/structured-data/software-app); [General structured data guidelines](https://developers.google.com/search/docs/appearance/structured-data/sd-policies)
- Block 2 (L82-121) `FAQPage` has 4 questions ("What services are included in web development?", "How much does web development cost in Chennai?", "Do you build responsive websites?", "Do you provide website maintenance and support?"). **None match the 10 visible FAQ questions verbatim**, e.g. the visible "What is web development, and how does it benefit my business?" Google's guidelines require marked-up content to be visible on the page — local + live
- Since Aug 2023, Google shows FAQ rich results only for well-known, authoritative government and health sites. The markup will not earn rich results here — [Changes to HowTo and FAQ rich results](https://developers.google.com/search/blog/2023/08/howto-faq-changes)
- Block 3 (L123-141) `BreadcrumbList` Home > Web Development (`https://trionova.in/Web-Development`) is valid. There is no visible breadcrumb on the page — local
- HEAD had a brand mismatch ("Trionova Technology" in Service description and provider name). This is fixed in local and live ("Trionova Innovations"). The page has no `Organization`/`LocalBusiness` with address or telephone — git diff + live

### Inferences
- **MEDIUM-HIGH**: the fake and duplicated `aggregateRating` is the most risky item. It is not a direct ranking factor, but it is a manual-action risk and a trust negative. Remove it, or replace it with real third-party reviews shown on the page. Change `SoftwareApplication` to `Service`/`ProfessionalService`.
- **LOW-MEDIUM**: make the FAQPage markup match the visible FAQs exactly, or drop it, since it gives no rich-result upside.

### Gaps
- Rich Results Test and GSC Enhancements reports not checked (no access).

## 7. Images, LCP, performance-related on-page factors

### Takeaway
Most images on live lack alt text (35 of 72). Many alts are generic ("shape", "Shape"), and icons are PNG. The local working copy adds `loading="lazy"` to the hero banner image, which would hurt LCP if deployed.

### Cited Findings
- Live: 72 `<img>`; 35 without `alt`, 9 with generic alt ("shape"/"Shape"/"Logo"), only 2 with `loading="lazy"` — live HTML
- Local: 85 `loading="lazy"` attributes (HEAD had 0). This includes the **hero/LCP image** at L188: `<img src="{{ asset('images/web-development/Banner-Website.webp') }}" alt="Web development services banner" loading="lazy" decoding="async">`. There is no `fetchpriority`/preload — local + git diff
- Images missing alt in local: process icons L882-973 (e.g., `apple-touch-icon-114x114.png`, `all-starts.png`, `Designed.png`, `Built.png`, `bugs.png`, `relationship.png`), and client logos (local L1483-1566, 28 imgs). Service icons are PNG (`Services/Web-Application.png` etc., L412-596) — local
- Heavy head: Bootstrap CDN, Font Awesome 6.5.1, the site's own CSS (style, responsive, vendors, flutter, new, chatbot, animate, owl ×3, AOS), two Google Fonts requests, and the page-specific `mobile.css` and `flutter-canada.css` (L28-29, CSS from other pages loaded here). Swiper is loaded from `cdn.jsdelivr.net/npm/swiper@10` (local ~L1423) — local
- Lazy-loading the LCP image delays LCP. web.dev recommends not lazy-loading above-the-fold images — [web.dev: The performance effects of too much lazy loading](https://web.dev/articles/lcp-lazy-loading)
- Google uses alt text together with computer vision and page content to understand images — [Google Images SEO best practices](https://developers.google.com/search/docs/appearance/google-images)

### Inferences
- **MEDIUM**: remove `loading="lazy"` from the hero before deploying the local changes, and add `fetchpriority="high"`. Add descriptive alt text to process icons and client logos, using client names.

### Gaps
- No Core Web Vitals / CrUX / PageSpeed data was collected (that needs PSI/GSC). Image byte sizes were not measured.

## 8. Internal links (to and from)

### Takeaway
The page gets sitewide nav and footer links with the anchor "Web Development". Contextual links are few: home, about, /services ("Website Development"), and the blog ("Website Development"). Several internal links are broken. Outbound contextual links from the page are almost all `#` placeholders.

### Cited Findings
- Links to the page: header mega-menu (`partials/header.blade.php` L113, L223), footer L103 "Web Development", case-study header/footer (L96, L216, L67), mobile-app-chennai L787, home L1224, about L313/L320, services.blade.php L301/L306/L310 ("Website Development"). Live counts of links to `/Web-Development`: home 4, /software-development 3, /services 6 — grep + live
- Broken links pointing at this topic: `flutter.blade.php` L714-914 has 12× `<a href="web-development.html">Read More</a>` (relative .html URL, resolves to a 404), `just-build-it.blade.php` L477 `/web-development` (404), and this page's own L663 `href="web-development.html"` (commented out) — grep
- Outbound from the page: the main CTAs are `href="#"` ("Get Started" L403, "E-commerce Development" H3 link L604, "View Detailed Pricing" L1018, "Cost Details" L1253). These are JS popups, and the only non-nav internal links are to /contact and /privacypolicy. There are no contextual links to /ui-ux-design, /seo-sem-company-in-chennai, /case-studies/*, or the web-dev blog cluster — live link extraction (86 links, 5 `#`)
- The blog post links up to the service page with the generic anchor "Website Development" and an image link — live blog

### Inferences
- **MEDIUM**: add contextual links from the web-dev blog posts and from relevant case studies, using descriptive anchors such as "web development company in Chennai". Fix the 13 broken `.html` and lowercase links. Link out from the page to case studies, UI/UX, and SEO.

### Gaps
- No external backlink data (outside on-page scope).

## 9. E-E-A-T, trust, NAP, and claims

### Takeaway
Trust signals are weak or contradictory. There are unverified claims ("100+ web solutions", "four million businesses"), a fake-looking rating in markup, no testimonials, portfolio, or team on the page, and Chennai NAP only in the footer, which lists two addresses and three phone numbers.

### Cited Findings
- Claims: "We have delivered over 100+ web solutions across diverse industries" (live, What Sets Us Apart), "More than four million businesses around the world." (shared block, local L1474), and "As the leading web development company" (process copy). None are substantiated — live
- Footer NAP (`partials/footer.blade.php` L140 "128, 2nd Floor, Second Street, Shanthi Nagar, Chromepet, Chennai – 600044"; L146 "VISTAS, East Coast Road, Thiruvalluvar Nagar, Thiruvanmiyur, Chennai – 600041"; phones L152-160 +91 94421 32694, +91 75500 11695, +91 75500 11694). There is no LocalBusiness schema with this NAP on the page — local
- Brand inconsistency in history: "Trionova Technology" (HEAD JSON-LD and copy) vs "Trionova Innovations". Google-services title (`google-services.blade.php` L2) says "Trionova Innovative". The contact page title says "...in Toronto" — grep
- There are no testimonials or reviews on the page. The "Why Choose" section with "Satisfied Clients" is commented out (L280-381, `{{-- ... --}}`) — local

### Inferences
- **MEDIUM**: add real testimonials (with names and companies, or embedded Google reviews), 3-6 portfolio items with links to `/case-studies/*`, team credentials, and a visible Chennai address block. Remove the "four million businesses" claim.

### Gaps
- Google Business Profile and review counts not checked.

## 10. Hidden, JS-rendered, and live vs local divergence

### Takeaway
The core content is server-rendered HTML, so there is no JS-rendering blocker. The pricing tables sit in a hidden popup. Live, git HEAD, and the local working copy are three different versions, so live is deployed outside git.

### Cited Findings
- Main copy, headings, and FAQ are present in the raw HTML. FAQ answers sit in accordions, and pricing tables sit in a modal opened by `.cta-btn`/`open-popup-link` (`href="#"`). Google indexes content in tabs and accordions; modal text in the DOM is crawlable but is weighted as secondary — live HTML
- Large commented-out blocks (HTML `<!-- -->` and Blade `{{-- --}}`): L227-254, L280-381 (whole Why Choose section), L661-725, L733-760 (industry icons, all `travel.png` with alts such as "health"/"finance"), L1315-1411 (Why Choose Us / mobile app images), L1428-1454 popup. HTML comments ship to the client and add bytes; Blade comments do not — local
- Divergence: live title/meta/JSON-LD equal local, but the live H1 is "Web Development Company in Chennai", while local L163 has "Custom ..." and HEAD L160 has "Best ...". Live has only 2 lazy images vs 85 locally. `git log --follow` shows only the initial commit `fb6423b` for this file, and `git diff --stat` shows 123+/166- lines uncommitted in the view, 155 lines in app.blade.php, and 19 in routes/web.php — git + live

### Inferences
- Before any fix, sync the repository with the deployed code. Otherwise, deploying the local copy will change the H1 and lazy-load the hero.

### Gaps
- The deployed source cannot be inspected directly.

## Ranking-blocker summary (severity)
1. HIGH: Thin, generic, partly boilerplate content with no portfolio, case studies, or tech depth for a competitive commercial query (section 4).
2. HIGH: Same-domain cannibalization by the blog post titled "Web Development Company in Chennai | Trusted Experts" (section 5).
3. HIGH (site-wide): `<title>` rendered in `<body>`; the head has no title (section 2).
4. HIGH (site-wide): the trailing-slash 301 to `/public/Web-Development` is served 200 with a self-canonical, creating a duplicate URL (section 1).
5. MEDIUM-HIGH: self-serving, duplicated `aggregateRating` on a misused `SoftwareApplication` type (section 6).
6. MEDIUM: weak E-E-A-T (unsubstantiated claims, no testimonials or portfolio, NAP only in the footer) (section 9).
7. MEDIUM: internal linking (generic anchors, 13 broken web-dev links, no contextual links out) (section 8).
8. MEDIUM: images (35 of 72 without alt) and a pending LCP regression (lazy hero in the local copy) (section 7).
9. LOW-MEDIUM: FAQPage schema does not match the visible FAQ; noisy heading hierarchy; stale sitemap with redirected URLs and no lastmod (sections 3, 5, 6).
10. LOW: mixed-case URL whose lowercase variant returns 404; meta description too long; BOM/charset order; duplicate viewport and favicon tags (sections 1, 2).

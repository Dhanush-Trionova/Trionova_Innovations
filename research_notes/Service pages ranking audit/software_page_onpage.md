# On-page SEO audit: Software Development service page (https://trionova.in/software-development)

Scope and method: I read the source files (route `routes/web.php:27` `Route::get('/software-development', [PagesController::class, 'software']);` → `PagesController.php:75-76` returns `view('services.Business Solutions.software')` → `resources/views/services/Business Solutions/software.blade.php` (3,040 lines), which `@extends('layouts.app')`, and that layout includes `partials/header` and `partials/footer`). On 2026-10-29 I fetched the live page with curl, saved it as `scratchpad/live/sw.html` (285,407 bytes), and parsed it with a Node script. Below, "SRC" means the local file plus line number and "LIVE" means the fetched HTML.

## 1. Does live match local, and is the URL clean? (indexing and canonicalization)

### Takeaway
The live page matches the **uncommitted working copy**, not git HEAD, so the latest SEO edits are deployed but have no history. The bigger finding is a **URL duplication leak**. `/software-development/` (with a trailing slash) redirects 301 to `/public/software-development`. That URL returns 200 and declares itself canonical, so a second indexable copy of the page exists, and the same pattern affects other pages.

### Cited Findings
- The live `<title>` is "Software Development Company in Chennai | Trionova Innovations" and the meta description starts "Partner with Trionova Innovations…". Both match the working copy. HEAD still has the title "Software Development Company in Chennai | Custom & Enterprise Solutions – Trionova", the description "Trionova is a leading software development company in Chennai…", and the author "Trionova Technology" (`git diff` on software.blade.php). The file's git history has one commit (`fb6423b Initial commit`). Changes not yet committed: software.blade.php (352 lines), layouts/app.blade.php (155), partials/header.blade.php (659), partials/footer.blade.php (109). — SRC `git diff --stat`
- HTTP checks run 2026-10-29 with a browser user agent (UA):
  - `https://trionova.in/software-development` → 200 (285 KB, TTFB about 0.84 s)
  - `https://trionova.in/software-development/` → **301 → `https://trionova.in/public/software-development`**
  - `https://trionova.in/public/software-development` → **200**, with `<link rel="canonical" href="https://trionova.in/public/software-development" />`
  - `https://www.trionova.in/...` → 301 → non-www (fine)
  - `http://` → 301 → https (fine)
  - `?x=1` → 200, canonical stays clean, because `url()->current()` drops the query string
  - The same leak exists on other pages: `/public/mobile-app-company-in-chennai` → 200 — LIVE curl
- The canonical tag is built per request as `<link rel="canonical" href="{{ url()->current() }}" />` (SRC line 48), as are `og:url` and `twitter:url` (lines 46-47). The canonical therefore repeats whatever path served the page, including `/public/...`, instead of being hard-coded. — SRC
- Google treats a rel=canonical as a strong but not absolute signal. Redirects and canonical tags that conflict or point to duplicates make it harder for Google to consolidate signals onto one URL. — [Google: Consolidate duplicate URLs](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls)
- `robots.txt` is `User-agent: * / Allow: /` plus a sitemap line. Live robots meta is `index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1` (layout `app.blade.php:8`). The sitemap lists `<loc>https://trionova.in/software-development</loc>` with priority 0.9 and **no `<lastmod>`**, while blog URLs do carry lastmod. — LIVE robots.txt, sitemap.xml
- A request with UA "Googlebot" or "Googlebot/2.1" got **HTTP 403**, while browser UAs got 200. This is probably a LiteSpeed or WAF rule against spoofed bots. Real Googlebot is checked by IP, so this test does not show whether real Googlebot is blocked. — LIVE curl; [Google: Verifying Googlebot](https://developers.google.com/search/docs/crawling-indexing/verifying-googlebot)

### Inferences
- **HIGH:** the `/public/` duplicate splits link equity, and Google may pick it as canonical. The root cause is probably the trailing-slash redirect rule in `public/.htaccess`, or a document root pointed at the project folder instead of `public/`. Check the GSC "Pages" report and the URL Inspection "Google-selected canonical" for `/public/` variants.
- **MEDIUM:** the page is indexed, so real Googlebot can reach it. Still, check in GSC (crawl stats and live test) that the WAF 403 is not hitting real Googlebot some of the time.
- **LOW:** a missing sitemap `lastmod` gives no recrawl hint after content changes.

### Gaps
- No GSC access, so I could not see the Google-selected canonical, coverage of `/public/` URLs, query or position data, or crawl stats.
- I could not test the page as real Googlebot.

## 2. Title, meta description, canonical, robots, Open Graph

### Takeaway
Head metadata is set on this page specifically and targets "software development company in Chennai". The main defect is structural. The `<title>` tag is printed **inside `<body>`**, in the header partial, about 930 lines into the HTML. The layout has no `<title>` in `<head>`. The meta description is also longer than typical snippet length.

### Cited Findings
- Title: `@section('title', 'Software Development Company in Chennai | Trionova Innovations')` (SRC line 2). It is 62 characters and starts with the exact target phrase. It is rendered by `partials/header.blade.php:6`, inside `<header class="main-header ...">`, as `<title>@yield('title')</title>`, and the header is included in `<body>` (`app.blade.php:82`). The layout `<head>` (lines 1-71) has no `<title>`. In the live HTML `<body>` starts at line 303 and `<title>` sits at line 930. Parser output: "title in head: false". The same pattern exists in HEAD, so it is long-standing and site-wide. — SRC, LIVE
- Google builds title links mainly from the `<title>` element and also from other sources such as headings and og:title. Google says each page should have a `<title>` element. — [Google: Influencing title links](https://developers.google.com/search/docs/appearance/title-link)
- Meta description (SRC lines 28-29): "Partner with Trionova Innovations for custom software development services in Chennai. We build scalable web, enterprise, cloud, and AI-powered software solutions for businesses." It is about 180 characters and is repeated word for word in og:description and twitter:description. It lacks a differentiator or proof point (years, client count, pricing transparency). — SRC
- Open Graph and Twitter tags are all present, with `og:image` set to `Software-Development-Company-in-Chennai.webp`. The file returns 200 and is 43.6 KB, but it is declared 1200×600 rather than the more common 1200×630. `og:type` is `website`. — SRC lines 37-61; LIVE
- Duplicate or ordering problems in `<head>`:
  - two `viewport` metas (`app.blade.php:5` and SRC line 27)
  - two favicons (SRC line 35 `images/favicon.png` and layout line 10 `images/trionova/favicon.png`)
  - `<meta charset="utf-8">` comes after the inline GTM script (SRC line 24) instead of first
  - — SRC
- `<meta name="author" content="Trionova Innovations">` (SRC line 26). — SRC

### Inferences
- **MEDIUM:** browsers still read the first `<title>` in the document, so the live title likely shows in search results. Even so, a `<title>` placed in the body, in the middle of the nav markup, is invalid placement and an avoidable risk to the title Google chooses. The fix is to move `<title>@yield('title')</title>` into `layouts/app.blade.php` `<head>`.
- **LOW:** shorten the description to about 150-160 characters and add a proof point. Title changes between HEAD and live may have reset Google's title and snippet testing recently.

### Gaps
- I could not see the title link Google actually displays in search results (no SERP or GSC access).

## 3. Heading structure

### Takeaway
There is one H1 and it is well targeted. The hierarchy below it is badly inverted. The H2s are spent on generic tech cards, client case-study names and form boilerplate. The real commercial sections (services, pricing, why choose us, tech stack, process, FAQ) are H3s, or are not headings at all.

### Cited Findings
- The single H1 (SRC lines 285-288) is "Software Development Company in Chennai". Six H6 headings come before it in the nav mega-menu: "Business Solutions / Engineering / Digital Marketing" ×2. — LIVE parse
- **H2s in order (LIVE):**
  - "Our Software Development Approach"
  - "Artificial Intelligence & Machine Learning", "Internet of Things", "Augmented Reality & Virtual Reality", "Blockchain Technology", "Robotic Process Automation" (tech carousel, SRC lines 950-1036)
  - "Abhi Hospitals", "ATeam – Real-Time Social Media Platform", "Ride Yellow – AI-Powered Corporate Travel App", "Ganesh Electricals – AI-Powered Billing Software", "Dots – On-Demand Classified & Services App" (case-study slider)
  - "Do you have any question? Feel free to contact us."
  - **"Let's get you set up."**
  - **"More than four million businesses around the world."**
  - "Service Details and Costing in Chennai"
  - "Industry-Wise Software Development Cost & Timelines"
- **Key sections at H3 or below:**
  - "Building Scalable Software for Modern Businesses"
  - "Custom Software Development Cost in Chennai" (SRC line 427)
  - "Our Tech Stack" (line 1311)
  - "Why Chennai Businesses Choose Trionova for Enterprise Software Development" (line 1593)
  - "Our Process for Enterprise Software Development" (line 2179)
  - "FAQ" (line 2287)
  - "10+", a number used as an H3 (line 325)
  - "Overview", repeated 5×
- The main services section title "Software Development Services We Offer At Trionova Innovations" is a `<div class="title">`, not a heading (SRC lines 482-484). — SRC
- The H4 "Key Features Influencing **Website** Development Cost" appears on the software page (LIVE). The same heading is in `web-development.blade.php` and `seo-sem.blade.php`. — SRC grep
- Google says multiple or out-of-order heading levels are not a penalty, but headings help users and search engines understand page structure. — [Google SEO Starter Guide](https://developers.google.com/search/docs/fundamentals/seo-starter-guide)

### Inferences
- **MEDIUM:** this is an outline-quality and relevance-signal problem, not a penalty. Recommended fixes:
  - Make the services, pricing, process, why-choose, tech-stack and FAQ sections H2s.
  - Demote the case-study names and tech cards to H3.
  - Change the boilerplate form headings and the "10+" counter to non-heading elements.
  - Fix "Website Development Cost" to "Software Development Cost".

## 4. Content: volume, depth, topical focus, duplication

### Takeaway
There is plenty of text, about 3,700 words rendered including nav and footer. It has real differentiators: INR pricing tables, an industry cost and timeline table, and Chennai-specific copy. But the topic is diluted and partly recycled:
- Its proof is mobile-app proof (case studies, testimonials).
- The FAQ and process content focus on "enterprise software".
- The process is described twice.
- Several blocks are sitewide boilerplate, including a false-looking "four million businesses" claim.

### Cited Findings
- About 3,680 words of body text after removing scripts, styles and comments, including header, mega-menu and footer. Keyword counts in visible text:
  - "software development company in chennai" 6
  - "software development" 29
  - "chennai" 25
  - "enterprise software" 21
  - "custom software" 10
  - "mobile app" 13
  - "flutter" 4
  - "website development" 3
  - No sign of keyword stuffing. — LIVE parse
- **Strong, unique content:**
  - A hero claim "trusted by 100+ businesses" (unique to this file).
  - A transparent cost table "Service Details and Costing in Chennai": for example "Business Automation Software … Rs 80,000 / Rs 1,50,000", "Enterprise Software Application … Rs 2,50,000 / Rs 5,00,000 / Rs 8,50,000+", "SaaS Product Development Rs 3,00,000 / 6,50,000 / 12,00,000".
  - An "Industry-Wise Software Development Cost & Timelines" table: Retail, Healthcare HMS/EMR, Financial, Logistics, Real Estate, LMS, Hospitality, with 2-8 month timelines.
  - "Why Chennai Businesses Choose Trionova…" with local claims ("hospitals in Chennai, logistics companies managing city-wide fleets, and retail brands running operations across Tamil Nadu").
  - — LIVE text
- **Mobile-app material reused on the software page:**
  - Case-study slider images come from `images/mobile-app-chennai/case-study/...` and `.../clients-2/...` (SRC lines 1129-1273).
  - The "Abhi Hospitals" overview says "The Abhi Hospital app is designed to deliver a seamless digital healthcare experience…", with tag buttons "Mobile App Development" / "UIUX Design" (SRC lines 1140-1152).
  - The "Abhi Hospitals" block also appears in mobile-app-chennai, mobile-app, mobile-app-dubai and just-build-it.
  - The first testimonial (Dots) reads "Trionova Innovations delivered an exceptional **mobile app**…" (SRC lines 1708-1711), and the same sentence is in mobile-app-chennai, mobile-app and mobile-app-dubai.
  - The testimonials header "What people are saying about us" is shared with mobile-app and mobile-app-dubai.
  - — SRC grep
- **Sitewide boilerplate:**
  - The H2 strings "Let's get you set up." and "More than four million businesses around the world." appear in 23 views: home, about, contact, privacy, terms, thank-you and every service page.
  - The form label is "start your business" (SRC line 2596).
  - The CTA image is `images/mobile-app/cta.webp` with alt "App Promo".
  - "Serving businesses across multiple industries" is shared with `common/industry.blade.php`. Its industry list ("Publishing Finance Sciences Consultant Food Travel Dairy Jewellery Energy Farming Industries Events") is generic and has no supporting text.
  - — SRC grep, LIVE
- **Topic drift and redundancy:**
  - The "Our Software Development Approach" 7-step block (Ideation… Consulting) and the "Our Process for Enterprise Software Development" 6-step block (Defining the Objective… Ongoing Maintenance) cover the same ground.
  - The second block is jargon-heavy ("Strategic Synergy", "Business Blueprint Exploration", "harmonize operational efficiency with economic feasibility").
  - 10 of the 12 FAQs frame the topic as "enterprise software", not "software development company in Chennai".
  - The "Integrating the Latest Technologies" carousel (AI/ML, IoT, AR/VR, Blockchain, RPA) is generic. Its "Read More" links are commented out (SRC lines 958-1044).
  - — LIVE, SRC
- **Inconsistent proof claims:** "10+ Years of Experience" (SRC line 325) and "spent over a decade" against "trusted by 100+ businesses"/"Over 100 businesses". These are consistent with each other. "More than four million businesses around the world." is not a credible claim for this company. — LIVE
- **Commented-out or dead blocks** in the source (not rendered, so no SEO effect, but they bloat the file):
  - an old video hero (SRC lines 265-271)
  - an old projects container (SRC lines 846-937)
  - a "Testimonials" section (around line 1980)
  - a commented `<h3>` "Mobile App Development" (line 2597)
  - — SRC
- Google's helpful-content guidance asks whether content offers original information and substantial value and isn't mainly made to rank. Boilerplate and repurposed sections dilute that. — [Google: Creating helpful, reliable, people-first content](https://developers.google.com/search/docs/fundamentals/creating-helpful-content)

### Inferences
- **HIGH (relevance and E-E-A-T):** the page sells software development but proves it with mobile apps. A Chennai searcher, and Google's quality systems, see little software-specific evidence: no ERP/CRM/SaaS case study with outcomes, metrics or stack. Only "Ganesh Electricals – AI-Powered Billing Software" is software-specific.
- **MEDIUM:** sitewide boilerplate headings plus duplicated testimonials and case studies increase cross-page similarity with mobile-app-chennai and the other pages.
- **MEDIUM (cannibalization, inferred):** the sitemap has several blog posts on the same intent, for example `/blogs/software-development/top-10-software-development-companies-in-chennai-2026/`, `/blogs/software-development/custom-software-development-in-chennai-what-businesses-need-to-know-in-2025/` and `/blogs/software-development/why-partnering-with-a-software-development-company-in-chennai-…/`. The "top 10 companies in Chennai" listicles are especially likely to compete for "software development company in Chennai" queries.

### Gaps
- I did not compute a formal similarity percentage against mobile-app-chennai. Only the shared blocks were confirmed by exact-string grep.
- I have no search-volume or competitor SERP comparison, so I could not judge whether about 3,700 words is enough compared with the pages that rank.

## 5. Structured data (JSON-LD)

### Takeaway
Four JSON-LD blocks are present and all parse as valid JSON: Service, LocalBusiness, FAQPage with 12 questions, and BreadcrumbList. Naming on this page is now consistent ("Trionova Innovations"). The weaknesses are:
- The Service and LocalBusiness blocks are not linked to each other.
- One LocalBusiness lists two addresses.
- The FAQPage gives no rich-result benefit for a site like this.
- Social profiles still use the "Trionova Technologies" brand.

There is **no** aggregateRating or Review markup, so there is no fake-review risk, even though five-star testimonial icons are visible.

### Cited Findings
- **Service** (SRC lines 73-90): `"name":"Software Development Company in Chennai"`, provider `Organization` "Trionova Innovations". There is no `areaServed`, `serviceType`, `offers` or `@id` link to the LocalBusiness, even though the page publishes INR price ranges. — SRC
- **LocalBusiness** (SRC lines 92-122): telephone `+91-9442132694` and `"address":[...]` with **two PostalAddress entries**: "128, 2nd Floor, Chromepet 600044" and "VISTAS, East Coast Road, Thiruvalluvar Nagar, Thiruvanmiyur 600041". `areaServed` City Chennai. There is no `geo`, `openingHoursSpecification`, `image`, `priceRange`, `sameAs` or `@id`. In HEAD it had a single Chromepet address and was named "Trionova Technology". — SRC, git diff
- Google's LocalBusiness guidance is about one specific physical location per business entity: `address` is required, and `geo` and `openingHoursSpecification` are recommended. — [Google: Local business structured data](https://developers.google.com/search/docs/appearance/structured-data/local-business)
- **FAQPage:** there are 12 Q&As (SRC lines 124-227), and a visible FAQ accordion exists (SRC lines 2287+, 16 `accordion-item` occurrences in the source). The visible first question matches the schema ("What is Enterprise Software Development…"). Since August 2023, Google shows FAQ rich results only for well-known, authoritative government and health websites. — [Google Search Central blog: Changes to HowTo and FAQ rich results](https://developers.google.com/search/blog/2023/08/howto-faq-changes)
- **BreadcrumbList:** Home → Software Development, using `url()->current()`. It inherits the `/public/` problem when served from that path. — SRC lines 229-247
- **Entity naming:** the live page says "Trionova Innovations" 27 times and has no "Trionova Technologies/Technology" text. But the footer social links are `facebook.com/trionovatechnologies/`, `linkedin.com/company/trionova-technologies-private-limited/`, `x.com/TrionovaTech` and `instagram.com/trionova_technologies/`. The home page schema includes `"name": "Trionova Innovations "` with a trailing space. — LIVE

### Inferences
- **LOW-MEDIUM:** structured data is not the ranking blocker, but it could be stronger:
  - Use one Organization/LocalBusiness with an `@id` that the Service references.
  - Use one LocalBusiness per physical address (or pick the address that matches the Google Business Profile).
  - Add `sameAs` pointing to the social profiles.
  - Add `areaServed` and `offers` to the Service.
- The legal-entity name "Trionova Technologies Private Limited" seen in social URLs, and the brand "Trionova Innovations", should be connected (e.g., `legalName`) so the entity is consistent.
- The FAQPage markup is harmless but gives no SERP feature.

### Gaps
- I did not run the Rich Results Test or the Schema Markup Validator, and I did not check the Google Business Profile NAP for consistency.

## 6. Images and performance (LCP)

### Takeaway
The hero LCP image is **lazy-loaded**. That attribute was added in the uncommitted working copy and is now live, and it is a known LCP anti-pattern. There are 152 `<img>` tags on the page, and 29 of them have no alt text (the client-logo carousel, duplicated).

### Cited Findings
- The hero is `<img src="{{ asset('images/software-development/software-banner.webp') }}" alt="Software Development Banner" loading="lazy" decoding="async">` (SRC lines 275-276). The file is 87.6 KB WebP. The git diff shows `loading="lazy" decoding="async"` was **added** in the working copy (HEAD had no lazy). There is no `fetchpriority="high"` and no preload. — SRC, git diff, LIVE
- Lazy-loading the LCP image delays it, and web.dev advises never lazy-loading LCP or above-the-fold images. — [web.dev: The performance effects of too much lazy loading](https://web.dev/articles/lcp-lazy-loading)
- 152 `<img>` tags in the body. 16 have `loading="lazy"`, so most below-the-fold images are not lazy. 29 have no alt: `images/images/client2.jpg … client18.png` and `ride.webp`, each wrapped in `<a href="#">` (SRC lines 1518-1570) and repeated in the carousel clone. — LIVE parse
- Weak or generic alt text includes "Software Development Banner", "Team Working", "Client" (testimonial avatars), "App Promo" and 5× "Software development project" in the commented-out block. — SRC
- Page weight: 285 KB of HTML, with heavy inline CSS and JS after `@endsection` (SRC lines 2955-3040). The head loads about 15 render-blocking stylesheets from 4 origins (layout lines 20-69), including Bootstrap CDN, Font Awesome CDN, Owl Carousel twice (local and CDN), AOS from unpkg and three Google Fonts families. — SRC

### Inferences
- **MEDIUM:** remove `loading="lazy"` from the hero and add `fetchpriority="high"`. Add descriptive alt text to the client logos, or remove the `<a href="#">` wrappers. Core Web Vitals are a lightweight ranking signal, but a poor LCP on mobile can hold a page back against competitors of similar strength.

### Gaps
- No PageSpeed Insights or CrUX field data was collected, so the actual LCP and INP values are unknown.

## 7. Internal links (outbound from page, inbound to page)

### Takeaway
The page is linked from the global header mega-menu, the footer, home, about, the services hub and mobile-app-chennai. Most anchors are just "Software Development" or the generic "Explore". The page itself has **34 `href="#"` and 8 `javascript:void(0)` links**, including its main CTAs. It has no contextual links to its supporting blog cluster or to case-study detail pages, and the one Chennai software blog post I checked does not link back to it.

### Cited Findings
- **Outbound links from the page:**
  - 121 anchors in total: 34 `#`, 8 `javascript:void(0);`, plus the nav and footer service links (3× each).
  - The hero CTA "Schedule a Consultation" is `href="#"` (SRC line 293). The diff shows it changed from `javascript:void(0);` to `#`.
  - The cost CTA "View Detailed Pricing" is `href="#"`.
  - The 14 client logos are wrapped in `<a href="#">` (SRC lines 1518-1570).
  - The case-study "Read More" links are commented out (SRC lines 958-1044).
  - There are no in-content links to `/case-studies/...` or `/blogs/software-development/...`.
  - — LIVE parse, SRC
- **Inbound links:**
  - `partials/header.blade.php:43` and `:173` (desktop and mobile mega-menu under the H6 "Business Solutions")
  - `partials/footer.blade.php:81` `<li><a href="{{ url('/software-development') }}">Software Development</a></li>`
  - `home.blade.php:966`, anchor text "Explore", under a div "Software Development"
  - `about.blade.php:183,191`
  - `services/services.blade.php:94-103`, anchors: image alt "Software development services", "Software Development", and a button
  - `mobile-app-chennai.blade.php:763`
  - case-study header and footer partials
  - — SRC grep
- The live blog post `/blogs/software-development/top-10-software-development-companies-in-chennai-2026/` contains no `href` to `trionova.in/software-development` (grep returned no matches). — LIVE
- Google can only follow `<a>` elements with an `href` that resolves to a URL. `#` and `javascript:` links pass nothing. — [Google: Make your links crawlable](https://developers.google.com/search/docs/crawling-indexing/links-crawlable)

### Inferences
- **MEDIUM:** internal link equity is mostly sitewide nav and footer links with no descriptive anchors. Recommended:
  - Add contextual links with anchors such as "software development company in Chennai" and "custom software development services" from home body copy and from the related blog posts, which form a natural topical cluster.
  - Point the CTAs to `/contact`.
  - Link the case studies to real detail pages.

### Gaps
- I did not crawl all WordPress blog posts for links to this page. The `blogs/` directory is deleted in the local working copy, so they could not be grepped locally.

## 8. E-E-A-T and trust signals; hidden or JS content

### Takeaway
Trust elements exist: 10 named client testimonials, 5 case-study cards, client logos, phone and email, and two addresses. But they are thin and generic for software:
- no outcome metrics
- no team, author or certifications
- testimonials reused from mobile-app pages
- an implausible "four million businesses" line

The main copy is server-rendered HTML. The FAQ answers sit in collapsed Bootstrap accordions, which are in the DOM and indexable. There is no noindex.

### Cited Findings
- **Testimonials:** H4 client names Dots, Ride Yellow, Capsovision, Ganesh Electrical (Chennai), Abhi SK Hospital, Cliff School, Spectrum Life School, Nova Cosmetic, Mathura Polimers, Mirakle (SRC lines 1716-1965). Each has hard-coded 5-star icons and avatar alt "Client". There is no attribution (person or role) and no link to a third-party review source. — SRC, LIVE
- **NAP on the page:**
  - phones: `tel:+919442132694`, `tel:+917550011695`, `tel:+917550011694`
  - emails: `info@trionova.in`, `hr@trionova.in`
  - addresses in the footer and schema: Chromepet 600044 and VISTAS, ECR, Thiruvanmiyur 600041
  - The schema lists only +91-9442132694.
  - — LIVE
- All main content is in the server HTML (285 KB response). The FAQ uses `accordion-collapse collapse` (the first item has `show`). The hero text is in the HTML, and `wow fadeinup` animations do not hide content from the parser. `<meta name="robots" content="index, follow…">`, with no noindex anywhere. — LIVE, SRC
- Google's people-first content guidance asks: "Does the content clearly demonstrate first-hand expertise…?" and favours clear sourcing and information about who is behind the content. — [Google: Creating helpful, reliable, people-first content](https://developers.google.com/search/docs/fundamentals/creating-helpful-content)

### Inferences
- **MEDIUM:** strengthen experience signals specific to software:
  - two or three software (ERP, CRM, billing, SaaS) case studies with metrics, linked to detail pages
  - named reviewers or roles
  - Clutch or Google review links
  - team or leadership expertise
  - certifications and partnerships
  - consistent NAP that matches the Google Business Profile

### Gaps
- I could not verify the Google Business Profile, Clutch or GoodFirms listings, or backlink profile. Off-page authority is outside this page's scope, but it is likely a major factor in competitive "software development company in Chennai" rankings.

---

### Severity-ranked blocker list (for the report writer)

**HIGH**
1. `/public/` duplicate URL. `/software-development/` 301s to `/public/software-development`, which returns 200 with a self-referential canonical. The same applies to other pages.
2. Software-specific proof is weak and recycled. The case studies and testimonials are mobile-app content shared with three or four other pages.

**MEDIUM**

3. `<title>` is rendered inside `<body>`/`<header>` (`partials/header.blade.php:6`) instead of `<head>`. This affects every page.
4. Inverted heading hierarchy:
   - The H2s are tech cards, client names and boilerplate ("More than four million businesses around the world.").
   - The commercial sections are H3s or divs.
   - The "Website Development Cost" heading was copied from another page.
5. Sitewide boilerplate blocks (23 views) and the generic industry list add little; there is likely cannibalization from the same-intent Chennai software blog posts.
6. The LCP hero image is `loading="lazy"` (added in the uncommitted changes), with heavy render-blocking CSS.
7. Weak internal linking:
   - 34 `#` links, including the main CTAs
   - generic "Explore" or nav-only anchors
   - no blog-to-service contextual links
8. Thin E-E-A-T: unattributed 5-star testimonials, no metrics, and inconsistent brand entities ("Trionova Technologies" social handles versus "Trionova Innovations").
9. Spoofed-Googlebot UA gets 403. Verify that real Googlebot is not affected.

**LOW**

10. The meta description is about 180 characters.
11. Duplicate viewport and favicon tags; charset is not first.
12. Schema gaps: Service and LocalBusiness are not linked by `@id`, the LocalBusiness has two addresses, and there is no sameAs, geo or hours. FAQ rich results are not available for this kind of site.
13. The sitemap has no lastmod.
14. 29 images have no alt text.
15. The deployed code is uncommitted. The live site equals the working copy, and git HEAD is stale.

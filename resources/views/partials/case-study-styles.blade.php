{{--
    Stylesheets for the /case-studies pages, without blocking the first render.
    Both files are built by tools/critical-css/build.mjs from the 13 stylesheets the rest of the site loads.

    1. resources/css/critical/case-study.css is inlined: every rule the 12 case study pages' markup uses,
       so the page is drawn fully styled straight away.
    2. public/css/case-study-bundle.css then loads in the background: the same 13 stylesheets in the same
       order, with the big shared libraries trimmed to what these pages and their scripts use (one small file
       instead of 2.6 MB, so the browser has little left to process once the page is on screen).

    Rebuild both files after changing any of those stylesheets, the case study views or their scripts
    (see the tool's header).
--}}
@php
    $csCritical = file_get_contents(resource_path('css/critical/case-study.css'));
    $csBundle = asset('css/case-study-bundle.css') . '?v=' . filemtime(public_path('css/case-study-bundle.css'));
    // The announcement bar above the menu uses Plus Jakarta Sans (Latin file, all weights). Preloading it means
    // the text is drawn in its final font straight away, so the menu below it does not shift when the font arrives.
    preg_match("/@font-face\{[^}]*'Plus Jakarta Sans'[^}]*url\((https:[^)]+\.woff2)\)[^}]*unicode-range: ?U\+0000-00FF/", $csCritical, $csFont);
@endphp
@isset($csFont[1])
    <link rel="preload" href="{{ $csFont[1] }}" as="font" type="font/woff2" crossorigin>
@endisset
    <style id="cs-critical-css">{!! $csCritical !!}</style>
    <link rel="stylesheet" href="{{ $csBundle }}" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="{{ $csBundle }}"></noscript>

{{--
    Stylesheets for the /case-studies pages, without blocking the first render.

    1. resources/css/critical/case-study.css is inlined: every rule from the stylesheets below that
       the 12 case study pages use (built by tools/critical-css/build.mjs), so the page renders
       fully styled straight away.
    2. The full stylesheets then load in the background, in the same order as before, so the
       final cascade - and the final design - is exactly what it was.

    Rebuild the inline CSS after changing any of these stylesheets (see the tool's header).
--}}
@php
    $csStyles = [
        ['href' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css'],
        ['href' => asset('css/icon.min.css')],
        ['href' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
            'attrs' => 'integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer"'],
        ['href' => asset('css/style.min.css') . '?v=1.0.1'],
        ['href' => asset('css/responsive.min.css') . '?v=1.0.1'],
        ['href' => asset('css/vendors.min.css') . '?v=1.0.1'],
        ['href' => asset('/css/new.css')],
        ['href' => asset('css/chatbot.css')],
        ['href' => 'https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lily+Script+One&display=swap'],
        ['href' => 'https://unpkg.com/aos@2.3.1/dist/aos.css'],
        ['href' => asset('css/casestudy.css') . '?v=' . filemtime(public_path('css/casestudy.css'))],
        ['href' => 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap'],
        ['href' => asset('css/event-popup.css') . '?v=2.5.2'],
    ];
    $csCritical = file_get_contents(resource_path('css/critical/case-study.css'));
    // The announcement bar above the menu uses Plus Jakarta Sans (Latin file, all weights). Preloading it means
    // the text is drawn in its final font straight away, so the menu below it does not shift when the font arrives.
    preg_match("/@font-face\{[^}]*'Plus Jakarta Sans'[^}]*url\((https:[^)]+\.woff2)\)[^}]*unicode-range: ?U\+0000-00FF/", $csCritical, $csFont);
@endphp
@isset($csFont[1])
    <link rel="preload" href="{{ $csFont[1] }}" as="font" type="font/woff2" crossorigin>
@endisset
    <style id="cs-critical-css">{!! $csCritical !!}</style>
@foreach ($csStyles as $csStyle)
    <link rel="stylesheet" href="{{ $csStyle['href'] }}" {!! $csStyle['attrs'] ?? '' !!} media="print" onload="this.media='all'">
@endforeach
    <noscript>
@foreach ($csStyles as $csStyle)
        <link rel="stylesheet" href="{{ $csStyle['href'] }}" {!! $csStyle['attrs'] ?? '' !!}>
@endforeach
    </noscript>

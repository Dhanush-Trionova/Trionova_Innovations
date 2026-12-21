{{--
    Project card for the /case-studies listing page.

    Params:
        item       config('case_studies.items.<slug>')
        size       'lg' (half width), 'md' (one third) or 'full' (full width)
        delay      AOS delay in ms; omit for cards without the fade-up animation
        eager      true for cards visible on first paint (default lazy)
        tag        optional override of the card tag text
        titleRest  optional override of the text after the underlined name
--}}
@php
    $cardData = $item['card'];
    $cardCol = ['lg' => 'col-12 col-lg-6', 'md' => 'col-12 col-md-6 col-lg-4', 'full' => 'col-12'][$size];
    $cardSize = $size === 'md' ? 'card-md' : 'card-lg';
    $cardLoading = !empty($eager) ? 'eager' : 'lazy';

    // Responsive card image: offer the -480w / -800w versions when they exist.
    // The image is object-fit: cover inside a fixed-height card, so the rendered size is the
    // larger of the card's width and height (heights from casestudy.css: 560/580px desktop,
    // 480px up to 991px, 400px up to 576px).
    $cardSrcset = [];
    foreach ([480, 800] as $cardW) {
        $cardVariant = preg_replace('/\.webp$/', "-{$cardW}w.webp", $cardData['image']['src']);
        if (is_file(public_path($cardVariant))) {
            $cardSrcset[] = asset($cardVariant) . " {$cardW}w";
        }
    }
    $cardSrcset[] = asset($cardData['image']['src']) . ' ' . $cardData['image']['width'] . 'w';
    $cardSizes = [
        'lg' => '(min-width: 1400px) 648px, (min-width: 992px) 560px, (min-width: 768px) 696px, (min-width: 577px) 516px, 400px',
        'md' => '(min-width: 992px) 580px, (min-width: 768px) 480px, (min-width: 577px) 516px, 400px',
        'full' => '(min-width: 1400px) 1296px, (min-width: 1200px) 1116px, (min-width: 992px) 936px, (min-width: 768px) 696px, (min-width: 577px) 516px, 400px',
    ][$size];
@endphp
                        <div class="{{ $cardCol }}"@isset($delay) data-aos="fade-up" data-aos-delay="{{ $delay }}"@endisset>
                            <a href="{{ url($item['path']) }}" class="digitak-video-card {{ $cardSize }}">
                                <img src="{{ asset($cardData['image']['src']) }}" class="video-card-bg" alt="{{ $cardData['alt'] }}" srcset="{{ implode(', ', $cardSrcset) }}" sizes="{{ $cardSizes }}" width="{{ $cardData['image']['width'] }}" height="{{ $cardData['image']['height'] }}" loading="{{ $cardLoading }}" decoding="async">
                                <div class="digitak-video-card-overlay"></div>
                                <div class="digitak-card-top-bar">
                                    <div class="digitak-card-tag">{{ $tag ?? $cardData['tag'] }}</div>
                                    <div class="digitak-card-logo-box">
                                        <img src="{{ asset($cardData['logo']['src']) }}"@isset($cardData['logo_style']) style="{{ $cardData['logo_style'] }}"@endisset class="digitak-card-logo" alt="{{ $cardData['logo_alt'] }}" width="{{ $cardData['logo']['width'] }}" height="{{ $cardData['logo']['height'] }}" loading="{{ $cardLoading }}" decoding="async">
                                    </div>
                                </div>
                                <div class="digitak-card-bottom-title">
                                    <h3 class="digitak-card-title-text"><u>{{ $cardData['title_u'] }}</u>{{ $titleRest ?? $cardData['title_rest'] }}</h3>
                                </div>
                            </a>
                        </div>

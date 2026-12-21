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
@endphp
                        <div class="{{ $cardCol }}"@isset($delay) data-aos="fade-up" data-aos-delay="{{ $delay }}"@endisset>
                            <a href="{{ url($item['path']) }}" class="digitak-video-card {{ $cardSize }}">
                                <img src="{{ asset($cardData['image']['src']) }}" class="video-card-bg" alt="{{ $cardData['alt'] }}" width="{{ $cardData['image']['width'] }}" height="{{ $cardData['image']['height'] }}" loading="{{ $cardLoading }}" decoding="async">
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

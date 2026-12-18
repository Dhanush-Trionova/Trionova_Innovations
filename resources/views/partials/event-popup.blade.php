{{-- Trionova Festive Gift Reveal
     Stage 1: glowing gift box → tap to open → cracker burst
     Stage 2: full-bleed festival photo with a centered glass greeting panel and live fireworks
     Preview: ?event-popup=diwali | pongal | republic-day | independence-day | dussehra | new-year | christmas --}}
<div class="tn-gift-popup" id="vtEventPopup" hidden data-stage="gift"
     data-img-base="{{ asset('images/shared/event-popup') }}"
     data-cta-url="{{ url('/case-studies') }}">
    <div class="tn-gift-popup__backdrop" aria-hidden="true">
        <span class="tn-gift-popup__stars"></span>
    </div>

    {{-- Fireworks sky (drawn above everything, never blocks clicks) --}}
    <canvas class="tn-gift-popup__sky" id="tnSky" aria-hidden="true"></canvas>
    <div class="tn-gift-popup__flash" id="tnFlash" aria-hidden="true"></div>

    {{-- Festival offer that bursts out of the gift with the crackers --}}
    <div class="tn-offer-burst" id="tnOfferBurst" aria-hidden="true">
        <span class="tn-offer-burst__value" data-vt-event-field="offerValue">10%</span>
        <span class="tn-offer-burst__label" data-vt-event-field="offerLabel">Off</span>
        <span class="tn-offer-burst__sub" data-vt-event-field="offerSub">Diwali special on all our services</span>
    </div>

    {{-- Global controls --}}
    <div class="tn-gift-popup__controls">
        <button type="button" class="tn-gift-popup__icon-btn" id="tnSoundBtn" aria-pressed="true" aria-label="Mute sound">
            <svg class="tn-ico-on" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M19 5a10 10 0 0 1 0 14"/></svg>
            <svg class="tn-ico-off" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="22" y1="9" x2="16" y2="15"/><line x1="16" y1="9" x2="22" y2="15"/></svg>
        </button>
        <button type="button" class="tn-gift-popup__icon-btn" aria-label="Close" data-vt-event-close>
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="1" y1="1" x2="13" y2="13"/><line x1="13" y1="1" x2="1" y2="13"/></svg>
        </button>
    </div>

    {{-- ========== Stage 1: Gift ========== --}}
    <div class="tn-gift-popup__gift-stage" id="tnGiftStage" role="dialog" aria-modal="true" aria-labelledby="tnGiftTitle">
        <p class="tn-gift-popup__gift-eyebrow" data-vt-event-field="giftEyebrow">A festive surprise from Trionova</p>
        <h2 class="tn-gift-popup__gift-title" id="tnGiftTitle" data-vt-event-field="giftTitle">Something sparkly for Diwali</h2>

        <button type="button" class="tn-gift" id="tnGiftBtn" aria-label="Open your festive surprise">
            <span class="tn-gift__rays" aria-hidden="true"></span>
            <span class="tn-gift__halo" aria-hidden="true"></span>
            <span class="tn-gift__orbit" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></span>
            <span class="tn-gift__shadow" aria-hidden="true"></span>
            <span class="tn-gift__body" id="tnGiftBody" aria-hidden="true">
                <span class="tn-gift__ribbon-v"></span>
                <span class="tn-gift__shine"></span>
            </span>
            <span class="tn-gift__lid" id="tnGiftLid" aria-hidden="true">
                <span class="tn-gift__ribbon-v"></span>
                <span class="tn-gift__bow"><i></i><i></i><b></b></span>
            </span>
        </button>

        <span class="tn-gift-popup__gift-cta" aria-hidden="true">
            <span class="tn-gift-popup__tap-dot"></span> Tap the gift to open
        </span>
    </div>

    {{-- ========== Stage 2: Greeting card (full-bleed poster + centered glass panel) ========== --}}
    <div class="tn-gift-popup__card-stage">
        <div class="tn-card" id="tnCard" role="dialog" aria-modal="true" tabindex="-1"
             aria-labelledby="tnCardTitle" aria-describedby="tnCardText">

            {{-- Festival photo fills the card --}}
            <div class="tn-card__media" aria-hidden="true">
                <img class="tn-card__image" id="tnCardImg" alt="" src="">
                <span class="tn-card__shade"></span>
            </div>

            {{-- Fireworks mirrored over the photo, beneath the glass panel --}}
            <canvas class="tn-card__sparks" id="tnCardSparks" aria-hidden="true"></canvas>
            <span class="tn-card__beam" aria-hidden="true"></span>

            <span class="tn-card__corner tn-card__corner--top" aria-hidden="true">
                <span class="tn-card__corner-dot"></span> Trionova
            </span>
            <span class="tn-card__corner tn-card__corner--bottom">
                <b data-vt-event-field="dateLine">08 Nov</b>
                <span class="tn-card__corner-sep">·</span>
                <span data-vt-event-field="tag">Festival of Lights</span>
            </span>

            {{-- Centered greeting --}}
            <div class="tn-card__panel">
                <span class="tn-card__seal" data-vt-event-field="offerSeal" hidden>
                    <b data-vt-event-field="offerSealValue">10%</b>
                    <span data-vt-event-field="offerSealLabel">Off</span>
                </span>
                <span class="tn-card__emblem" aria-hidden="true">
                    <span class="tn-card__emblem-ring"></span>
                    <span data-vt-event-field="emblem">🪔</span>
                </span>

                <p class="tn-card__edition" data-vt-event-field="edition">2026 Festive Edition</p>

                <h2 class="tn-card__title" id="tnCardTitle">
                    <span class="tn-card__title-sub" data-vt-event-field="titleSub">Shine Bright,</span>
                    <span class="tn-card__title-main" data-vt-event-field="titleMain" aria-hidden="true"></span>
                </h2>

                <p class="tn-card__text" id="tnCardText" data-vt-event-field="text"></p>

                <p class="tn-card__offer" data-vt-event-field="offerLine" hidden>
                    <span class="tn-card__offer-star" aria-hidden="true">✦</span>
                    <span data-vt-event-field="offerLineText"></span>
                    <span class="tn-card__offer-star" aria-hidden="true">✦</span>
                </p>

                <div class="tn-card__timer">
                    <div class="tn-flipclock" role="timer" aria-live="off" data-vt-event-field="countdown">
                        @foreach (['days' => 'd', 'hours' => 'h', 'mins' => 'm', 'secs' => 's'] as $unit => $label)
                            @unless ($loop->first)
                                <span class="tn-flipclock__sep" aria-hidden="true">·</span>
                            @endunless
                            <div class="tn-flip" data-unit="{{ $unit }}">
                                <div class="tn-flip__card">
                                    <span class="tn-flip__half tn-flip__top"><span>00</span></span>
                                    <span class="tn-flip__half tn-flip__bottom"><span>00</span></span>
                                    <span class="tn-flip__half tn-flip__flap-top"><span>00</span></span>
                                    <span class="tn-flip__half tn-flip__flap-bottom"><span>00</span></span>
                                </div>
                                <span class="tn-flip__label">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                    <p class="tn-card__today" data-vt-event-field="today" hidden></p>
                </div>

                <div class="tn-card__actions">
                    <button type="button" class="tn-card__burst-btn" id="tnBurstBtn">
                        <span class="tn-card__burst-icon" data-vt-event-field="actionIcon">🎆</span>
                        <span data-vt-event-field="actionText">Burst Crackers</span>
                    </button>
                    <a class="tn-card__cta" data-vt-event-field="cta">
                        Explore Solutions
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                </div>

                <p class="tn-card__signoff">Warm wishes, <span>Team Trionova</span></p>
            </div>
        </div>

        {{-- Upcoming festivals strip --}}
        <div class="tn-gift-popup__strip">
            <span class="tn-gift-popup__strip-label">Coming up</span>
            <ul class="tn-gift-popup__strip-list"></ul>
            <span class="tn-gift-popup__strip-hint" aria-hidden="true">Tap the sky for fireworks</span>
        </div>
    </div>
</div>

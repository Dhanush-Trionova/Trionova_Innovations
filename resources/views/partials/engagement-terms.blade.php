{{-- Client guarantees + visible Chennai NAP. Params: $title, $intro --}}
<section class="tn-terms">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8 text-center">
                <div class="bg-base-color fw-600 lh-30 text-white text-uppercase border-radius-30px ps-20px pe-20px fs-11 mb-25px d-inline-block">
                    How We Work With You</div>
                <h2 class="fw-700 text-dark-gray ls-minus-1px tn-terms__title">{{ $title }}</h2>
                <p class="tn-terms__intro">{{ $intro }}</p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="tn-terms__card">
                    <span class="tn-terms__icon" aria-hidden="true"><i class="fa-solid fa-file-signature"></i></span>
                    <h3>NDA Before Kickoff</h3>
                    <p>We sign a non-disclosure agreement before the first detailed discussion, so your idea, data and
                        business processes stay confidential from day one.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="tn-terms__card">
                    <span class="tn-terms__icon" aria-hidden="true"><i class="fa-solid fa-code"></i></span>
                    <h3>100% Source Code Ownership</h3>
                    <p>Once the project is paid in full, you own 100% of the source code. No lock-in: host it, extend
                        it or hand it to any team you choose.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="tn-terms__card">
                    <span class="tn-terms__icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
                    <h3>A Chennai Team You Can Meet</h3>
                    <p>Work with us in your time zone, and meet the team at our office:
                        <span class="tn-terms__nap">128, 2nd Floor, Second Street, Shanthi Nagar, Chromepet,
                            Chennai 600044</span>
                        <a href="tel:+919442132694">+91 94421 32694</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@once
    <style>
        .tn-terms {
            padding: 90px 0;
            background: linear-gradient(180deg, #f6f5ff 0%, #ffffff 100%);
        }

        .tn-terms__title {
            margin-bottom: 14px;
        }

        .tn-terms__intro {
            margin-bottom: 44px;
        }

        .tn-terms__card {
            height: 100%;
            padding: 34px 30px;
            border-radius: 18px;
            background: #fff;
            border: 1px solid rgba(91, 66, 243, 0.12);
            box-shadow: 0 18px 40px -28px rgba(2, 34, 121, 0.45);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .tn-terms__card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 48px -26px rgba(91, 66, 243, 0.5);
        }

        .tn-terms__icon {
            display: inline-grid;
            place-items: center;
            width: 54px;
            height: 54px;
            margin-bottom: 20px;
            border-radius: 14px;
            background: linear-gradient(144deg, #af40ff, #5b42f3 50%, #00ddeb);
            color: #fff;
            font-size: 22px;
        }

        .tn-terms__card h3 {
            margin-bottom: 10px;
            font-size: 21px;
            line-height: 1.3;
            font-weight: 700;
            color: #232323;
        }

        .tn-terms__card p {
            margin: 0;
            line-height: 1.7;
        }

        .tn-terms__nap {
            display: block;
            margin: 8px 0 6px;
            font-weight: 600;
            color: #022279;
        }

        .tn-terms__card a {
            font-weight: 600;
            color: #5b42f3;
        }

        @media (max-width: 767px) {
            .tn-terms {
                padding: 60px 0;
            }

            .tn-terms__intro {
                margin-bottom: 28px;
            }
        }
    </style>
@endonce

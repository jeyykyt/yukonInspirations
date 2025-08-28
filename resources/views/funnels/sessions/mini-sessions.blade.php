{{-- resources/views/home.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yukon Inspirations</title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-pViX6V0QYTXZ5a0jLoPEv8da5XQ5qz3DP2qR+5uyl6l2OZSB7/W6HVpl+oXsmhFuifFZx+53Xhc+zjXagBkK5g=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/testimonials.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/investments.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/contacts.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mentoring.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/blogs.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/booking_session.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mini-sessions.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        html { scroll-behavior: smooth; }
        #before-book { scroll-margin-top: 80px; }

        .booking-flow { position:relative; overflow:hidden; width:100%; background-color:#eee9e2; }
        .booking-flow > .flow-slide { position:relative; top:0; left:0; width:100%; transition:transform .45s ease; }
        .flow-hidden { display:none; }
        .slide-left  { transform: translateX(-100%); }
        .slide-reset { transform: translateX(0%); }  /* ← close this brace */

        .pixieset-embed { position:relative; background:#f7f5f1; padding:0; border-radius:8px; overflow:hidden; color:#4b5a45; }
        .pixieset-embed iframe { display:block; width:100%; height:1500px; }
        .embed-fallback { text-align:center; padding:12px; font-size:0.95rem; }
        .embed-fallback .btn-open { display:inline-block; text-decoration:none; }

        .embed-fallback .btn-open:hover,
        .embed-fallback .btn-open:focus-visible {
            cursor:pointer !important;
            text-decoration:underline !important;
        }

        @media (max-width:640px){ .pixieset-embed iframe { height:100vh; } }
    </style>


</head>
<body>

{{-- Navbar --}}
@include('layouts.header')

{{-- Hero Section --}}
<section class="hero mini-section " style="background-image: url('{{ asset('images/portfolio/family/14.jpg') }}');">
    <div class="hero-content hero-mini reveal">
        <h1 class="hero-title reveal">Summer Mini Sessions in Whitehorse – Aug 25 to Sept 9th</h1>
        <p class="hero-subtitle reveal"> Gorgeous portraits, quick & easy sessions, and stunning memories for your family.</p>
{{--        <a href="#before-book" class="hero-button reveal">Book Your Mini Session Now</a>--}}
        <a  href="https://yukoninspirations.pixieset.com/booking/fall-mini-session"
            target="_blank" rel="noopener" class="hero-button reveal">Book Your Mini Session Now</a>
    </div>
</section>

<section class="blogs-section mini-section">
    <div class="container">

        <div class="mini-intro reveal">
            <h2>What You’ll Love About Your Mini Session</h2>
            <p><em>From the moment you book to the moment you hold your photos, every detail is designed to make your portrait experience effortless, beautiful, and unforgettable.</em></p>
            <p class="note">
                Session Dates: <strong>August 25– September 9th</strong> — choose from morning golden hour (8:00–9:30 AM) or evening golden hour (5:30–8:30 PM) for the most flattering light and beautiful backdrops.
            </p>
        </div>

        <section class="static-thumbs">
            <div class="thumbs-container reveal">
                <div class="thumbs image1 reveal">
                    <img src="{{ asset('images/portfolio/family/13.jpg') }}" alt="">
                    <div class="overlay">
                        <span class="caption-title reveal">  8 Hand-Retouched Images</span>
                    </div>
                </div>

                <div class="thumbs reveal">
                    <img src="{{ asset('images/portfolio/family/15.jpg') }}" alt="">
                    <div class="overlay reveal">
                        <span class="caption-title reveal">One Stunning Whitehorse Location</span>
                        <span class="caption-desc reveal">chosen for its scenic beauty and perfect light by the photographer.</span>
                    </div>
                </div>

                <div class="thumbs image3 reveal">
                    <img src="{{ asset('images/portfolio/family/19.jpg') }}" alt="">
                    <div class="overlay reveal">
                        <span class="caption-title reveal">  Complimentary Style Session &amp; Style Guide</span>
                    </div>
                </div>

                <div class="thumbs image4 reveal">
                    <img src="{{ asset('images/portfolio/family/10.jpg') }}" alt="">
                    <div class="overlay reveal">
                        <span class="caption-title reveal">Professional, Storytelling Photography</span>
                    </div>
                </div>
            </div>
        </section>

    </div>
</section>

<section class="summer-gallery">
    <h2>See the Magic of Summer Sessions</h2>
    <p class="subtitle">
        A glimpse of the golden light, natural backdrops, and authentic moments we’ll capture together
        <br>— so you know exactly what to expect on your day.
    </p>

    <div class="gallery-grid">
        <img class="img1" src="{{ asset('images/portfolio/family/14.jpg') }}" alt="">
        <img class="img2" src="{{ asset('images/portfolio/family/15.jpg') }}" alt="">
        <img class="img3" src="{{ asset('images/portfolio/family/16.jpg') }}" alt="">
        <img class="img4" src="{{ asset('images/portfolio/family/17.jpg') }}" alt="">
        <img class="img5" src="{{ asset('images/portfolio/family/18.jpg') }}" alt="">
        <img class="img6" src="{{ asset('images/portfolio/family/19.jpg') }}" alt="">
        <img class="img7" src="{{ asset('images/portfolio/family/13.jpg') }}" alt="">
        <img class="img8" src="{{ asset('images/portfolio/family/12.jpg') }}" alt="">
    </div>
</section>

<section class="package-section reveal">
    <h2 class="reveal"><strong> Mini Session- $300 </strong></h2>
    <h2 class="reveal" style="font-weight: lighter">Your Mini Session Package Includes</h2>
    <p class="subtitle reveal">Everything you need for a beautiful, stress-free portrait experience.</p>

    <ul class="package-list reveal">
        <li>
            <strong class="reveal">25-Minute Portrait Session</strong>
            <span class="reveal">quick, relaxed, and full of genuine moments</span>
        </li>
        <li>
            <strong class="reveal">8 Hand-Retouched High-Resolution Image</strong>
            <span class="reveal">ready to print, share, and treasure</span>
        </li>
        <li>
            <strong class="reveal">Private Online Gallery</strong>
            <span class="reveal">easy viewing and downloading for you and your loved ones</span>
        </li>
        <li>
            <strong class="reveal">Complimentary Style Session + Style Guide</strong>
            <span class="reveal">personalized outfit advice to help you shine</span>
        </li>
        <li>
            <strong class="reveal">One Stunning Whitehorse Location</strong>
            <span class="reveal">handpicked for its beauty and perfect light</span>
        </li>
    </ul>
</section>




{{--<section id="pixieset-section" class="calendly-section">--}}
{{--    <h3 id="before-book" class="calendly-heading">Choose a Time That Fits Your Summer Schedule.</h3>--}}

{{--    <div class="booking-cta">--}}
{{--        <div class="booking-cta__card">--}}
{{--            <h4 class="booking-cta__title">Ready to reserve your spot?</h4>--}}
{{--            <p class="booking-cta__desc">--}}
{{--                Pick a date and time that works best for you. Booking takes less than a minute.--}}
{{--            </p>--}}

{{--            <a--}}
{{--                class="booking-cta__btn"--}}
{{--                href="https://yukoninspirations.pixieset.com/booking/fall-mini-session"--}}
{{--                target="_blank" rel="noopener"--}}
{{--            >--}}
{{--                Book Your Mini Session Now--}}
{{--            </a>--}}

{{--            <p class="booking-cta__alt">--}}
{{--                Already booked your mini-session?--}}
{{--                <a href="https://www.yukoninspirations.com/style-session" target="_blank" rel="noopener">--}}
{{--                    Schedule your complimentary Style Session--}}
{{--                </a>--}}
{{--            </p>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</section>--}}


<section id="before-book" class="booked-hero">
    <img class="img8" src="{{ asset('images/portfolio/family/12.jpg') }}" alt="">
    <div class="booked-content mini-h1">
        <h1 class="reveal">READY TO RESERVE YOUR SPOT?</h1>
        <a        href="https://yukoninspirations.pixieset.com/booking/fall-mini-session"
                  target="_blank" rel="noopener"
           class="hero-button reveal">BOOK YOUR MINI SESSION NOW</a>

        <p class="booking-cta__alt reveal">
            Already booked your mini-session?
            <a class="reveal" href="https://www.yukoninspirations.com/style-session" target="_blank" rel="noopener">
                Schedule your complimentary Style Session
            </a>
        </p>
    </div>
</section>

@include('layouts.footer')

<script>
    (function () {
        // fix: your section id has a trailing space in the markup — remove it.
        const pixi = document.getElementById('pixieset-section') || document.querySelector('#pixieset-section ');
        const confirmBlock = document.getElementById('custom-confirmation');
        const params = new URLSearchParams(location.search);

        if (params.get('confirmed') === '1') {
            if (pixi) pixi.style.display = 'none';
            if (confirmBlock) {
                confirmBlock.style.display = 'block';
                confirmBlock.scrollIntoView({ behavior: 'smooth' });
            }
        }
    })();
</script>

<script>
    (function () {
        const frame  = document.getElementById('pixieset-booking');
        const helper = document.getElementById('pixieset-helper');
        if (!frame || !helper) return;

        // 1) If the embed is slow to become interactive, show helper
        const LONG_LOAD_MS = 4000;
        let loaded = false;
        const slowTimer = setTimeout(() => { if (!loaded) helper.hidden = false; }, LONG_LOAD_MS);

        frame.addEventListener('load', () => {
            loaded = true;
            clearTimeout(slowTimer);
            // Note: even after 'load', some browsers will still block cookies later in the flow.
            // The helper stays available if it was already shown.
        });

        // 2) Proactively show helper for browsers that typically block 3rd-party cookies in iframes
        const ua = navigator.userAgent;
        const isSafari  = /^((?!chrome|android).)*safari/i.test(ua);
        const isFirefox = /firefox/i.test(ua);
        if (isSafari || isFirefox) helper.hidden = false;

        // (Optional) If you want the helper visible on mobile only:
        // if (window.matchMedia('(max-width: 768px)').matches) helper.hidden = false;
    })();
</script>

<script>
    // ---- elements used before booking starts ----
    const modal        = document.getElementById('policies-modal');
    const openBtn      = document.querySelector('.view-policies-btn');
    const continueBtn  = document.getElementById('continue-btn');
    const checkbox     = document.getElementById('agree-checkbox');
    const errorMsg     = document.getElementById('policy-error');
    const beforeSection= document.querySelector('.before-book-section');

    // ---- the TWO separate wrappers ----
    const flowCal = document.getElementById('booking-flow-cal');
    const flowPay = document.getElementById('booking-flow-pay');

    // open policies (guard in case the button isn't on this page)
    if (openBtn && modal) {
        openBtn.addEventListener('click', (e) => {
            e.preventDefault();
            modal.style.display = 'flex';
        });
    }

    // after agreeing to policies -> show Calendly (only)
    if (continueBtn) {
        continueBtn.addEventListener('click', () => {
            if (checkbox && !checkbox.checked) {
                if (errorMsg) errorMsg.style.display = 'block';
                return;
            }
            if (modal) modal.style.display = 'none';
            if (beforeSection) beforeSection.style.display = 'none';

            // reveal the Calendly wrapper, keep Payment hidden
            flowCal.classList.remove('flow-hidden');
            flowPay.classList.add('flow-hidden');

            flowCal.scrollIntoView({ behavior: 'smooth' });
        });
    }

    if (checkbox && errorMsg) {
        checkbox.addEventListener('change', () => {
            if (checkbox.checked) errorMsg.style.display = 'none';
        });
    }

    // Next -> hide Calendly, show Payment
    document.getElementById('next-btn')?.addEventListener('click', () => {
        flowCal.classList.add('flow-hidden');
        flowPay.classList.remove('flow-hidden');
        flowPay.scrollIntoView({ behavior: 'smooth' });
    });

    // Back -> hide Payment, show Calendly
    document.getElementById('back-btn')?.addEventListener('click', () => {
        flowPay.classList.add('flow-hidden');
        flowCal.classList.remove('flow-hidden');
        flowCal.scrollIntoView({ behavior: 'smooth' });
    });
</script>


@include('layouts.scripts')
</body>
</html>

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
        #before-book { scroll-margin-top: 80px; } /* adjust to your header height */

        .booking-flow { position:relative; overflow:hidden; width:100%; background-color: #eee9e2;}
        .booking-flow > .flow-slide {
            /* changed from position:absolute to relative  */
            position:relative;
            top:0; left:0; width:100%;
            transition:transform .45s ease;
        }
        .flow-hidden { display:none; }
        .slide-left  { transform: translateX(-100%); }
        .slide-reset { transform: translateX(0%); }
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
        <a href="#before-book" class="hero-button reveal">Book Your Mini Session Now</a>
    </div>
</section>

<section class="blogs-section mini-section">
    <div class="container">

        <div class="mini-intro reveal">
            <h2>What You’ll Love About Your Mini Session</h2>
            <p><em>From the moment you book to the moment you hold your photos, every detail is designed to make your portrait experience effortless, beautiful, and unforgettable.</em></p>
            <p class="note">
                Session Dates: <strong>August 15–30</strong> — choose from morning golden hour (8:00–9:30 AM) or evening golden hour (6:30–8:30 PM) for the most flattering light and beautiful backdrops.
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

<section class="before-book-section reveal" id="before-book">
    <h3 class="reveal">Before You Book:</h3>
    <p class="reveal">Please review and agree to our Mini Session Policies to ensure<br>
        your session runs smoothly from start to finish.</p>

    <a view class="view-policies-btn reveal">VIEW POLICIES</a>
</section>

<!-- Policies Modal -->
<div id="policies-modal" class="modal">
    <div class="modal-content">
        <h3>Yukon Inspirations Photography — Booking Policies</h3>
        <p class="subtitle">
            We are so excited to create beautiful images for you! Please take a moment to review our booking policies before securing your session. By booking, you acknowledge and agree to the following terms:
        </p>
        <ol class="policy-list">
            <li><strong>Booking & Payment</strong>
                <ul>
                    <li>Full payment is required at the time of booking to secure your spot.</li>
                    <li>Your session is not confirmed until payment is received.</li>
                </ul>
            </li>
            <li><strong>Photographer Cancellation</strong>
                <ul>
                    <li>If the photographer must cancel for any reason, you may choose to:<br>
                        Rebook for another available date, or Receive a full refund.</li>
                </ul>
            </li>
            <li><strong>Client Cancellation</strong>
                <ul>
                    <li>7 or more days before the session: Full refund.</li>
                    <li>Up to 24 hours before the session: 50% refund.</li>
                    <li>Less than 24 hours before the session: Refund is at the sole discretion of the photographer.</li>
                </ul>
            </li>
            <li><strong>Illness or Unforeseen Circumstances</strong>
                <ul>
                    <li>If you are ill or otherwise unable to attend, we will reschedule your session one time at no additional cost.</li>
                    <li>If a second rescheduling is required, a $100 rescheduling fee will apply.</li>
                </ul>
            </li>
            <li><strong>Image Selection & Delivery</strong>
                <ul>
                    <li>You will receive 8 fully edited images from your session.</li>
                    <li>Images are hand-selected by the photographer to ensure the highest artistic and technical quality.</li>
                    <li>Clients do not select their own images.</li>
                </ul>
            </li>
        </ol>

        <div style="margin-top:1.5rem;">
            <input type="checkbox" id="agree-checkbox">
            <label for="agree-checkbox">I have read and agree to the Mini Session Policies.</label>
            <p id="policy-error" style="color:#c00;font-size:.85rem;display:none;margin-top:.25rem;font-style:italic">
                Please agree to the policies before continuing.
            </p>
        </div>

        <button id="continue-btn" class="modal-close-btn">
            I AGREE & CONTINUE TO BOOKING FORM
        </button>
    </div>
</div>

{{-- Booking Flow (Calendly + Payment) --}}
{{-- Calendly wrapper --}}
<div id="booking-flow-cal" class="booking-flow flow-hidden">
    <section id="calendly-section" class="calendly-section">
        <h3 class="calendly-heading">Choose a Time That Fits Your Summer Schedule.</h3>
        <div class="calendly-inline-widget"
             data-url="https://calendly.com/yukoninspirations/mini-session-promotion"
             style="min-width:320px; height:700px"></div>
        <button id="next-btn" class="btn-submit" style="margin-top:1rem;">Next →</button>
    </section>
</div>

{{-- Payment wrapper (separate) --}}
<div id="booking-flow-pay" class="booking-flow flow-hidden">
    <section id="payment-section">
        @if(app()->environment('local'))
            <button class="btn-submit" id="fake-payment-btn">Proceed (Test)</button>
        @else
            <iframe src="https://yukoninspirations.systeme.io/minisessionbooking-8016216e"
                    style="border:none;width:100%;height:1200px"></iframe>
        @endif
        <button id="back-btn" class="btn-submit" style="margin-top:1rem;">← Back</button>
    </section>
</div>

@include('layouts.footer')
<script src="https://assets.calendly.com/assets/external/widget.js" async></script>

<style>
    /* simple show/hide */
    .flow-hidden { display: none; }
</style>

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

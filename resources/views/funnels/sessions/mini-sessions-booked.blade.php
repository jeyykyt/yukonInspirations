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

</head>
<body>

{{-- Navbar --}}
@include('layouts.header')


{{-- Hero Section --}}
<section class="hero mini-section " style="background-image: url('{{ asset('images/portfolio/family/14.jpg') }}');">
    <div class="hero-content hero-mini reveal">
        <h1 class="hero-title reveal">Summer Mini Sessions in Whitehorse – Aug 15 to 30</h1>
        <p class="hero-subtitle reveal"> Gorgeous portraits, quick & easy sessions, and stunning memories for your family.</p>
                <a href="#contact" class="hero-button reveal">Book Your Mini Session Now</a>
    </div>
</section>

<section class="blogs-section mini-section">
    <div class="container">

        {{-- ── Static 4‑thumb Preview ───────────────────────── --}}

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
                        <span class="caption-title reveal">                         Professional, Storytelling Photography
</span>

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
    <h2 class="reveal">Your Mini Session Package Includes</h2>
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

<section class="before-book-section reveal">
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

<!-- Calendly -->
<section class="calendly-section reveal">
    <h3 class="calendly-heading reveal">Choose a Time That Fits Your Summer Schedule.</h3>
    <div class="calendly-inline-widget"
         data-url="https://calendly.com/yukoninspirations/mini-session-promotion"
         style="min-width:320px; height:700px;">
    </div>
</section>

<!-- Payment -->
<!-- Payment (placeholder for local testing) -->
@if(app()->environment('local'))
    <button class="btn-submit" id="fake-payment-btn">Proceed (Test)</button>
@else
    <iframe src="https://yukoninspirations.systeme.io/minisessionbooking-8016216e"
            width="100%" height="1200vh" style="border:none;"></iframe>
@endif


<!-- Booking Info -->
<section class="booking-section">
    <div class="booking-container">
        <h2 class="booking-heading">Please fill out the form below.</h2>

        <div id="booking-feedback" style="margin-bottom:1rem;"></div>

        <form id="booking-form"
              action="{{ route('mini-session.submit') }}"
              method="POST"
              class="booking-form">
            @csrf

            <div class="form-group">
                <input type="text"
                       name="full_name"
                       placeholder="Full Name (First Name, Last Name)"
                       value="{{ old('full_name') }}"
                       required>
            </div>

            <div class="form-group">
                <input type="email"
                       name="user_email"
                       placeholder="Email Address"
                       value="{{ old('user_email') }}"
                       required>
            </div>

            <div class="form-group">
        <textarea name="people"
                  placeholder="The first names of the adults who will be in the photo and their relationship to you."
                  required>{{ old('people') }}</textarea>
            </div>

            <div class="form-group">
        <textarea name="kids_ages"
                  placeholder="The first names and ages of all children who will be in the photos.">{{ old('kids_ages') }}</textarea>
            </div>

            <div class="form-group">
        <textarea name="notes"
                  placeholder="What is your hope for this session? (location, photo use, colors, etc.)"
                  required>{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn-submit" style="margin-top:20px;">
                SUBMIT FORM
            </button>
        </form>
    </div>
</section>

<!-- Loading Modal -->
<div id="loading-modal" class="modal">
    <div class="modal-content">
        <div class="spinner" id="modal-spinner"></div>
        <div id="modal-message">Sending…</div>
        <button id="modal-close">Close</button>
    </div>
</div>

<!-- Booked Section -->
<section class="booked-hero">
    <img class="img8" src="{{ asset('images/portfolio/family/12.jpg') }}" alt="">
    <div class="booked-content">
        <h1 class="reveal">You're Booked!</h1>
        <p class="reveal">Thanks for booking your Mini Session. Your next step is to schedule your complimentary Style Session.</p>
        <a href="#" class="reveal">BOOK MY STYLE SESSION NOW</a>
    </div>
</section>

@include('layouts.footer')

<!-- Scripts -->
<script src="https://assets.calendly.com/assets/external/widget.js" async></script>

<script>
    const modal      = document.getElementById('policies-modal');
    const openBtn    = document.querySelector('.view-policies-btn');
    const continueBtn = document.getElementById('continue-btn');
    const checkbox   = document.getElementById('agree-checkbox');
    const errorMsg   = document.getElementById('policy-error');

    // open modal
    openBtn.addEventListener('click', (e) => {
        e.preventDefault();
        modal.style.display = 'flex';
    });

    // continue button
    continueBtn.addEventListener('click', () => {
        if (!checkbox.checked) {
            errorMsg.style.display = 'block';
        } else {
            modal.style.display = 'none';
        }
    });

    // hide error when user checks the box
    checkbox.addEventListener('change', () => {
        if (checkbox.checked) {
            errorMsg.style.display = 'none';
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form     = document.getElementById('booking-form');
        const feedback = document.getElementById('booking-feedback');
        const modal    = document.getElementById('loading-modal');
        const spinner  = document.getElementById('modal-spinner');
        const msg      = document.getElementById('modal-message');
        const closeBtn = document.getElementById('modal-close');

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            feedback.textContent = '';
            form.querySelector('button[type=submit]').disabled = true;

            // Show loading modal
            modal.style.display = 'flex';
            spinner.style.display = 'block';
            msg.textContent = 'Sending…';
            closeBtn.style.display = 'none';

            const data = new FormData(form);

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': data.get('_token'),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: data
                });

                if (!res.ok) throw res;

                const json = await res.json();
                spinner.style.display = 'none';
                msg.style.color = 'green';
                msg.textContent = json.message;
                closeBtn.style.display = 'inline-block';
                form.reset();

            } catch (err) {
                spinner.style.display = 'none';
                msg.style.color = 'red';

                if (err instanceof Response && err.status === 422) {
                    const body = await err.json().catch(() => null);
                    if (body?.errors) {
                        msg.innerHTML = Object.values(body.errors)
                            .flat()
                            .map(m => `<div>${m}</div>`)
                            .join('');
                    } else {
                        msg.textContent = 'Validation failed. Check your input.';
                    }
                } else {
                    msg.textContent = 'Oops—something went wrong. Please try again.';
                }

                closeBtn.style.display = 'inline-block';
            } finally {
                form.querySelector('button[type=submit]').disabled = false;
            }
        });

        // Close loading modal
        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form        = document.getElementById('booking-form'),
            feedback    = document.getElementById('booking-feedback'),
            modal       = document.getElementById('loading-modal'),
            spinner     = document.getElementById('modal-spinner'),
            msg         = document.getElementById('modal-message'),
            closeBtn    = document.getElementById('modal-close');

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            feedback.textContent = '';
            form.querySelector('button[type=submit]').disabled = true;

            // Show modal
            modal.style.display = 'flex';
            spinner.style.display = 'block';
            msg.textContent = 'Sending…';
            closeBtn.style.display = 'none';

            const data = new FormData(form);

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': data.get('_token'),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: data
                });

                if (!res.ok) throw res;
                const json = await res.json();

                // Success
                spinner.style.display = 'none';
                msg.style.color = 'green';
                msg.textContent = json.message;
                closeBtn.style.display = 'inline-block';
                form.reset();

            } catch (err) {
                // Error
                spinner.style.display = 'none';
                msg.style.color = 'red';

                if (err instanceof Response && err.status === 422) {
                    const body = await err.json().catch(() => null);
                    msg.innerHTML = body?.errors
                        ? Object.values(body.errors).flat().map(m=>`<div>${m}</div>`).join('')
                        : 'Validation failed. Check your input.';
                } else {
                    msg.textContent = 'Oops—something went wrong. Please try again.';
                }

                closeBtn.style.display = 'inline-block';
            } finally {
                form.querySelector('button[type=submit]').disabled = false;
            }
        });

        // Close modal
        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });
    });
</script>

@include('layouts.scripts')

</body>
</html>


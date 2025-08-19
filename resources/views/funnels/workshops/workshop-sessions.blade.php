{{-- resources/views/home.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yukon Inspirations</title>

    {{-- Font Awesome --}}
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-pViX6V0QYTXZ5a0jLoPEv8da5XQ5qz3DP2qR+5uyl6l2OZSB7/W6HVpl+oXsmhFuifFZx+53Xhc+zjXagBkK5g=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

    {{-- Your CSS files --}}
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/testimonials.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/investments.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/contacts.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mentoring.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/funnel-free-guide.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/booking_session.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Optional: ensure the [hidden] attribute truly hides sections even if some CSS overrides exist */
        [hidden] { display: none !important; }
        /* Optional: smooth reveal slide (basic) */
        .slide-left { transition: transform .35s ease, opacity .35s ease; }
        .is-hidden-slide { transform: translateX(20px); opacity: 0; }
    </style>
</head>
<body>

{{-- Navbar --}}
@include('layouts.header')

{{-- OFF-SCREEN: pre-render the funnel’s remote embed into this hidden DIV --}}
<div id="si_form_31922820" style="display:none; visibility:hidden;">
    <script
        id="form-script-tag-19760982"
        src="https://yukoninspirations.systeme.io/public/remote/page/31922820a29824c630edb8416703a357f511b8d9.js"
    ></script>
</div>

{{-- Hero Section --}}
<section
    class="hero-free-guide-image hero-portrait"
    style="background-image: url('{{ asset('prev-images/funnel/hero-portrait.jpg') }}');"
></section>
{{-- Booked Section (hidden by default, will be shown after close) --}}
<section class="booked-hero" style="display:none;">
    <img class="img8" src="{{ asset('images/portfolio/family/12.jpg') }}" alt="">
    <div class="booked-content">
        <h1 class="reveal">You're Booked!</h1>
        <p class="reveal">Thanks for booking your Mini Session. Your next step is to schedule your complimentary Style Session.</p>
        <a href="#" class="hero-button reveal">BOOK MY STYLE SESSION NOW</a>
    </div>
</section>


{{-- FORM SECTION --}}
<section class="booking-section" id="form-section">
    <div class="booking-container">
        <h2 class="booking-heading">Tell Us a Bit About You.</h2>

        {{-- feedback message holder --}}
        <div id="booking-feedback" style="margin-bottom:1rem;"></div>

        <form id="booking-form"
              action="{{ route('workshop-session.submit') }}"
              method="POST"
              class="booking-form">
            @csrf

            {{-- Full Name --}}
            <div class="form-group">
                <input
                    type="text"
                    name="full_name"
                    placeholder="Full Name (First Name, Last Name)"
                    value="{{ old('full_name') }}"
                    required
                >
            </div>

            {{-- Phone --}}
            <div class="form-group">
                <div class="input-with-icon">
                    <img src="{{ asset('images/canada-flag.svg') }}" alt="🇨🇦">
                    <input
                        type="tel"
                        name="phone"
                        placeholder="Phone Number"
                        value="{{ old('phone') }}"
                        inputmode="tel"
                        pattern="^((\+63|0)9\d{9}|(\+1)?\d{10})$"
                        title="Enter PH mobile (0XXXXXXXXXX or +63XXXXXXXXXX) or CA 10-digit (with or without +1)"
                        required
                    />
                </div>
            </div>

            {{-- Email --}}
            <div class="form-group">
                <input
                    type="email"
                    name="user_email"
                    placeholder="Your Email Address"
                    value="{{ old('user_email') }}"
                    required
                >
            </div>

            {{-- Address --}}
            <div class="form-group">
                <textarea
                    name="address"
                    placeholder="Where are you located? (City, Country)"
                >{{ old('address') }}</textarea>
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn-submit">RESERVE MY SPOT</button>
        </form>
    </div>
</section>

{{-- PAYMENT SECTION (initially hidden) --}}
<section class="booking-section booking-payment" id="payment-wrapper" hidden>
    <div class=" booking-payment">
        <h2 class="booking-heading">Secure Your Spot</h2>

        <section id="payment-section" class="flow-slide slide-left is-hidden-slide">
            @if(app()->environment('local'))
                <button class="btn-submit" id="fake-payment-btn">Proceed (Test)</button>
            @else
                <iframe
                    src="https://yukoninspirations.systeme.io/minisessionbooking-8016216e"
                    style="border:none;width:100%;height:1200px"
                ></iframe>
            @endif
            <button id="back-btn" class="btn-submit" style="margin-top:1rem;">← Back</button>
        </section>
    </div>
</section>

{{-- Loading Modal --}}
<div id="loading-modal" style="display:none;">
    <div class="modal-content">
        <div class="spinner" id="modal-spinner"></div>
        <div id="modal-message">Sending…</div>
        <button id="modal-close" style="display:none;">Close</button>
    </div>
</div>

{{-- Footer --}}
@include('layouts.footer')

{{-- Global scripts --}}
@include('layouts.scripts')
<script src="https://assets.calendly.com/assets/external/widget.js" async></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form           = document.getElementById('booking-form');
        const feedback       = document.getElementById('booking-feedback');
        const modal          = document.getElementById('loading-modal');
        const spinner        = document.getElementById('modal-spinner');
        const msg            = document.getElementById('modal-message');
        const closeBtn       = document.getElementById('modal-close');

        const formSection    = document.getElementById('form-section');
        const paymentWrap    = document.getElementById('payment-wrapper');
        const paymentSection = document.getElementById('payment-section');
        const backBtn        = document.getElementById('back-btn');
        const fakePay        = document.getElementById('fake-payment-btn');

        // --- Submit form via AJAX; on success show payment section ---
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            feedback.textContent = '';
            const submitBtn = form.querySelector('button[type=submit]');
            submitBtn.disabled = true;

            // Show modal
            modal.style.display = 'flex';
            spinner.style.display = 'block';
            msg.style.color = '';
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

                // Be tolerant: if server returns no JSON body, still proceed
                const json = await res.json().catch(() => ({ message: 'Saved!' }));

                // Success UI
                spinner.style.display = 'none';
                msg.style.color = 'green';
                msg.textContent = json?.message || 'Saved!';

                // Reveal payment and scroll after a short pause
                setTimeout(() => {
                    modal.style.display = 'none';

                    // Hide form, show payment
                    formSection.hidden = true;
                    paymentWrap.hidden = false;

                    // animate in payment (remove hidden slide class)
                    paymentSection.classList.remove('is-hidden-slide');

                    // Scroll into view
                    paymentWrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 350);

                // Reset form after successful submit
                form.reset();

            } catch (err) {
                spinner.style.display = 'none';
                msg.style.color = 'red';

                if (err instanceof Response && err.status === 422) {
                    const body = await err.json().catch(() => null);
                    msg.innerHTML = body?.errors
                        ? Object.values(body.errors).flat().map(m => `<div>${m}</div>`).join('')
                        : 'Validation failed. Check your input.';
                } else {
                    msg.textContent = 'Oops—something went wrong. Please try again.';
                }

                closeBtn.style.display = 'inline-block';
            } finally {
                submitBtn.disabled = false;
            }
        });

        // Close modal
        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
        });

        // Back to form
        if (backBtn) {
            backBtn.addEventListener('click', (e) => {
                e.preventDefault();
                // hide payment, show form
                paymentWrap.hidden = true;
                formSection.hidden = false;

                // reset animation class for next time
                paymentSection.classList.add('is-hidden-slide');

                formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        // Local-only test payment button
        if (fakePay) {
            fakePay.addEventListener('click', (e) => {
                e.preventDefault();
                alert('Test payment flow triggered (local env). You can replace this with a redirect if needed.');
                // Example: window.location.href = '{{ url("/booked-form") }}';
            });
        }
    });
</script>
</body>
</html>

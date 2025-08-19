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
{{--    <link rel="stylesheet" href="{{ asset('styles/blogs.css') }}">--}}
    <link rel="stylesheet" href="{{ asset('styles/funnel-free-guide.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/booking_session.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
<section class="hero-free-guide-content">
    <div class="container reveal">
        <h1 class="hero-title reveal">Let’s Begin Planning Your Portrait Session</h1>
        <p class="hero-subtitle reveal" style="font-weight: 500">
            Tell us a bit about what you’re dreaming up.
            We’ll review your <br>details and personally guide you to the session type that fits you best.        </p>

    </div>
</section>


<section class="booking-section">
    <div class="booking-container">
        <h2 class="booking-heading">Please fill out the form below.</h2>

        {{-- feedback message holder --}}
        <div id="booking-feedback" style="margin-bottom:1rem;"></div>

        <form id="booking-form"
              action="{{ route('booking.submit') }}"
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
            <!-- Email Input Field -->
            <div class="form-group">
                <input
                    type="email"
                    name="user_email"
                    placeholder="Your Email Address"
                    value="{{ old('user_email') }}"
                    required
                >
            </div>

            {{-- People & Kids Ages --}}
            <div class="form-row">
                <div class="form-group half">
                    <input
                        type="number"
                        name="people"
                        placeholder="Number of people in the session"
                        value="{{ old('people') }}"
                    >
                </div>
                <div class="form-group half">
                    <input
                        type="text"
                        name="kids_ages"
                        placeholder="Ages of children, if applicable"
                        value="{{ old('kids_ages') }}"
                    >
                </div>
            </div>

            {{-- Notes --}}
            <div class="form-group">
          <textarea
              name="notes"
              placeholder="What is your hope for this session? (location, photo use, colors, etc.)"
          >{{ old('notes') }}</textarea>
            </div>

            {{-- Date & Time --}}
            <div class="form-row">
                <div class="form-group half">
                    <!-- Label for Date -->
                    <label for="date" class="form-label">Preferred Date</label>
                    <div class="input-with-icon">
                        <i class="fas fa-calendar-alt"></i>
                        <input
                            type="date"
                            id="date"
                            name="date"
                            value="{{ old('date') }}"
                            required
                        >
                    </div>
                </div>
                <div class="form-group half">
                    <!-- Label for Time -->
                    <label for="time" class="form-label">Preferred Time</label>
                    <div class="input-with-icon">
                        <i class="fas fa-clock"></i>
                        <input
                            type="time"
                            id="time"
                            name="time"
                            value="{{ old('time') }}"
                            required
                        >
                    </div>
                </div>
            </div>
            {{-- Submit --}}
            <button type="submit" class="btn-submit">SUBMIT FORM</button>
        </form>
    </div>
</section>


<section class="founder-section">
    <div class="founder-container reveal">
        <div class="founder-image reveal">
            <img src="{{ asset('images/home/kristen.jpg') }}" alt="Kristen portrait">
        </div>
        <div class="founder-text reveal">
            <h2 class="founder-title reveal">Hi, I’m Kristen!</h2>
            <p class="founder-bio reveal">
                I am a passionate creative who loves telling stories through photography.
            </p>
            <p class="founder-bio reveal">
                Rooted in the wild beauty of the Yukon, my work blends photography with authenticity. Capturing the quiet glances, deep laughter, and timeless moments that shape who you are. Every session is hand crafted with intention, using locally sourced props and gowns, and set against the raw elegance of the Yukon’s landscapes.

        </div>
    </div>
</section>


<section class="gift-section reveal">
    <div class="gift-container reveal">
        <h2 class="gift-title reveal">Let’s Make This Happen</h2>
        <p class="gift-copy reveal">
            If you’re here, something in you is ready to be seen, to slow down, to tell your story in a meaningful way.
        </p> <p class="gift-copy reveal">
            These sessions are more than just photos. They’re a chance to honour who you are and where you are right now with presence, connection, and care.
        </p>
        <p class="gift-copy reveal">
            When you're ready, I’ll be here to guide you every step of the way.        </p>
        <p class="gift-emphasis reveal">Let’s create something <strong>beautiful</strong>, <strong>timeless</strong>, and <strong>true</strong>.
        </p>

    </div>
</section>

{{-- Loading Modal --}}
<div id="loading-modal">
    <div class="modal-content">
        <div class="spinner" id="modal-spinner"></div>
        <div id="modal-message">Sending…</div>
        <button id="modal-close">Close</button>
    </div>
</div>

{{-- Footer --}}
@include('layouts.footer')

{{-- Global scripts --}}
@include('layouts.scripts')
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
</body>
</html>










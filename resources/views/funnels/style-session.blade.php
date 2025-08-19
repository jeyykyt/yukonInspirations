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
    <link rel="stylesheet" href="{{ asset('styles/mini-sessions.css') }}">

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
    style="background-image: url('{{ asset('images/portfolio/couple/18.jpg') }}');"
></section>
<section class="hero-free-guide-content">
    <div class="container reveal">
        <h1 class="hero-title reveal">Let’s Plan Your Portrait Session Together.</h1>
        <p class="hero-subtitle reveal" style="font-weight: 500; margin-bottom: 5rem">
            Schedule your complimentary 30-minute Style Session below — whether you need help choosing outfits,
            <br> refining your vision, or just want to chat about ideas, we’re here to support you every step of the way.   </p>

    </div>
</section>

<section id="calendly-section" class="calendly-section">
    <h3 class="calendly-heading">Choose a Time That Fits Your Summer Schedule.</h3>
    <div class="calendly-inline-widget"
         data-url="https://calendly.com/yukoninspirations/mini-session-promotion"
         style="min-width:320px; height:700px"></div>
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
        <h2 class="gift-title reveal">Let’s begin with a conversation.</h2>
        <p class="gift-copy reveal">
            We’re here to make this experience feel easy, inspiring, and deeply personal
            <br>— from the first conversation to the final image.        </p>
        <p class="gift-emphasis reveal">
            <strong>No pressure, no perfection </strong>— just honest connection and thoughtful guidance every step of the way.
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


@include('layouts.footer')

{{-- Scripts --}}
@include('layouts.scripts')

<script src="https://assets.calendly.com/assets/external/widget.js" async></script>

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










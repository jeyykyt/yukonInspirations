{{-- resources/views/home.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yukon Inspirations</title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/testimonials.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/investments.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/contacts.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mentoring.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/blogs.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/booking_session.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mini-sessions.css') }}">
</head>
<body>

@include('layouts.header')

{{-- Hero Section --}}
<section class="hero mini-section" style="background-image: url('{{ asset('images/portfolio/family/14.jpg') }}');">
    <div class="hero-content hero-mini reveal">
        <h1 class="hero-title reveal">Summer Mini Sessions in Whitehorse – Aug 15 to 30</h1>
        <p class="hero-subtitle reveal">Gorgeous portraits, quick & easy sessions, and stunning memories for your family.</p>
    </div>
</section>

{{-- Booking Form Section (visible by default) --}}
<section class="booking-section">
    <div class="booking-container">
        <h2 class="booking-heading">Please fill out the form below to complete the booking process</h2>
        <div id="booking-feedback" style="margin-bottom:1rem;"></div>

        <form id="booking-form"
              action="{{ route('mini-session.submit') }}"
              method="POST"
              class="booking-form">
            @csrf

            <div class="form-group">
                <input type="text" name="full_name" placeholder="Full Name (First Name, Last Name)" value="{{ old('full_name') }}" required>
            </div>

            <div class="form-group">
                <input type="email" name="user_email" placeholder="Email Address" value="{{ old('user_email') }}" required>
            </div>

            <div class="form-group">
                <textarea name="people" placeholder="The first names of the adults who will be in the photo and their relationship to you." required>{{ old('people') }}</textarea>
            </div>

            <div class="form-group">
                <textarea name="kids_ages" placeholder="The first names and ages of all children who will be in the photos.">{{ old('kids_ages') }}</textarea>
            </div>

            <div class="form-group">
                <textarea name="notes" placeholder="What is your hope for this session? (location, photo use, colors, etc.)" required>{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn-submit" style="margin-top:20px;">SUBMIT FORM</button>
        </form>
    </div>
</section>

{{-- Loading / Success Modal --}}
<div id="loading-modal" class="modal">
    <div class="modal-content">
        <div class="spinner" id="modal-spinner"></div>
        <div id="modal-message">Sending…</div>
        <button id="modal-close">Close</button>
    </div>
</div>

{{-- Booked Section (hidden by default, will be shown after close) --}}
<section class="booked-hero" style="display:none;">
    <img class="img8" src="{{ asset('images/portfolio/family/12.jpg') }}" alt="">
    <div class="booked-content">
        <h1 class="reveal">You're Booked!</h1>
        <p class="reveal">Thanks for booking your Mini Session. Your next step is to schedule your complimentary Style Session.</p>
        <a href="{{ route('style-session') }}" class="hero-button reveal">BOOK MY STYLE SESSION NOW</a>
    </div>
</section>

@include('layouts.footer')

<script src="https://assets.calendly.com/assets/external/widget.js" async></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const form        = document.getElementById('booking-form');
        const feedback    = document.getElementById('booking-feedback');
        const modal       = document.getElementById('loading-modal');
        const spinner     = document.getElementById('modal-spinner');
        const msg         = document.getElementById('modal-message');
        const closeBtn    = document.getElementById('modal-close');

        form.addEventListener('submit', async function (e) {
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

        // When user clicks "Close" in the modal → hide hero and form, show the booked section
        closeBtn.addEventListener('click', () => {
            modal.style.display = 'none';
            document.querySelector('.hero.mini-section').style.display = 'none';
            document.querySelector('.booking-section').style.display = 'none';
            document.querySelector('.booked-hero').style.display  = 'block';
        });
    });
</script>

@include('layouts.scripts')
</body>
</html>

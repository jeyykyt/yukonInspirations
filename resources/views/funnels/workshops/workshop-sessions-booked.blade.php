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
<section class="hero hero-booked-workshop" style="background-image: url('{{ asset('images/portfolio/family/4.jpg') }}');">
    <div class="hero-content hero-mini reveal" style="margin-top: 7rem">
        <h1 class="hero-title reveal" style="font-style: italic">You’re In!</h1>
        <p class="hero-subtitle reveal" style="font-style: italic">
            Thank you for reserving your seat. Your spot has been confirmed, and we’re so excited <br>
            to welcome you to Whitehorse in September.
<br> <br>
            You’ll receive a detailed welcome email in a few minutes with next steps, packing tips, and how to prepare.
        <br>    If you added any optional sessions, you’ll also get a follow-up to schedule them.
        </p>

        <p class="hero-subtitle reveal">

        </p>
        <a
            href="https://mail.google.com/mail/u/0/#search/{{ urlencode('subject:\"Your Workshop Session Reserve Confirmation\" from:' . config('mail.from.address')) }}"
            target="_blank" rel="noopener"
            class="hero-button reveal"
        >
            VIEW CONFIRMATION EMAIL
        </a>


    </div>
</section>






@include('layouts.scripts')
</body>
</html>

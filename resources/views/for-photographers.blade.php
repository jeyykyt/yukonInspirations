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


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- 1) Resolve the hostname early -->
    <!-- Prefetch the static.systeme.io domain -->
    <link rel="dns-prefetch" href="//static.systeme.io">

    <!-- Preload the core embed script so it's fetched on page load -->
    <link
        rel="preload"
        as="script"
        href="https://static.systeme.io/js/embed/form.js"
    />


</head>
<body>

{{-- Navbar --}}
@include('layouts.header')


{{-- Hero Section --}}
<section class="hero hero-photographers" style="background-image: url('{{ asset('images/home/home-bg.jpg') }}');">
    <div class="hero-content reveal">
        <h1 class="hero-title reveal">MENTORING AND COURSES</h1>
        <p class="hero-subtitle reveal">LEARN THE ART, AND THE HEART <br> BEHIND TIMELESS PORTRAITURE.</p>
        <a href="{{ route('free-guide') }}" class="hero-button reveal">GET FREE RESOURCES</a>
    </div>
</section>

{{-- Welcome Section --}}
<section class="welcome">
    <div class="welcome-container">
        <div class="welcome-image reveal">
            <img src="{{ asset('images/home/kristen.jpg') }}" alt="Kristen portrait">
        </div>
        <div class="welcome-text reveal">
            <h2 class="reveal">Welcome!</h2>
            <p>I'm Kristen, a portrait photographer and mentor based in Whitehorse, Yukon, with over a decade of experience creating timeless memories for my clients. My journey has been a blend of professional training and self-taught exploration, driven by a deep love for capturing connection and telling meaningful stories through imagery. As a teacher, I'm passionate about meeting students exactly where they’re at. I believe learning should feel encouraging, hands-on, and personal, and I’m here to help you grow with confidence, creativity, and purpose.
            </p>

        </div>
    </div>
</section>


{{-- Three‑Panel Features --}}
<section class="features-grid">
    <a href="{{ route('mentoring') }}" class="feature-item">
        <img src="{{ asset('images/photographers/mentoring.jpg') }}" alt="mentoring">
        <div class="feature-overlay">
            <h3 class="reveal">Mentorship</h3>
            <p class="reveal">ONLINE OR IN PERSON</p>
        </div>
    </a>

    <a href="{{ route('online') }}" class="feature-item">
        <img src="{{ asset('images/home/session-pic.jpg') }}" alt="online courses">
        <div class="feature-overlay">
            <h3 class="reveal">Online Courses</h3>
            <p class="reveal">BEGINNER COURSES WITH COMPANY</p>
        </div>
    </a>

    <a href="{{ route('workshops') }}" class="feature-item">
        <img src="{{ asset('images/photographers/workshop.jpg') }}" alt="workshops">
        <div class="feature-overlay">
            <h3 class="reveal">Workshops</h3>
            <p class="reveal">IN PERSON IMMERSIVE LEARNING</p>
        </div>
    </a>
</section>


@include('layouts.footer')

{{-- Scripts --}}
@include('layouts.scripts')

</body>
</html>

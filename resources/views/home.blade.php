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
</head>
<body>

{{-- Navbar --}}
@include('layouts.header')


{{-- Hero Section --}}
<section class="hero hero-home" style="background-image: url('{{ asset('images/home/home-bg.jpg') }}');">
    <div class="hero-content reveal">
        <h1 class="hero-title reveal">TIMELESS PORTRAITS</h1>
        <p class="hero-subtitle reveal">INSPIRED BY THE BEAUTY OF THE NORTH</p>
        @include('comp.sched-session-button')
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
            <p>My name is Kristen, and I am a passionate creative who loves telling stories through photography.</p>
            <p>
                Rooted in the wild beauty of the Yukon, my work blends photography with authenticity. Capturing the quiet
                glances, deep laughter, and timeless moments that shape who you are. Every session is hand crafted with
                intention, using locally sourced props and gowns, and set against the raw elegance of the Yukon’s landscapes.
            </p>
        </div>
    </div>
</section>


{{-- Three‑Panel Features --}}
<section class="features-grid">
    <a href="{{ route('testimonials') }}" class="feature-item">
        <img src="{{ asset('images/home/Lukiah-102-2.jpg') }}" alt="Testimonials">
        <div class="feature-overlay">
            <h3 class="reveal">Testimonials</h3>
            <p class="reveal">SEE WHAT OTHERS ARE SAYING</p>
        </div>
    </a>

    <a href="{{ route('portfolio') }}" class="feature-item">
        <img src="{{ asset('images/home/father-daughter.jpg') }}" alt="Portfolio">
        <div class="feature-overlay">
            <h3 class="reveal">Portfolio</h3>
            <p class="reveal">CHECKOUT MY WORK</p>
        </div>
    </a>

    <a href="{{ route('investments') }}" class="feature-item">
        <img src="{{ asset('images/home/session-pic.jpg') }}" alt="Session Details">
        <div class="feature-overlay">
            <h3 class="reveal">Session Details</h3>
            <p class="reveal">PLANNING AND INVESTMENTS</p>
        </div>
    </a>
</section>

<section class="blog-section">
    <div class="blog-grid">
        @foreach($latestBlogs as $blog)
            <div
                class="blog-card"
            >
                <div class="blog-bg"
                     style="background-image: url('{{ asset($blog->image_path) }}')">
                </div>

                <div class="blog-overlay">
                    <h3 class="reveal">{{ $blog->title }}</h3>
                    <p class="reveal">
                        {{ Str::limit($blog->description, 100) }}
                    </p>
                    <div class="reveal">
                        <a href="{{ route('blogs.show', $blog->slug) }}" class="reveal read-more-btn">Read More</a>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>



@include('layouts.footer')

{{-- Scripts --}}
@include('layouts.scripts')


</body>
</html>

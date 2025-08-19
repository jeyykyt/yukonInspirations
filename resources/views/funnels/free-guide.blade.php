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
    <link rel="stylesheet" href="{{ asset('styles/funnel-free-guide.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

{{-- Navbar --}}
@include('layouts.header')


{{-- Hero Section --}}
<section class="hero hero-blogs" style="background-image: url('{{ asset('images/funnel/free-guide-hero.jpg') }}');">
    <div class="hero-content reveal">
        <h1 class="hero-title reveal">STORIES</h1>
        <p class="hero-subtitle reveal">A space for stories, guidance, and glimpses behind the lens — where Northern light meets soulful portraiture, <br> and every post invites you into the heart of the work.</p>
        <a href="#contact" class="hero-button reveal">READ MORE</a>
    </div>
</section>

<section class="blogs-section">
    <div class="container">




        @include('funnels.funnel-content.free-guide-content')

    </div>
</section>

@include('layouts.footer')

{{-- Scripts --}}
@include('layouts.scripts')

</body>
</html>


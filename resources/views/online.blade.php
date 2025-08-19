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
<section class="hero hero-invest" style="background-image: url('{{ asset('images/investments/hero.jpg') }}');">
    <div class="hero-content reveal">
        <h1 class="hero-title reveal">ONLINE COURSES</h1>
        <p class="hero-subtitle reveal">LEARN WITH PURPOSE. GROW WITH GUIDANCE</p>
{{--        <a href="{{ route('free-guide') }}" class="hero-button reveal">GET FREE RESOURCES</a>--}}
        <h1 class="hero-title reveal" style="font-style:italic">COMING SOON!</h1>

    </div>
</section>

@include('layouts.mentoring.mentoring-content')


{{--@include('layouts.footer')--}}

{{-- Scripts --}}
@include('layouts.scripts')

</body>
</html>


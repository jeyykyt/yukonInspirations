{{-- resources/views/home.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yukon Inspirations</title>
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/testimonials.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/portfolio.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/investments.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/contacts.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mentoring.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/blogs.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/port2.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/workshops.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mini-sessions.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>

       .price-button{
           color:white !important;
           background-color: transparent !important;
           border-color: #eae6df !important;
       }
        .price-button:hover{
            color: black !important;
            background: white !important;
            border-color: white !important;

        }

    </style>

</head>
<body>

{{-- Navbar --}}
@include('layouts.header')


{{-- Hero Section --}}
<section class="hero hero-workshop" style="background-image: url('{{ asset('images/workshops/hero-workshops.jpg') }}');">
    <div class="hero-content reveal">
        <h1 class="hero-title reveal" >A Soulful Photography Workshop Rooted in Nature</h1>
        <p class="hero-subtitle portfolio-title reveal ">September 19th and 20th 2025 · Whitehorse, Yukon · Limited to 20 seats</p>
{{--        <a href="{{ route('workshop-session') }}" class="hero-button reveal">--}}
{{--            RESERVE YOUR SPOT--}}
{{--        </a>--}}
        <a href="https://www.eventbrite.com/e/1625332034869?aff=oddtdtcreator"
           class="hero-button reveal"
           target="_blank" rel="noopener">
            RESERVE YOUR SPOT
        </a>
    </div>
</section>

@include('layouts.workshops.workshops-content')


@include('layouts.footer')

{{-- Scripts --}}
@include('layouts.scripts')

</body>
</html>

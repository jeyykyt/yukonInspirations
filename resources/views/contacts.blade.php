
{{-- resources/views/home.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yukon Inspirations</title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/testimonials.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/investments.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/booking_session.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/contacts.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mentoring.css') }}">




    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


</head>
<body>

{{-- Navbar --}}
@include('layouts.header')


{{-- Hero Section --}}
<section class="hero hero-contact" style="background-image: url('{{ asset('images/investments/2boys.jpg') }}');">
    <div class="hero-content reveal">
        <h1 class="hero-title reveal" >CONTACT US</h1>
        <p class="hero-subtitle reveal">LET'S BRING YOUR STORIES TO LIFE; ONE BEAUTIFUL IMAGE AT A TIME.</p>
        @include('comp.sched-session-button')
    </div>
</section>

@include('layouts.contacts.contacts-content')
@include('layouts.footer')

{{-- Scripts --}}
@include('layouts.scripts')

</body>
</html>

{{-- resources/views/home.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yukon Inspirations</title>
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/testimonials.css') }}">

</head>
<body>

{{-- Navbar --}}
@include('layouts.header')


{{-- Hero Section --}}
<section class="hero" style="background-image: url('{{ asset('images/home/home-bg.jpg') }}');">
    <div class="hero-content">
        <h1 class="hero-title reveal">TIMELESS PORTRAITS</h1>
        <p class="hero-subtitle reveal">INSPIRED BY THE BEAUTY OF THE NORTH</p>
        <a href="#contact" class="hero-button reveal">SCHEDULE A SESSION</a>
    </div>
</section>



@include('layouts.footer')

{{-- Scripts --}}
<script>
    // Menu open/close
    const openMenu = document.getElementById('open-menu');
    const closeMenu = document.getElementById('close-menu');
    const navContainer = document.getElementById('nav-container');
    openMenu.addEventListener('click', () => navContainer.classList.add('open'));
    closeMenu.addEventListener('click', () => navContainer.classList.remove('open'));

    // Scroll‑reveal
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    reveals.forEach(el => observer.observe(el));

    document.querySelectorAll('.dropdown > a').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            link.parentElement.classList.toggle('open');
        });
    });

    if (window.innerWidth <= 768) {
        document.querySelectorAll('.footer-dropdown > a').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();                       // prevent jump
                link.parentElement.classList.toggle('open');
            });
        });
    }
</script>

</body>
</html>

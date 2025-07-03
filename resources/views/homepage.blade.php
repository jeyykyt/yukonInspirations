<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Yukon Inspirations</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="{{ asset('styles/landing.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@400;600&family=Merriweather:wght@700&display=swap" rel="stylesheet">

</head>
<body>

{{-- HEADER --}}
<header class="header">
    <div class="container header-inner">
        {{-- Logo --}}
        <a href="/" class="logo">
            <img src="{{ asset('images/yukonLogo.png') }}" alt="Yukon Inspirations">
        </a>

{{--         Hamburger toggle (hidden on desktop)--}}
                <button class="nav-toggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

{{--         Navigation--}}
                <nav class="nav">
                    <ul class="nav-list">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">Portfolio</a></li>
                        <li><a href="#">About</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </nav>
    </div>
</header>


{{-- HERO --}}
<section class="hero" style="background-image: url('{{ asset('images/hero-bg.jpg') }}')">
    <div class="overlay"></div>
    <div class="container hero-inner">
        <h1>Story Rich Portraits

        </h1>
        <h1>
            Inspired By The North
        </h1>

        {{--        <p class="subtitle">Create heirlooms. Build a legacy.</p>--}}
        {{--        <p class="hero-text">--}}
        {{--            At Yukon Inspirations Inc., we create timeless legacy portraits for families and travelers in the Yukon — and empower photographers worldwide to build profitable, purpose‑driven businesses.--}}
        {{--        </p>--}}

        <a href="https://www.yukoninspirations.com/portraitsessionbooking" class="btn">
            Book a Session
        </a>
    </div>
</section>

{{-- GALLERY --}}
<section class="gallery">
    <div class="container">

        <div class="gallery-intro">
            <p>“We tell your story through art.”</p>
        </div>


        <div class="gallery-grid">
            @for ($i = 1; $i <= 12; $i++)
                <div class="gallery-item">
                    <img src="{{ asset("images/carousel/{$i}.jpg") }}" alt="Portrait {{ $i }}">
                </div>
            @endfor
        </div>
    </div>
</section>

{{-- LIGHTBOX --}}
<div id="lightbox" class="lightbox">
    <span class="close">&times;</span>
    <img class="lightbox-img" src="" alt="">
    <span class="prev">&#10094;</span>
    <span class="next">&#10095;</span>
</div>

{{-- FOOTER --}}
@include('layouts.footer')


{{-- LIGHTBOX SCRIPT --}}
<script>
    (function(){
        // Hamburger Menu Toggle
        const navToggle = document.querySelector('.nav-toggle');
        const navMenu = document.querySelector('.nav');

        navToggle.addEventListener('click', () => {
            navToggle.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        // Header scroll effect
        const header = document.querySelector('.header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Gallery Lightbox (Your existing code is great!)
        const imgs = Array.from(document.querySelectorAll('.gallery-item img'));
        const lightbox = document.getElementById('lightbox');
        const lbImg = lightbox.querySelector('.lightbox-img');
        let current = 0;

        function show(i){
            current = i;
            lbImg.src = imgs[i].src;
            lbImg.alt = imgs[i].alt;
            lightbox.style.display = 'flex';
        }
        imgs.forEach((img,i)=>img.addEventListener('click',()=>show(i)));

        lightbox.addEventListener('click', e=>{
            if(e.target===lightbox||e.target.classList.contains('close'))
                lightbox.style.display='none';
        });

        lightbox.querySelector('.prev').onclick = e=>{
            e.stopPropagation();
            show((current-1+imgs.length)%imgs.length);
        };
        lightbox.querySelector('.next').onclick = e=>{
            e.stopPropagation();
            show((current+1)%imgs.length);
        };
        document.onkeydown = e=>{
            if(lightbox.style.display!=='flex') return;
            if(e.key==='ArrowLeft') lightbox.querySelector('.prev').click();
            if(e.key==='ArrowRight') lightbox.querySelector('.next').click();
            if(e.key==='Escape') lightbox.style.display='none';
        };

        // Back to Top Button (Your existing code is great!)
        const btn = document.getElementById('backToTop');
        if (btn) { // Check if the button exists before adding listeners
            btn.classList.add('hidden');
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 200) {
                    btn.classList.remove('hidden');
                } else {
                    btn.classList.add('hidden');
                }
            });
            btn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    })();
</script>

</body>
</html>

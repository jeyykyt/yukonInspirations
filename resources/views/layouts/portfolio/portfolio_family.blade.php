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

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


</head>
<body>

{{-- Navbar --}}
@include('layouts.header')


{{-- Hero Section --}}
<section class="hero hero-family" style="background-image: url('{{ asset('images/portfolio/family/7.jpg') }}');">
    <div class="hero-content reveal">
        <h1 class="hero-title reveal testimonial-title" >FAMILIES AND CHILDREN</h1>
        <p class="hero-subtitle portfolio-title reveal ">CAPTURING CONNECTION AND PRESERVING STORIES
            <br>ONE MEANINGFUL IMAGE AT A TIME</p>
        @include('comp.sched-session-button')
    </div>
</section>

{{-- GALLERY --}}
<section class="gallery">
    <div class="container">

        <div class="gallery-intro reveal">
            <p style="text-align: center">“Legacy portraits that last generations.”</p>
        </div>


        <div class="gallery-grid-couple">
            @for ($i = 1; $i <= 19; $i++)
                <div class="gallery-item-couple">
                    <img src="{{ asset("images/portfolio/family/{$i}.jpg") }}" alt="Portrait {{ $i }}">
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


@include('layouts.footer')

{{-- Scripts --}}
@include('layouts.scripts')
<script>
    (function(){
        const imgs = Array.from(document.querySelectorAll('.gallery-item-couple img'));
        const lightbox = document.getElementById('lightbox');
        const lbImg = lightbox.querySelector('.lightbox-img');
        let current = 0;

        function show(i){
            current = i;
            lbImg.src = imgs[i].src;

            /* SEO: Add the descriptive alt text to the lightbox image as well for accessibility. */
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
    })();

    // document.querySelector('.nav-toggle').addEventListener('click', () => {
    //     document.querySelector('.nav-list').classList.toggle('open');
    // });

    (function(){
        const btn = document.getElementById('backToTop');
        // hide on load
        btn.classList.add('hidden');

        // show/hide on scroll
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 200) {
                btn.classList.remove('hidden');
            } else {
                btn.classList.add('hidden');
            }
        });

        // smooth scroll to top
        btn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    })();

</script>

</body>
</html>

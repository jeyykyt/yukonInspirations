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
<section class="hero hero-blogs" style="background-image: url('{{ asset('images/portfolio/fam_children.jpg') }}');">
    <div class="hero-content reveal">
        <h1 class="hero-title reveal">STORIES</h1>
        <p class="hero-subtitle reveal">A space for stories, guidance, and glimpses behind the lens — where Northern light meets soulful portraiture, <br> and every post invites you into the heart of the work.</p>
{{--        <a href="#contact" class="hero-button reveal">READ MORE</a>--}}
    </div>
</section>

<section class="blogs-section">
    <div class="container">

        {{-- ── Static 4‑thumb Preview ───────────────────────── --}}
        <section class="static-thumbs">
            <div class="thumbs-container reveal">

                {{-- Northern Stories --}}
                <div class="thumb reveal thumb1">
                    <a href="{{ route('blogs.index', 'northern-stories') }}">
                        <img
                            src="{{ asset('images/blogs/1.jpg') }}"
                            alt="Northern Stories"
                        >
                        <span class="thumb-caption">Northern Stories</span>
                    </a>
                </div>

                {{-- Family Sessions --}}
                <div class="thumb reveal">
                    <a href="{{ route('blogs.index', 'family-sessions') }}">
                        <img
                        src="{{ asset('images/home/Lukiah-102-2.jpg') }}"
                            alt="Family Sessions"
                        >
                        <span class="thumb-caption">Family Sessions</span>
                    </a>
                </div>

                {{-- Connection & Adventure (Couples) --}}
                <div class="thumb reveal thumb3">
                    <a href="{{ route('blogs.index', 'couples') }}">
                        <img
                            src="{{ asset('images/portfolio/couple/7.jpg') }}"
                            alt="Connection & Adventure"
                        >
                        <span class="thumb-caption">Connection &amp; Adventure</span>
                    </a>
                </div>

                {{-- Generational Portraits --}}
                <div class="thumb reveal">
                    <a href="{{ route('blogs.index', 'generational-portraits') }}">

                        <img
                            src="{{ asset('images/investments/3.jpg') }}"
                            alt="Generational Portraits"
                        >
                        <span class="thumb-caption">Generational Portraits</span>
                    </a>
                </div>

            </div>
        </section>





        @include('layouts.blogs.blogs-content', ['blogs'=> $blogs])

    </div>
</section>

@include('layouts.footer')

{{-- Scripts --}}
@include('layouts.scripts')

</body>
</html>

{{--<section class="static-thumbs">--}}
{{--    <div class="thumbs-container reveal">--}}
{{--        <div class="thumb reveal">--}}
{{--            <a href="#link1"><img src="{{ asset('images/carousel/11.jpg') }}" alt="Caption 1"></a>--}}
{{--        </div>--}}
{{--        <div class="thumb reveal">--}}
{{--            <a href="#link2"><img src="{{ asset('images/carousel/11.jpg') }}" alt="Caption 2"></a>--}}
{{--        </div>--}}
{{--        <div class="thumb reveal">--}}
{{--            <a href="#link3"><img src="{{ asset('images/carousel/11.jpg') }}" alt="Caption 3"></a>--}}
{{--        </div>--}}
{{--        <div class="thumb reveal">--}}
{{--            <a href="#link4"><img src="{{ asset('images/carousel/11.jpg') }}" alt="Caption 4"></a>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</section>--}}

{{-- ── Category Filter Bar ─────────────────── --}}
{{--<nav class="blog-categories reveal">--}}
{{--    <div class="category-label reveal"> Categories </div>--}}
{{--    <ul class="category-list reveal" >--}}
{{--        <li>--}}
{{--            <a href="{{ route('blogs.index') }}"--}}
{{--               class="{{ is_null($category) ? 'active' : '' }}">--}}
{{--                All--}}
{{--            </a>--}}
{{--        </li>--}}
{{--        @foreach($categories as $cat)--}}
{{--            <li>--}}
{{--                <a href="{{ route('blogs.index', $cat->slug) }}"--}}
{{--                   class=" {{ optional($category)->id === $cat->id ? 'active' : '' }}">--}}
{{--                    {{ $cat->name }}--}}
{{--                </a>--}}
{{--            </li>--}}
{{--        @endforeach--}}
{{--    </ul>--}}
{{--</nav>--}}

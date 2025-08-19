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
@php
    $content = $blog->excerpt;
    $words = explode(' ', $content);
    $firstPart  = implode(' ', array_slice($words, 0, 100));
    $secondPart = implode(' ', array_slice($words, 100));
@endphp


{{-- Hero Section --}}
<section class="hero hero-blogs" style="background-image: url('{{ asset($blog->image_path) }}');">
    <div class="hero-content reveal">
        <h1 class="hero-title reveal">{{ $blog->title }}</h1>
        <p class="hero-subtitle reveal">{{ $blog->description }}</p>
    </div>
</section>

<section class="blog-section blog-section-indi ">
    <div class="container">
        <p class="hero-subtitle text-sub reveal">{{ $blog->description }}</p>

        <!-- First part with paragraph breaks -->
        <p class="story-text reveal">{!! nl2br(e($firstPart)) !!}</p>

        <!-- Floating image -->
        @if($blog->first_image_path)
            <div class="image-wrap reveal">
                <img src="{{ asset($blog->first_image_path) }}" alt="">
            </div>
        @endif

        <!-- Second part with paragraph breaks -->
        <p class="story-text reveal">{!! nl2br(e($secondPart)) !!}</p>

        <!-- Bottom image -->
        @if($blog->second_image_path)
            <div class="image-wrap-bottom reveal">
                <img src="{{ asset($blog->second_image_path) }}" alt="">
            </div>
        @endif

    </div>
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

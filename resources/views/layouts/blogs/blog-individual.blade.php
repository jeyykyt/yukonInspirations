{{-- resources/views/home.blade.php --}}
@php use Illuminate\Support\Str; @endphp
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $blog->meta_title ?: $blog->title }}</title>

    <link rel="canonical" href="{{ route('blogs.show', $blog->slug) }}"/>

    <meta name="description"
          content="{{ $blog->meta_description ?: Str::limit(strip_tags($blog->excerpt ?: $blog->description), 160) }}"/>

    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $blog->meta_title ?: $blog->title }}">
    <meta property="og:description"
          content="{{ $blog->meta_description ?: Str::limit(strip_tags($blog->excerpt ?: $blog->description), 160) }}">
    <meta property="og:url" content="{{ route('blogs.show', $blog->slug) }}">
    <meta property="og:image" content="{{ asset($blog->image_path) }}">
    @if(optional($blog->published_at)->isValid())
        <meta property="article:published_time" content="{{ $blog->published_at->toAtomString() }}">
    @endif
    @if($blog->category && $blog->category->name)
        <meta property="article:section" content="{{ $blog->category->name }}">
    @endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $blog->meta_title ?: $blog->title }}">
    <meta name="twitter:description"
          content="{{ $blog->meta_description ?: Str::limit(strip_tags($blog->excerpt ?: $blog->description), 160) }}">
    <meta name="twitter:image" content="{{ asset($blog->image_path) }}">

    {{-- Base styles --}}
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/testimonials.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/investments.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/contacts.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mentoring.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/blogs.css') }}">
    {{-- Page-specific gallery styles --}}
    <link rel="stylesheet" href="{{ asset('styles/blog-individual.css') }}">

    {{-- JSON-LD Article --}}
    @php
        $heroAlt     = $blog->hero_alt ?: $blog->title;
        $excerptText = $blog->meta_description ?: Str::limit(strip_tags($blog->excerpt ?: $blog->description), 200);
        $imagesJson  = collect([$blog->image_path])
            ->merge(($blog->images ?? collect())->pluck('image_path')->all() ?? [])
            ->filter()->map(fn($p)=>asset($p))->values()->all();
        $keywords    = method_exists($blog,'allSeoKeywords') ? implode(', ', $blog->allSeoKeywords()) : '';
    @endphp
    <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"Article",
          "headline": @json($blog->meta_title ?: $blog->title),
      "description": @json($excerptText),
      "image": @json($imagesJson),
      "mainEntityOfPage": {"@type":"WebPage","@id": @json(route('blogs.show', $blog->slug))},
      "datePublished": @json(optional($blog->published_at)->toAtomString()),
      "articleSection": @json($blog->category->name ?? null),
      "keywords": @json($keywords)
        }
    </script>

    {{-- Lightbox CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css"/>
</head>
<body>

@include('layouts.header')



{{-- Hero (background) --}}
{{-- ===== HERO (per-post configurable) ===== --}}
@php
    // Image sources
    $bgDesktop = $blog->image_path ? asset($blog->image_path) : asset('images/placeholder-hero.jpg');
    $bgMobile  = asset($blog->hero_mobile_image_path ?: $blog->image_path);

    // Controls (with safe defaults)
    $posX     = (float)($blog->hero_pos_x      ?? 50);      // 0–100
    $posY     = (float)($blog->hero_pos_y      ?? 50);      // 0–100
    $overlay  = (float)($blog->hero_overlay    ?? 0.35);    // 0–1
    $hDesk    =           $blog->hero_h_desktop ?? '70vh';
    $hMob     =           $blog->hero_h_mobile  ?? '60vh';
    $hAlign   =           $blog->hero_h_align   ?? 'center'; // left|center|right
    $vAlign   =           $blog->hero_v_align   ?? 'middle'; // top|middle|bottom
    $txtColor =           $blog->hero_text_color?? '#ffffff';
@endphp

<section class="hero hero-blogs hero-blog-indi"
         style="
           --bg-desktop: url('{{ $bgDesktop }}');
           --bg-mobile:  url('{{ $bgMobile }}');
           --pos-x: {{ $posX }}%;
           --pos-y: {{ $posY }}%;
           --overlay: {{ $overlay }};
           --hero-h-desktop: {{ $hDesk }};
           --hero-h-mobile:  {{ $hMob }};
         ">
    <div class="hero-content reveal align-x-{{ $hAlign }} align-y-{{ $vAlign }}" style="color: {{ $txtColor }};">
        <h1 class="hero-title reveal">{{ $blog->title }}</h1>

        @if($blog->description)
            <p class="hero-subtitle reveal">{{ $blog->description }}</p>
        @endif

        <div class="post-meta-mini reveal">
            @if($blog->category && $blog->category->name)
                <span>{{ $blog->category->name }}</span>
            @endif
            @if($blog->published_at)
                <span> • {{ $blog->published_at->format('M j, Y') }}</span>
            @endif
            @if($blog->name || $blog->location)
                <span> • {{ $blog->name }}@if($blog->name && $blog->location) — @endif{{ $blog->location }}</span>
            @endif
        </div>
    </div>
</section>
{{-- ===== /HERO ===== --}}


<section class="blog-section blog-section-indi">
    <div class="container">
        @if($blog->description)
            <p class="hero-subtitle text-sub reveal">{{ $blog->description }}</p>
        @endif

            @php
                // full rich HTML from TinyMCE
                $bodyHtml = $blog->excerpt ?? '';

                // build the floating image markup (left float on desktop)
                $floatImg = '';
                if ($blog->first_image_path) {
                    $floatImg = '<figure class="image-wrap image-wrap--float reveal">'
                              . '<img src="'.asset($blog->first_image_path).'"'
                              . ' alt="'.e($blog->hero_alt ?: $blog->title).'" loading="lazy">'
                              . '</figure>';
                }

                // inject image after the first block close tag to preserve formatting
                if ($floatImg) {
                    $patterns = [
                        '/<\/p>/i', '/<\/h2>/i', '/<\/h3>/i', '/<\/h4>/i',
                        '/<\/blockquote>/i', '/<\/ul>/i', '/<\/ol>/i'
                    ];
                    $inserted = false;
                    foreach ($patterns as $pat) {
                        $new = preg_replace($pat, '$0'.$floatImg, $bodyHtml, 1, $count);
                        if ($count) { $bodyHtml = $new; $inserted = true; break; }
                    }
                    // if no block tags found, prepend
                    if (!$inserted) { $bodyHtml = $floatImg.$bodyHtml; }
                }
            @endphp

            <div class="prose reveal">
                {!! $bodyHtml !!}  {{-- render sanitized HTML with the image injected --}}
            </div>





        {{-- Build gallery: include SECOND image + DB images (no duplicates) --}}
        @php
            $galleryItems = collect();

            if ($blog->second_image_path) {
                $galleryItems->push([
                    'path'    => $blog->second_image_path,
                    'alt'     => $heroAlt,
                    'caption' => null,
                ]);
            }

            if ($blog->images && $blog->images->count()) {
                foreach ($blog->images as $g) {
                    $galleryItems->push([
                        'path'    => $g->image_path,
                        'alt'     => $g->alt ?: $heroAlt,
                        'caption' => $g->caption,
                    ]);
                }
            }

            $galleryItems = $galleryItems->unique('path')->values();
        @endphp

        {{-- Masonry grid (centered) + Lightbox links --}}
        @if($galleryItems->count())
            <div class="grid reveal" id="gallery" aria-label="Photo gallery">
                <div class="grid-sizer"></div>
                <div class="gutter-sizer"></div>

                @foreach($galleryItems as $item)
                    <figure class="grid-item">
                        <a href="{{ asset($item['path']) }}"
                           class="gallery-link"
                           data-gallery="blog"
                           @if(!empty($item['caption'])) data-description="{{ e($item['caption']) }}" @endif>
                            <img src="{{ asset($item['path']) }}"
                                 alt="{{ e($item['alt']) }}"
                                 loading="lazy">
                        </a>
                        @if(!empty($item['caption']))
                            <figcaption>{{ $item['caption'] }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @endif
    </div>


    {{-- SEO chips (optional) --}}
    @php $chips = method_exists($blog,'allSeoKeywords') ? array_slice($blog->allSeoKeywords(), 0, 6) : []; @endphp
    @if(!empty($chips))
        <div class="seo-chips reveal" aria-label="Related topics">
            @foreach($chips as $chip)
                <span class="chip">{{ $chip }}</span>
            @endforeach
        </div>
    @endif

</section>

{{-- Latest posts --}}
<section class="blog-section">
    <div class="blog-grid">
        @foreach($latestBlogs as $latest)
            <div class="blog-card">
                <div class="blog-bg" style="background-image: url('{{ asset($latest->image_path) }}')"></div>
                <div class="blog-overlay">
                    <h3 class="reveal">{{ $latest->title }}</h3>
                    <p class="reveal">
{{--                        {{ Str::limit(strip_tags($latest->description ?: $latest->excerpt), 100) }}--}}
                    </p>
                    <div class="reveal">
                        <a href="{{ route('blogs.show', $latest->slug) }}" class="reveal read-more-btn">Read More</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

@include('layouts.footer')
@include('layouts.scripts')

{{-- Masonry + imagesLoaded + GLightbox --}}
<script src="https://cdn.jsdelivr.net/npm/imagesloaded@5/imagesloaded.pkgd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const grid = document.querySelector('#gallery');
        if (!grid) return;

        const MOBILE = 640;
        let msnry = null;

        function destroyMasonry() {
            if (msnry) { msnry.destroy(); msnry = null; }
            // remove Masonry inline positions to avoid offsets
            grid.querySelectorAll('.grid-item').forEach(el => {
                el.style.position = ''; el.style.left = ''; el.style.top = ''; el.style.transform = '';
            });
        }

        function enableMasonry() {
            msnry = new Masonry(grid, {
                itemSelector: '.grid-item',
                columnWidth:  '.grid-sizer',
                gutter:       '.gutter-sizer',
                fitWidth:     true,
                transitionDuration: 0
            });
        }

        function applyLayout() {
            if (window.innerWidth <= MOBILE) {
                // mobile: CSS flow
                destroyMasonry();
                grid.classList.add('masonry-css');
            } else {
                // desktop/tablet: Masonry
                grid.classList.remove('masonry-css');
                if (!msnry) enableMasonry(); else msnry.layout();
            }
        }

        // Wait for images, then decide layout
        imagesLoaded(grid, function(){ applyLayout(); });

        // Re-evaluate on resize
        let t; window.addEventListener('resize', function(){
            clearTimeout(t); t = setTimeout(applyLayout, 150);
        });

        // Swipeable Lightbox (alt NOT shown; only caption if present)
        GLightbox({
            selector: '#gallery a.gallery-link',
            touchNavigation: true,
            loop: true,
            zoomable: true
        });
    });
</script>

</body>
</html>

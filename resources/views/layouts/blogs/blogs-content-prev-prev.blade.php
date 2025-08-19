{{-- resources/views/layouts/blogs/blogs-content.blade.php --}}
@php
    use Illuminate\Support\Str;
@endphp

<section class="blogs-section">
    <div class="container">

        <div class="blogs-grid">
            @foreach($blogs as $blog)
                @php
                    // prepare the JSON payload
                    $plain       = strip_tags($blog->description);
                    $excerptText = $blog->excerpt ?: Str::limit($plain, 150);
                    $payload     = [
                        'id'          => $blog->id,
                        'image'       => asset($blog->image_path),
                        'title'       => $blog->title,
                        'name'        => $blog->name      ?? '',
                        'location'    => $blog->location  ?? '',
                        'category'    => $blog->category->name
                                           ?? 'Uncategorized',
                        'published'   => optional($blog->published_at)
                                           ->toDateString(),
                        'excerpt'     => $excerptText,
                        'description' => $plain,
                    ];
                @endphp

                <article class="post-card reveal">
                    <a href="{{ route('blogs.show', $blog->slug) }}" class="post-link">

                    <figure class="post-image reveal">
                            <img src="{{ asset($blog->image_path) }}"
                                 alt="{{ $blog->title }}">
                        </figure>

                        <div class="post-body reveal">
                            <h3 class="post-title reveal">{{ $blog->title }}</h3>
                            <p class="post-excerpt reveal">
                                {{ Str::limit($excerptText, 500) }}
                            </p>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>

        <div class="text-center mt-6 reveal">
            <a href="{{ route('blogs.index') }}" class="btn-all-posts">
                View All Posts
            </a>
        </div>
    </div>
</section>

{{-- ── Modal Overlay ─────────────────────── --}}
{{--<div id="blog-modal" class="modal-overlay hidden">--}}
{{--    <div class="modal-content">--}}
{{--        <button id="modal-close" class="modal-close">&times;</button>--}}
{{--        <div class="modal-body">--}}
{{--            <div class="modal-left">--}}
{{--                <img id="modal-img" src="" alt="" class="modal-img">--}}
{{--            </div>--}}
{{--            <div class="modal-right">--}}
{{--                <h3 id="modal-title" class="modal-title"></h3>--}}
{{--                <p class="modal-meta">--}}
{{--                    <span id="modal-name" class="modal-name"></span>--}}
{{--                    @if(false)==><!-- only show if name/location present -->@endif--}}
{{--                    | <span id="modal-location" class="modal-location"></span>--}}
{{--                    | <strong id="modal-category" class="modal-category"></strong>--}}
{{--                </p>--}}
{{--                <p id="modal-published" class="modal-date"></p>--}}
{{--                <div id="modal-description" class="modal-description"></div>--}}

{{--                <p id="modal-excerpt" class="modal-excerpt"></p>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}



{{-- resources/views/partials/founder.blade.php --}}
<section class="founder-section ">
    <div class="founder-container reveal">
        <div class="founder-image reveal">
            <img src="{{ asset('images/home/kristen.jpg') }}" alt="Kristen portrait">
        </div>
        <div class="founder-text reveal">
            <h2 class="founder-title reveal">Meet The Founder</h2>
            <p class="founder-bio reveal">
               My name is <strong>Kristen</strong>, and I am a passionate creative who loves telling stories through photography.
            </p>
            <p class="founder-bio reveal">
                Rooted in the wild beauty of the Yukon, my work blends photography with authenticity. Capturing the quiet glances, deep laughter, and timeless moments that shape who you are. Every session is hand crafted with intention, using locally sourced props and gowns, and set against the raw elegance of the Yukon’s landscapes.            </p>

        </div>
    </div>
</section>


{{--<section class="gift-section reveal">--}}
{{--    <div class="gift-container reveal">--}}
{{--        <h2 class="gift-title reveal">Give yourself this creative gift.</h2>--}}
{{--        <p class="gift-copy reveal">--}}
{{--            Come spend two full days learning, growing, and creating with other--}}
{{--            like‑minded individuals in the stillness of the Yukon.--}}
{{--        </p>--}}
{{--        <p class="gift-emphasis reveal">You belong in this space.</p>--}}
{{--        <a href="#" class="gift-button reveal">--}}
{{--            RESERVE YOUR SPOT--}}
{{--        </a>--}}
{{--    </div>--}}
{{--</section>--}}

{{-- ── Modal Script & auto‑open on ?open=… ─────────────────────── --}}
{{--<script>--}}
{{--    const M = id => document.getElementById(id);--}}

{{--    // open modal on click--}}
{{--    document.querySelectorAll('.post-link').forEach(link => {--}}
{{--        link.addEventListener('click', e => {--}}
{{--            e.preventDefault();--}}
{{--            const modal = M('blog-modal');--}}
{{--            const data  = JSON.parse(link.dataset.blog);--}}

{{--            M('modal-img').src             = data.image;--}}
{{--            M('modal-title').textContent   = data.title;--}}
{{--            M('modal-name').textContent    = data.name;--}}
{{--            M('modal-location').textContent= data.location;--}}
{{--            M('modal-category').textContent= data.category;--}}
{{--            M('modal-published').textContent = data.published;--}}
{{--            M('modal-excerpt').textContent = data.excerpt;--}}
{{--            M('modal-description').textContent = data.description;--}}

{{--            modal.classList.remove('hidden');--}}
{{--        });--}}
{{--    });--}}

{{--    // close handlers--}}
{{--    M('modal-close').addEventListener('click', () =>--}}
{{--        M('blog-modal').classList.add('hidden')--}}
{{--    );--}}
{{--    M('blog-modal').addEventListener('click', e => {--}}
{{--        if (e.target.id === 'blog-modal') {--}}
{{--            e.target.classList.add('hidden');--}}
{{--        }--}}
{{--    });--}}

{{--    // on page load, if ?open={id} is present, auto‑click that card--}}
{{--    document.addEventListener('DOMContentLoaded', () => {--}}
{{--        const params = new URLSearchParams(window.location.search);--}}
{{--        const openId = params.get('open');--}}
{{--        if (!openId) return;--}}

{{--        const selector = `.post-link[href$="open=${openId}"]`;--}}
{{--        const link = document.querySelector(selector);--}}
{{--        if (link) {--}}
{{--            // delay just a touch so the above bindings exist--}}
{{--            setTimeout(() => link.click(), 50);--}}
{{--        }--}}
{{--    });--}}
{{--</script>--}}

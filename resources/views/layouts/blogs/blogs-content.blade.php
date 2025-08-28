{{-- resources/views/layouts/blogs/blogs-content.blade.php --}}
@php
    use Illuminate\Support\Str;
@endphp

<section class="blogs-section">
    <div class="container">

        <div class="blogs-grid">
            @foreach ($blogs as $blog)
                @php
                    // Prefer rich excerpt; fall back to description; then clean it for the card
                    $raw = $blog->excerpt ?: $blog->description ?: '';

                    // strip all HTML and collapse whitespace
                    $plain = trim(preg_replace('/\s+/', ' ', strip_tags($raw)));

                    // decode HTML entities so &rsquo; -> ’, etc.
                    $plain = html_entity_decode($plain, ENT_QUOTES | ENT_HTML5, 'UTF-8');

                    // final teaser
                    $excerptText = Str::limit($plain, 250);

                    // hero alt text
                    $heroAlt = $blog->hero_alt ?: $blog->title;

                    // optional chips from your helper
                    $chips = method_exists($blog, 'allSeoKeywords')
                        ? array_slice($blog->allSeoKeywords() ?? [], 0, 4)
                        : [];
                @endphp

                <article class="post-card reveal">
                    <a href="{{ route('blogs.show', $blog->slug) }}" class="post-link">

                        <figure class="post-image reveal">
                            <img src="{{ asset($blog->image_path) }}" alt="{{ $heroAlt }}">
                        </figure>

                        <div class="post-body reveal">

                            {{-- Category / Date / Name • Location --}}
                            <div class="post-meta">
                                <span class="post-cat">{{ optional($blog->category)->name ?? 'Uncategorized' }}</span>

                                @if ($blog->published_at)
                                    <span class="post-dot">•</span>
                                    <time datetime="{{ $blog->published_at->toDateString() }}">
                                        {{ $blog->published_at->format('M j, Y') }}
                                    </time>
                                @endif

                                @if ($blog->name || $blog->location)
                                    <span class="post-dot">•</span>
                                    <span class="post-byline">
                                        {{ $blog->name }}@if($blog->name && $blog->location) — @endif{{ $blog->location }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="post-title reveal">{{ $blog->title }}</h3>
                            <p class="post-excerpt reveal">{{ $excerptText }}</p>

{{--                            @if (!empty($chips))--}}
{{--                                <ul class="post-chips">--}}
{{--                                    @foreach ($chips as $chip)--}}
{{--                                        <li class="chip">{{ $chip }}</li>--}}
{{--                                    @endforeach--}}
{{--                                </ul>--}}
{{--                            @endif--}}
                        </div>
                    </a>
                </article>
            @endforeach
        </div>

        <div class="text-center mt-6 reveal">
            <a href="{{ route('blogs.index') }}" class="btn-all-posts">View All Posts</a>
        </div>
    </div>
</section>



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


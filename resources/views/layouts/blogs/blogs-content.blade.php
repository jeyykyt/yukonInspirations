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


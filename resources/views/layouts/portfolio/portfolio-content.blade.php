<section id="portfolio" class="portfolio-section">
{{--    <a href="{{ route('portfolio.FaC') }}" class="portfolio-card-link">--}}
{{--        <div class="portfolio-card-1">--}}
{{--            <div class="portfolio-image-1">--}}
{{--                <img src="{{ asset('images/portfolio/fam_children.jpg') }}" alt="Portfolio">--}}
{{--            </div>--}}
{{--            <div class="portfolio-content-1">--}}
{{--                <p class="portfolio-text-1 reveal">--}}
{{--                    FAMILIES & <br>--}}
{{--                    CHILDREN--}}
{{--                </p>--}}
{{--                <i class="fas fa-arrow-right portfolio-arrow"></i>--}}

{{--            </div>--}}
{{--        </div>--}}
{{--    </a>--}}

{{--    <a href="{{ route('portfolio.CaI') }}" class="portfolio-card-link">--}}
{{--        <div class="portfolio-card-2">--}}
{{--            <div class="portfolio-content-2">--}}
{{--                <p class="portfolio-text-2 reveal">--}}
{{--                    COUPLES & <br>--}}
{{--                    INDIVIDUALS--}}
{{--                </p>--}}
{{--                <i class="fas fa-arrow-right portfolio-arrow"></i>--}}

{{--            </div>--}}
{{--            <div class="portfolio-image-2">--}}
{{--                <img--}}
{{--                    class="reveal"--}}
{{--                    src="{{ asset('images/portfolio/couple2.jpg') }}"--}}
{{--                    alt="Happy client"--}}
{{--                >--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </a>--}}


    <section class="features-grid-port">
        <a href="{{ route('portfolio.FaC') }}" class="feature-item-port">
            <div class="feature-media">
                <img src="{{ asset('images/portfolio/family/17.jpg') }}" alt="Portfolio">
            </div>
            <div class="feature-overlay-port">
                <h3 class="reveal">FAMILIES & CHILDREN</h3>
            </div>
        </a>

        <a href="{{ route('portfolio.CaI') }}" class="feature-item-port">
            <div class="feature-media">
                <img class="reveal" src="{{ asset('images/portfolio/couple/4.jpg') }}" alt="Happy client">
            </div>
            <div class="feature-overlay-port">
                <h3 class="reveal">COUPLES & INDIVIDUALS</h3>
            </div>
        </a>
    </section>


    <div class="portfolio-card-3">
        <div class="portfolio-content-3">
            <p class="portfolio-text-3 reveal">
                Authentic Moments, <br> Beautifully Preserved.
            </p>
        </div>
        <div class="portfolio-image-3">
            <img
                class="reveal"
                src="{{ asset('images/portfolio/image3.jpg') }}"
                alt="Happy client"
            >
        </div>
    </div>
</section>

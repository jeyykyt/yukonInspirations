

<style>
    .service-card.portrait-session {
        background-image:
            /* 40% black overlay → dims the photo */
            linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
            url('{{ asset("images/carousel/8.jpg") }}');
        background-size: cover;
        background-position: var(--bg-pos, center center);
    }

    .service-card.education-courses {
        background-image:
            /* 40% black overlay → dims the photo */
            linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
            url('{{ asset("images/carousel/6.jpg") }}');
        background-size: cover;
        background-position: var(--bg-pos, center center);
    }

</style>

<section class="who-we-serve">
    <div class="container">
        <h2>WHO WE SERVE</h2>
        <div class="services-grid">

            <a
                href="https://www.yukoninspirations.com/portraitsessionbooking"
                class="service-card portrait-session"
            >
                <div class="overlay">
                    <h3>Luxury Portrait Sessions in Whitehorse</h3>
                    <p>
                        Visiting Yukon or live locally? Book a one‑of‑a‑kind portrait
                        session that blends storytelling, artistry, and heirloom
                        craftsmanship.
                    </p>
                    <span class="btn">Book a Portrait Session</span>
                </div>
            </a>

            <a href="#" class="service-card education-courses">
                <div class="overlay">
                    <h3>Creative Education for Photographers, Worldwide</h3>
                    <p>
                        Ready to grow? Whether you're just starting or scaling up, our
                        online courses and business tools help you grow in confidence,
                        creativity, and clarity.
                    </p>
                    <span class="btn">Explore Courses</span>
                </div>
            </a>

        </div>
    </div>
</section>

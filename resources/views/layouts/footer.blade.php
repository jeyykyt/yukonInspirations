<footer class="site-footer reveal">
    <nav class="footer-nav reveal">
        <ul>
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a class="reveal" href="{{ route('testimonials') }}">
                    Testimonials
                </a>
          </li>

            <li class="footer-dropdown">
                <a class="reveal" href="{{ route('portfolio') }}">
                    Portfolio
                </a>
                <ul class="footer-dropdown-content-p">
                    <li><a  href="{{ route('portfolio.FaC') }}">Families &amp; Children</a></li>
                    <li><a href="{{ route('portfolio.CaI') }}">Couples &amp; Individuals</a></li>
                </ul>
            </li>

            <li><a class="reveal" href="{{ route('collections') }}">Collections</a></li>
            <li><a class="reveal" href="{{ route('blogs.index') }}">Stories</a></li>
            <li  class="footer-dropdown">
                <a class="reveal" href="{{ route('for-photographers') }}">For Photographers</a>

                <ul class="footer-dropdown-content-fp">

                    <li><a href="{{ route('mentoring') }}">Mentorship</a></li>
                    <li><a href="{{ route('online') }}">Online Courses</a></li>
                    <li><a href="{{ route('workshops') }}">Workshops</a></li>
                </ul>
            </li>
            <li><a class="reveal" href="{{ route('contacts') }}">Contact</a></li>
        </ul>
    </nav>

    <div class="footer-content">
        <p class="reveal" style="margin-bottom: 0">
            Rooted in the wild beauty of the North, my work blends photography with authenticity—capturing the quiet glances,
            deep laughter, and timeless moments that shape who you are. Every session is handcrafted with intention, using
            locally sourced props and gowns, and set against the raw elegance of Yukon’s landscapes.
        </p>
        <p class="reveal">
            I believe in lifting others up and love sharing the joy of learning and growing through creativity. In keeping with
            that goal I offer online courses, one‑on‑one mentoring, and in‑person workshops for beginner photographers.
        </p>
    </div>

    <div class="footer-bottom">
        <div class="footer-logo">
            <img class="reveal" src="{{ asset('images/yukonLogo.png') }}" alt="Yukon Inspirations Logo">
        </div>
        <div class="social-icons reveal" style="margin-bottom: 0">

            <a
                class="reveal"
                href="https://www.instagram.com/yukoninspirations/"
                target="_blank"
                rel="noopener"
                aria-label="Instagram"
            >
                <i class="fab fa-instagram"></i>
            </a>
            <a
                class="reveal"
                href="https://www.facebook.com/yukoninspirations1"
                target="_blank"
                rel="noopener"
                aria-label="Facebook"
            >
                <i class="fab fa-facebook-f"></i>
            </a>
            <a
                class="reveal"
                href="https://www.tiktok.com/@yukoninspiration"
                target="_blank"
                rel="noopener"
                aria-label="TikTok"
            >
                <i class="fab fa-tiktok"></i>
            </a>
            <a
                class="reveal"
                href="mailto:info@yukoninspirations.com"
                aria-label="Email"
            >
                <i class="fas fa-envelope"></i>
            </a>
        </div>


        <div class="footer-copy reveal">
            All content &copy; 2025 Yukon Inspirations
        </div>
    </div>
</footer>

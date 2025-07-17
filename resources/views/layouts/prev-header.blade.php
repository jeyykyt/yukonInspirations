<header class="header">
    <div class="container header-inner">
        {{-- Logo --}}
        <a href="/" class="logo">
            <img src="{{ asset('images/yukonLogo.png') }}" alt="Yukon Inspirations">
        </a>

        {{--         Hamburger toggle (hidden on desktop)--}}
        <button class="nav-toggle" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>

        {{--         Navigation--}}
        <nav class="nav">
            <ul class="nav-list">
                <li><a href="#">Home</a></li>
                <li><a href="#">Portfolio</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>

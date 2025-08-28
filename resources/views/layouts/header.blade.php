<header class="navbar reveal">
    <a href="{{ url('/') }}" class="logo reveal">
        <img src="{{ asset('images/yukonLogo.png') }}" alt="Yukon Inspirations Logo" class="reveal">
    </a>
    <div id="open-menu" class="menu-toggle reveal">&#9776;</div>
    <nav id="nav-container" class="nav-container">
        <div id="close-menu" class="close-btn reveal">&times;</div>
        <ul class="nav-links"  >
            <li><a href="{{ url('/') }}" class="reveal">HOME</a></li>
            <li><a href="{{ route('testimonials') }}" class="reveal">TESTIMONIALS</a></li>
            <li class="dropdown">
                <a class="reveal" href="{{ route('portfolio') }}">
                    PORTFOLIO
                </a>

                <div class="dropdown-content">
                    <a  href="{{ route('portfolio.FaC') }}" class="reveal">FAMILIES &amp; CHILDREN</a>
                    <a href="{{ route('portfolio.CaI') }}" class="reveal">COUPLES &amp; INDIVIDUALS</a>
                </div>
            </li>
            <li><a href="{{ route('collections') }}" class="reveal">COLLECTIONS</a></li>
            <li><a href="{{ route('blogs.index') }}" class="reveal">STORIES</a></li>
            <li class="dropdown" >
                <a href="{{ route('for-photographers') }}" class="reveal">FOR PHOTOGRAPHERS</a>
            <div class="dropdown-content">
                <a href="{{ route('mentoring') }}" class="reveal">MENTORSHIP</a>
                <a href="{{ route('online') }}" class="reveal">ONLINE COURSES</a>
                <a href="{{ route('workshops') }}" class="reveal">WORKSHOPS</a>
            </div>
            </li>
            <li><a href="{{ route('contacts') }}" class="reveal">CONTACT</a></li>
        </ul>
    </nav>
</header>

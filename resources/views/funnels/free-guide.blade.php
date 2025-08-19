{{-- resources/views/home.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yukon Inspirations</title>

    {{-- Font Awesome --}}
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-pViX6V0QYTXZ5a0jLoPEv8da5XQ5qz3DP2qR+5uyl6l2OZSB7/W6HVpl+oXsmhFuifFZx+53Xhc+zjXagBkK5g=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

    {{-- Your CSS files --}}
    <link rel="stylesheet" href="{{ asset('styles/home.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/testimonials.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/investments.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/contacts.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/mentoring.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/blogs.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/funnel-free-guide.css') }}">

    {{-- Prefetch and preload the core form.js --}}
    <link rel="dns-prefetch" href="//static.systeme.io">
    <link rel="preload" as="script" href="https://static.systeme.io/js/embed/form.js">
    <script async src="https://static.systeme.io/js/embed/form.js"></script>
</head>
<body>

{{-- Navbar --}}
@include('layouts.header')

{{-- OFF-SCREEN: pre-render the funnel’s remote embed into this hidden DIV --}}
<div id="si_form_31922820" style="display:none; visibility:hidden;">
    <script
        id="form-script-tag-19760982"
        src="https://yukoninspirations.systeme.io/public/remote/page/31922820a29824c630edb8416703a357f511b8d9.js"
    ></script>
</div>

{{-- Hero Section --}}
<section
    class="hero-free-guide-image"
    style="background-image: url('{{ asset('images/funnel/free-guide.jpg') }}');"
></section>
<section class="hero-free-guide-content">
    <div class="container reveal">
        <h1 class="hero-title reveal">10 Common Mistakes Beginner Photographers Make</h1>
        <h1 class="hero-title reveal">— And How to Fix Them</h1>
        <p class="hero-subtitle reveal">
            Master Your Camera. Elevate Your Portraits. Fall in Love with Photography Again.
        </p>
        <a href="#" id="downloadBtn" class="btn btn-outline-green reveal">
            Download Your Free Copy Now
        </a>
    </div>
</section>

{{-- Email-capture Modal --}}
<div id="emailModal" class="modal hidden">
    <div class="modal-content">
        <span id="closeModal" class="close-btn">&times;</span>
        <h2>Enter your e-mail to download</h2>

        {{-- Placeholder where we will inject the form --}}
        <div id="si_form_container"></div>
    </div>
</div>

{{-- Guide Details & Founder Section --}}
<section>
    <div class="container">
        @include('funnels.funnel-content.free-guide-content')
    </div>
</section>

{{-- Footer --}}
@include('layouts.footer')

{{-- Global scripts --}}
@include('layouts.scripts')

{{-- Modal logic + form injection + auto-download --}}
<script>
    // Grab the off-screen pre-rendered form DIV
    const embeddedForm = document.getElementById('si_form_31922820');
    // This is where we'll place it in the modal
    const modalContainer = document.getElementById('si_form_container');

    // Open modal & inject form instantly
    document.getElementById('downloadBtn').addEventListener('click', e => {
        e.preventDefault();
        if (!modalContainer.contains(embeddedForm)) {
            embeddedForm.style.removeProperty('display');
            embeddedForm.style.removeProperty('visibility');
            modalContainer.appendChild(embeddedForm);
        }
        document.getElementById('emailModal').classList.remove('hidden');
    });

    document.getElementById('downloadBtn').addEventListener('click', e => {
        e.preventDefault();
        if (!modalContainer.contains(embeddedForm)) {
            embeddedForm.style.removeProperty('display');
            embeddedForm.style.removeProperty('visibility');
            modalContainer.appendChild(embeddedForm);
        }
        document.getElementById('emailModal').classList.remove('hidden');
    });

    // Close modal on ×
    document.getElementById('closeModal').addEventListener('click', () => {
        document.getElementById('emailModal').classList.add('hidden');
    });
    // Close modal when clicking outside content
    window.addEventListener('click', e => {
        if (e.target.id === 'emailModal') {
            document.getElementById('emailModal').classList.add('hidden');
        }
    });

    // After systeme.io redirects back with ?download=1, auto-launch the download
    @if(request()->query('download') == '1')
    window.addEventListener('DOMContentLoaded', () => {
        document.getElementById('emailModal').classList.add('hidden');
        window.location.href = "{{ route('free-guide.download') }}";
    });
    @endif
</script>
</body>
</html>

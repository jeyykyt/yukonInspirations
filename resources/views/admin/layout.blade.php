<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin')</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

{{--    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>--}}

    <style>
        :root {
            --admin-primary:   #7A9EAB; /* soft teal-green */
            --admin-secondary: #4b5a45; /* deep forest green */
            --admin-bg:        #ffffff; /* white */
            --admin-text:      #4b5a45; /* match secondary for body text */
        }

        body {
            background-color: var(--admin-bg);
            color: var(--admin-text);
            font-family: 'Lato', sans-serif;
        }

        /* Header */
        .admin-header {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            padding: 1rem 0;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .admin-header img {
            height: 80px;
            max-width: 80%;
        }

        /* Main container */
        .main-content {
            margin: 2rem auto;
            max-width: 960px;
        }

        /* Footer */
        .admin-footer {
            text-align: center;
            padding: 1rem 0;
            font-size: 0.875rem;
            color: var(--admin-secondary);
        }
    </style>
    @stack('styles')
</head>
<body>

<header class="admin-header">
    <img src="{{ asset('images/yukonLogo.png') }}" alt="Yukon Inspirations Logo">
</header>

<main class="main-content">
    @yield('content')
</main>

<footer class="admin-footer">
    &copy; {{ date('Y') }} Yukon Inspirations
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

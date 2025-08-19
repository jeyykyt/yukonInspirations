<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRM Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Yukon Inspirations palette */
        :root {
            --yukon-dark: #ffffff;
            --yukon-light: #ffffff;
            --yukon-muted: #2F2F2F;
        }
        body {
            background-color: var(--yukon-dark);
            font-family: 'Lato', sans-serif;
        }
        .login-card {
            background: #54654f;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .login-logo {
            display: block;
            margin: 0 auto 1rem;
            width: 200px;
        }
        .login-title {
            color: var(--yukon-light);
            font-weight: 600;
        }
        .form-control:focus {
            border-color: var(--yukon-light);
            box-shadow: 0 0 0 0.2rem rgba(122,158,171,0.25);
        }
        .btn-yukon {
            background-color: #54654f;
            border-color: var(--yukon-light);
            color: white;
        }
        .btn-yukon:hover {
            background-color: white;
            border-color: #ffffff;
            color: #54654f;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
<div class="login-card p-4" style="min-width:320px; max-width:360px;">
    <img src="{{ asset('images/yukonLogo.png') }}" alt="Yukon Inspirations Logo" class="login-logo">
    <h4 class="mb-4 text-center login-title">CRM Password</h4>
    <form method="POST" action="{{ url('crm-login') }}">
        @csrf
        @error('password')
        <div class="alert alert-danger">{{ $message }}</div>
        @enderror
        <div class="mb-3">
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter password"
                required
                autofocus>
        </div>
        <button type="submit" class="btn btn-yukon w-100">Login</button>
    </form>
</div>
</body>
</html>

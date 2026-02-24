<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beauty Hub')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6f9;
}

/* Navbar */
.navbar {
    background: #ff3f6c;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.navbar-brand {
    font-weight: 700;
    font-size: 20px;
    color: #fff !important;
}

/* Base Button */
.nav-btn {
    border-radius: 25px;
    padding: 6px 16px;
    font-size: 14px;
    font-weight: 500;
    border: none;
    transition: all 0.3s ease;
}

/* Transparent Pink Buttons */
.btn-soft {
    background: rgba(255,255,255,0.15);
    color: #fff;
}

.btn-soft:hover {
    background: rgba(255,255,255,0.30);
    color: #fff;
}

/* Highlight Button (Cart / Register) */
.btn-highlight {
    background: #ffffff;
    color: #ff3f6c;
    font-weight: 600;
}

.btn-highlight:hover {
    background: #ffe3ea;
}

/* Admin Button */
.btn-admin {
    background: #000;
    color: #fff;
}

.btn-admin:hover {
    background: #222;
}

/* Logout */
.btn-logout {
    background: #ffffff;
    color: #dc3545;
    font-weight: 600;
}

.btn-logout:hover {
    background: #ffe5e5;
}
    </style>

    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Beauty Hub</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navContent">
            <ul class="navbar-nav align-items-center gap-2">

                <li class="nav-item">
                    <a class="nav-btn btn-soft" href="{{ route('products.index') }}">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-btn btn-soft" href="{{ route('orders.my') }}">History</a>
                </li>

                <li class="nav-item">
                    <a class="nav-btn btn-highlight" href="{{ route('cart.index') }}">
                        Cart ({{ count(session('cart', [])) }})
                    </a>
                </li>

                <!-- Admin Panel -->
                <li class="nav-item">
                    <a class="nav-btn btn-admin" href="{{ route('admin.login') }}">
                        Admin Panel
                    </a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-btn btn-light-custom" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-btn btn-logout-custom">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                       <a class="nav-btn btn-soft" href="{{ route('login') }}">Login</a>

                    </li>

                    <li class="nav-item">
                        <a class="nav-btn btn-highlight" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="py-4">
    @yield('content')
</main>

<!-- Footer -->
<footer class="footer text-center">
    <div class="container">
        © {{ date('Y') }} Beauty Hub. All rights reserved.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
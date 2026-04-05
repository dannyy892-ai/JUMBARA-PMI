<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @stack('styles')
    <link rel="icon" type="image/png" href="{{ asset('images/logo3.png') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'JUMBARA')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        body {
            background: #eb6f6f;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: #333;
        }

        /* Premium Overlay for Background */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('{{ asset('images/bg1.jpeg') }}') no-repeat center center fixed;
            background-size: cover;
            opacity: 0.5;
            z-index: -1;
        }
        
        /* NAVBAR */
        .navbar-pmi {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            padding: 0.8rem 0;
        }

        .navbar-scrolled {
            background: #ffffff !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 0.5rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            color: #dc3545 !important;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: #444 !important;
            font-weight: 600;
            margin: 0 0.5rem;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: #dc3545;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after {
            width: 20px;
        }

        .nav-link:hover {
            color: #dc3545 !important;
        }

        /* BUTTONS */
        .btn-pmi {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-pmi:hover {
            background: linear-gradient(135deg, #bb2d3b, #a52834);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
        }

        /* CARDS */
        .card-custom {
            border-radius: 20px;
            border: 1px solid rgba(0,0,0,0.03);
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
            background: #ffffff;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        /* MAIN CONTENT */
        main {
            padding-top: 110px;
            padding-bottom: 50px;
            min-height: 85vh;
        }

        /* RESPONSIVE PADDING */
        @media (max-width: 768px) {
            main {
                padding-top: 90px;
            }
            .navbar-brand {
                font-size: 1.1rem;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-pmi fixed-top">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="{{ asset('images/logo4.jpeg') }}" style="height:35px;" class="me-2 rounded shadow-sm">
            JUMBARA PMI
        </a>

        <button class="navbar-toggler border-0 shadow-none" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">

            @auth
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active text-danger' : '' }}">
                        <i class="fas fa-th-large me-1"></i> Dashboard
                    </a>
                </li>
                @if(Auth::user()->isAdmin())
                <li class="nav-item">
                    <a href="{{ route('admin.attendance') }}" class="nav-link {{ request()->routeIs('admin.attendance') ? 'active text-danger' : '' }}">
                        <i class="fas fa-calendar-check me-1"></i> Absensi
                    </a>
                </li>
                @endif
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle btn btn-light rounded-pill px-3" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1 text-danger"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2" style="border-radius: 12px;">
                        <li><a class="dropdown-item rounded-3 mb-1" href="{{ route('profile.edit') }}">
                            <i class="fas fa-edit me-2 text-primary"></i>Edit Profile
                        </a></li>
                        <li><hr class="dropdown-divider mx-2"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item rounded-3 text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>

            @else
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item">
                    <a href="{{ route('register.ketua') }}" class="btn btn-outline-danger px-4 rounded-pill">
                        Daftar
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('login') }}" class="btn btn-pmi px-4 rounded-pill">
                        Login
                    </a>
                </li>
            </ul>
            @endauth

        </div>
    </div>
</nav>

<!-- CONTENT -->
<main>
    <div class="container animate__animated animate__fadeIn">

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" data-aos="fade-down">
                <i class="fas fa-check-circle me-2"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" data-aos="fade-down">
                <i class="fas fa-exclamation-circle me-2"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @yield('content')

    </div>
</main>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({
    duration: 1000,
    once: true
});

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar-pmi');
    if (window.scrollY > 50) {
        navbar.classList.add('navbar-scrolled');
    } else {
        navbar.classList.remove('navbar-scrolled');
    }
});
</script>
@stack('scripts')
</body>
</html>
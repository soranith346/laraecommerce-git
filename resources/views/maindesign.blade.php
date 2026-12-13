<!DOCTYPE html>
<html lang="en">
<head>
    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <meta name="keywords" content="Car Accessories, HengHor">
    <meta name="description" content="Premium Car Accessories">
    <meta name="author" content="HengHor">

    <title>HengHor | Premium Auto</title>

    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- CSS Libraries --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('front-end/mycss/style.css') }}"/>

    {{-- Favicon --}}
    <link rel="shortcut icon" href="{{ asset('front-end/images/favicon.png') }}" type="image/x-icon">

    {{-- Smooth Fade Out Transition for Flash Alerts --}}
    <style>
    .alert {
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
    }
        html {
        scroll-behavior: smooth;
    }
    .alert {
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
    }
    .navbar-nav .nav-link {
        position: relative;
        padding-bottom: 6px;
        border-bottom: 2.5px solid transparent;
        transition: color 0.25s ease, border-color 0.25s ease;
    }
    .navbar-nav .nav-link.active {
        color: #0f52b6 !important;
        border-bottom-color: #0f52b6;
    }
    </style>
</head>

<body>
    {{-- Global Flash Message Alerts (Displays automatically on any page using this layout) --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

    {{-- Header Section --}}
    <header class="header_section">
        <div class="container"> 
            <nav class="navbar navbar-expand-lg">
                <div class="brand-logo" style="font-family: 'Poppins', sans-serif; font-size: 24px; font-weight: 700; letter-spacing: 1px;">
                    <span style="color: #333;">HENG</span><span style="color: #0f52b6;">HOR</span>
                </div>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="bi bi-list" style="font-size: 30px;"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('index') ? 'active' : '' }}" href="{{ route('index') }}">
                                Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('allProduct') ? 'active' : '' }}" href="{{ route('allProduct') }}#collections">
                                Shop
                            </a>
                        </li>
                    </ul>

                    <div class="user_option">
                        @if (Auth::check())
                            @if (Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" title="Admin Dashboard">
                                    <i class="bi bi-person-fill"></i>
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" title="Customer Dashboard">
                                    <i class="bi bi-person-fill"></i>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" title="Login">
                                <i class="bi bi-person"></i>
                            </a>
                        @endif

                        {{-- Cart Icon & Badge --}}
                        <a href="{{ route('cartProduct') }}" title="Cart">
                            <i class="bi bi-bag-check-fill"></i>
                            <span class="cart-badge">{{ $count ?? 0 }}</span>
                        </a>

                        {{-- Logout Form --}}
                        @if (Auth::check())
                            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                                @csrf
                                <button type="submit" title="Logout">
                                    <i class="bi bi-box-arrow-right"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </nav>
        </div>
    </header>
    
    {{-- Hero Slider Section (Rendered only on Index and Shop pages) --}}
    @if (Route::is('index') || Route::is('allProduct'))
        <div class="hero_area">
            <section class="slider_section">
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        {{-- Slide 1 --}}
                        <div class="swiper-slide">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <div class="detail-box" data-aos="fade-right">
                                            <h1>Premium <br> Accessories</h1>
                                            <p>Experience the next level of automotive excellence with our curated hardware.</p>
                                            <a href="{{ route('allProduct') }}" class="btn-main">Explore Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Slide 2 --}}
                        <div class="swiper-slide">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <div class="detail-box">
                                            <h1>Luxury <br> Interiors</h1>
                                            <p>Crafted for comfort, designed for the bold. Elevate your cockpit today.</p>
                                            <a href="{{ route('allProduct') }}" class="btn-main">Shop Collection</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Slider Navigation & Pagination --}}
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </section>
        </div>
    @endif

    {{-- Main Content Section (Consolidated View Yields) --}}
    <section class="shop_section my-4">
        <div class="container">
            @yield('index')
            @yield('product_detail')
            @yield('content')
            @yield('viewcart_product')
        </div>
    </section>

    {{-- Info Section --}}
    <section class="info_section d-flex">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-md-3">
                    <h6>About Us</h6>
                    <p>HengHor Car Accessories provides top-tier modifications for car enthusiasts who demand quality and style.</p>
                </div>
                <div class="col-md-3">
                    <h6>Need Help</h6>
                    <p>Our experts are available 24/7 to help you choose the right accessories for your vehicle.</p>
                </div>
                <div class="col-md-3">
                    <h6>Contact Us</h6>
                    <div class="info_link-box d-flex flex-column gap-2">
                        <a href="#" class="text-white text-decoration-none"><i class="bi bi-geo-alt-fill"></i><span> Phnom Penh, Cambodia</span></a>
                        <a href="#" class="text-white text-decoration-none"><i class="bi bi-telephone-fill"></i><span> +070 413424</span></a>
                        <a href="#" class="text-white text-decoration-none"><i class="bi bi-envelope-fill"></i><span> maosoranith346@gmail.com</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer Section --}}
    <footer class="footer_section">
        <div class="container">
            <p>© HengHor Car Accessories</p>
        </div>
    </footer>

    {{-- JS Libraries --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="{{ asset('front-end/js/jquery-3.4.1.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Global AJAX CSRF Setup --}}
    <script>
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });
    </script>

    {{-- Swiper & AOS Initialization --}}
    <script>
        AOS.init({ duration: 1000, once: true });

        var swiper = new Swiper(".mySwiper", {
            loop: true,
            effect: "fade",
            fadeEffect: { crossFade: true },
            speed: 1000,
            autoplay: { delay: 5000, disableOnInteraction: false },
            pagination: { el: ".swiper-pagination", clickable: true },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
        });
    </script>

    {{-- Auto-Dismiss Flash Alerts after 3 seconds with Smooth Opacity Transition --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const alerts = document.querySelectorAll('.alert-dismissible');
            
            alerts.forEach(function (alertElement) {
                setTimeout(function () {
                    const alert = new bootstrap.Alert(alertElement);
                    alert.close();
                }, 2000); // 3000ms = 3 seconds delay before fading out
            });
        });
    </script>

    @stack('scripts')
    @yield('scripts')
</body>
</html>
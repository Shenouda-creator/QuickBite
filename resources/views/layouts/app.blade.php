<!DOCTYPE html>
<html lang="en" data-theme="{{ auth()->user() && auth()->user()->dark_mode ? 'dark' : 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="QuickBite - Fast & Fresh Food Delivery">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>QuickBite - @yield('title', 'Food Delivery')</title>
    
    <script>
        // Apply theme immediately to prevent flashing
        (function() {
            const savedTheme = localStorage.getItem('quickbite_theme');
            const userPref = {{ (auth()->user() && auth()->user()->dark_mode) ? 'true' : 'false' }};
            const theme = savedTheme || (userPref ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-lightning-charge-fill text-warning"></i><span class="brand-text">Quick<span class="text-warning">Bite</span></span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}" href="{{ route('menu.index') }}">Menu</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('restaurants.*') ? 'active' : '' }}" href="{{ route('restaurants.index') }}">Restaurants</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.track') ? 'active' : '' }}" href="{{ route('orders.track') }}">Track Order</a></li>
                </ul>
                <div class="nav-buttons d-flex align-items-center gap-3">
                    <button class="btn btn-theme-toggle" id="themeToggle" title="Toggle Theme">
                        <i class="bi bi-moon-fill moon-icon"></i>
                        <i class="bi bi-sun-fill sun-icon"></i>
                    </button>
                    <button class="btn btn-cart position-relative" id="cartBtn"><i class="bi bi-cart3"></i><span class="cart-badge">0</span></button>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-danger me-2"><i class="bi bi-speedometer2"></i> Dashboard</a>
                        @endif
                        <div class="dropdown">
                            <a href="#" class="btn btn-login dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('profile.index') }}">Profile</a></li>
                                @if(Auth::user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-login"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
                    @endauth
                    <a href="{{ route('menu.index') }}" class="btn btn-order">Order Now</a>
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="footer-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="footer-brand"><a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-lightning-charge-fill text-warning"></i><span class="brand-text">Quick<span class="text-warning">Bite</span></span></a>
                        <p>Delivering happiness to your doorstep.</p>
                        <div class="social-links"><a href="#"><i class="bi bi-facebook"></i></a><a href="#"><i class="bi bi-twitter-x"></i></a><a href="#"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('menu.index') }}">Menu</a></li>
                        <li><a href="#">Popular</a></li>
                        <li><a href="#">Reviews</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Support</h5>
                    <ul class="footer-links">
                        <li><a href="#">Help Center</a></li>
                        <li><a href="{{ route('orders.track') }}">Track Order</a></li>
                        <li><a href="#">FAQs</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Contact</h5>
                    <ul class="footer-contact">
                        <li><i class="bi bi-geo-alt"></i> 123 Food Street, City</li>
                        <li><i class="bi bi-telephone"></i> +1 234 567 8900</li>
                        <li><i class="bi bi-envelope"></i> hello@quickbite.com</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} QuickBite. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Modals -->
    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Welcome Back!</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="loginForm">
                        <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" required></div><button type="submit" class="btn btn-primary w-100 btn-submit">Sign In</button>
                    </form>
                    <p class="signup-link mt-3">Don't have an account? <a href="#" data-bs-toggle="modal" data-bs-target="#signupModal" data-bs-dismiss="modal">Sign Up</a></p>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="signupModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Create Account</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="signupForm">
                        <div class="row g-3">
                            <div class="col-6"><input type="text" class="form-control" placeholder="First Name" required></div>
                            <div class="col-6"><input type="text" class="form-control" placeholder="Last Name" required></div>
                        </div>
                        <div class="mb-3 mt-3"><input type="email" class="form-control" placeholder="Email" required></div>
                        <div class="mb-3"><input type="password" class="form-control" placeholder="Password" required></div><button type="submit" class="btn btn-primary w-100 btn-submit">Create Account</button>
                    </form>
                    <p class="signup-link mt-3">Already have an account? <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">Sign In</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h4><i class="bi bi-cart3"></i> Your Cart</h4><button class="btn-close-cart" id="closeCart"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="cart-items" id="cartItems"></div>
        <div class="cart-footer">
            <div class="cart-total"><span>Subtotal:</span><span class="total-amount">$0.00</span></div><a href="{{ route('checkout.index') }}" class="btn btn-checkout text-center text-decoration-none">Checkout</a>
        </div>
    </div>
    <div class="cart-overlay" id="cartOverlay"></div>

    <!-- AI Bot Global Component -->
    <x-ai-bot />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        window.isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
    </script>
    <script src="{{ asset('js/autocomplete.js') }}"></script>
    <script src="{{ asset('js/ai-bot.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>

@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero-section" id="home">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="hero-content">
                        <span class="badge-featured">🔥 #1 Food Delivery App</span>
                        <h1 class="hero-title">Delicious Food, <span class="highlight-text">Delivered Fast</span> To
                            Your Door</h1>
                        <p class="hero-description">Experience culinary excellence with QuickBite. Fresh ingredients,
                            top restaurants, and lightning-fast delivery.</p>
                        <div class="hero-search">
                            <div class="search-box">
                                <i class="bi bi-geo-alt-fill"></i>
                                <input type="text" placeholder="Enter your delivery address" id="addressInput">
                                <button class="btn btn-find"><i class="bi bi-search"></i> Find Food</button>
                            </div>
                        </div>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <h3>{{ $stats['restaurants'] }}+</h3>
                                <p>Restaurants</p>
                            </div>
                            <div class="stat-divider"></div>
                            <div class="stat-item">
                                <h3>{{ $stats['customers'] }}+</h3>
                                <p>Happy Customers</p>
                            </div>
                            <div class="stat-divider"></div>
                            <div class="stat-item">
                                <h3>{{ $stats['delivery_time'] }}</h3>
                                <p>Fast Delivery</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="hero-image-container">
                        <div class="hero-image-wrapper">
                            <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600" alt="Burger"
                                class="hero-main-image">
                            <div class="floating-card card-1">
                                <div class="card-icon bg-success"><i class="bi bi-bicycle"></i></div>
                                <div class="card-info">
                                    <h6>Fast Delivery</h6>
                                    <p>Under 30 min</p>
                                </div>
                            </div>
                            <div class="floating-card card-2">
                                <div class="card-icon bg-warning"><i class="bi bi-star-fill"></i></div>
                                <div class="card-info">
                                    <h6>4.9 Rating</h6>
                                    <p>1000+ Reviews</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="categories-section" id="categories">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge">Categories</span>
                <h2 class="section-title">Explore Our <span class="text-gradient">Cuisines</span></h2>
                <p class="section-subtitle">Choose from a variety of cuisines</p>
            </div>
            <div class="row g-4 mt-4" data-aos="fade-up">
                @forelse($categories as $category)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('menu.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                            <div class="category-card h-100">
                                <div class="category-icon mb-3">
                                    @if($category->image)
                                        <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%;">
                                    @else
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px;">
                                            <i class="bi bi-egg-fried fs-3 text-secondary"></i>
                                        </div>
                                    @endif
                                </div>
                                <h5 class="text-dark">{{ $category->name }}</h5>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">
                        <p>No categories found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="popular-section" id="popular">
        <div class="container">
            <div class="section-header d-flex justify-content-between align-items-end flex-wrap gap-3"
                data-aos="fade-up">
                <div><span class="section-badge">Popular</span>
                    <h2 class="section-title">Most <span class="text-gradient">Ordered</span> Foods</h2>
                </div>
                <div class="filter-tabs">
                    <button class="filter-btn active" data-filter="all">All</button>
                    <button class="filter-btn" data-filter="burger">Burgers</button>
                    <button class="filter-btn" data-filter="pizza">Pizza</button>
                    <button class="filter-btn" data-filter="asian">Asian</button>
                </div>
            </div>
            <div class="row g-4 mt-4" id="foodGrid">
                @forelse($popularItems as $item)
                    <div class="col-md-6 col-lg-3 food-item" data-category="{{ $item->category ? $item->category->slug : 'all' }}" data-aos="fade-up">
                        <div class="food-card h-100">
                            <div class="food-img-wrapper position-relative">
                                @if($item->image)
                                    <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" class="food-img w-100" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center w-100" style="height: 200px;">
                                        <i class="bi bi-image fs-1 text-muted"></i>
                                    </div>
                                @endif
                                <div class="favorite-btn-wrapper position-absolute top-0 start-0 m-3">
                                    <button class="btn btn-favorite {{ $item->isLikedBy(auth()->user()) ? 'active' : '' }}" onclick="toggleLike({{ $item->id }}, this)">
                                        <i class="bi {{ $item->isLikedBy(auth()->user()) ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                    </button>
                                </div>
                                <span class="badge badge-popular position-absolute top-0 end-0 m-3">{{ $item->category ? $item->category->name : 'Popular' }}</span>
                            </div>
                            <div class="food-content p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="food-title mb-0 fw-bold">{{ $item->name }}</h5>
                                    <span class="food-price text-primary fw-bold">${{ $item->price }}</span>
                                </div>
                                <p class="text-muted small mb-3 text-truncate">{{ $item->description }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="rating text-warning small">
                                        <i class="bi bi-star-fill"></i> 4.8
                                    </div>
                                    <button class="btn btn-add-cart btn-sm btn-outline-primary rounded-pill" onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->price }})">
                                        Add <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-5">
                        <p>No popular items found at the moment.</p>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-5" data-aos="fade-up"><a href="{{ route('menu.index') }}" class="btn btn-view-all text-decoration-none">View All Menu <i
                        class="bi bi-arrow-right"></i></a></div>
        </div>
    </section>

    @if(auth()->check() && ($recommendedRestaurants->isNotEmpty() || $recommendedItems->isNotEmpty()))
    <section class="recommended-section bg-light py-5" id="recommended">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up">
                <span class="section-badge bg-primary text-white px-3 py-1 rounded-pill">For You</span>
                <h2 class="section-title mt-2">Personalized <span class="text-gradient">Recommendations</span></h2>
                <p class="section-subtitle">Based on your past orders and likes</p>
            </div>
            
            @if($recommendedItems->isNotEmpty())
            <div class="recommended-items mt-5">
                <h4 class="mb-4">Recommended Dishes</h4>
                <div class="row g-4">
                    @foreach($recommendedItems as $item)
                        <div class="col-md-6 col-lg-3 food-item" data-aos="fade-up">
                            <div class="food-card h-100 bg-white shadow-sm rounded-4 overflow-hidden" style="transition: transform 0.3s ease;">
                                <div class="food-img-wrapper position-relative">
                                    @if($item->image)
                                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" class="food-img w-100" style="height: 180px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center w-100" style="height: 180px;">
                                            <i class="bi bi-image fs-1 text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="favorite-btn-wrapper position-absolute top-0 start-0 m-3">
                                        <button class="btn btn-favorite {{ $item->isLikedBy(auth()->user()) ? 'active' : '' }}" onclick="toggleLike({{ $item->id }}, this)">
                                            <i class="bi {{ $item->isLikedBy(auth()->user()) ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                        </button>
                                    </div>
                                    <span class="badge bg-primary position-absolute top-0 end-0 m-3 rounded-pill shadow-sm">{{ $item->restaurant ? $item->restaurant->name : 'Restaurant' }}</span>
                                </div>
                                <div class="food-content p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h5 class="food-title mb-0 fw-bold fs-6">{{ $item->name }}</h5>
                                        <span class="food-price text-primary fw-bold">${{ $item->price }}</span>
                                    </div>
                                    <p class="text-muted small mb-3 text-truncate">{{ $item->description }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <button class="btn btn-add-cart btn-sm btn-outline-primary rounded-pill w-100" onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->price }})">
                                            Add to Cart <i class="bi bi-cart-plus ms-1"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if($recommendedRestaurants->isNotEmpty())
            <div class="recommended-restaurants mt-5">
                <h4 class="mb-4">Restaurants You Might Like</h4>
                <div class="row g-4">
                    @foreach($recommendedRestaurants as $restaurant)
                    <div class="col-md-6 col-lg-3" data-aos="fade-up">
                        <a href="{{ route('restaurants.show', $restaurant->id) }}" class="text-decoration-none text-dark">
                            <div class="restaurant-card bg-white rounded-4 shadow-sm overflow-hidden h-100" style="transition: transform 0.3s ease;">
                                <div class="position-relative">
                                    @if($restaurant->image)
                                        <img src="{{ Storage::url($restaurant->image) }}" class="w-100 object-fit-cover" style="height: 160px; object-fit: cover;" alt="{{ $restaurant->name }}">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center w-100" style="height: 160px;">
                                            <i class="bi bi-shop fs-1 text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="position-absolute bottom-0 start-0 w-100 p-2" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                                        <div class="d-flex align-items-center gap-2 text-white">
                                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>{{ number_format($restaurant->reviews_avg_rating ?? 0, 1) }}</span>
                                            <small>({{ $restaurant->reviews_count ?? 0 }} reviews)</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-3">
                                    <h5 class="mb-1 text-truncate">{{ $restaurant->name }}</h5>
                                    <p class="text-muted small mb-0 text-truncate"><i class="bi bi-geo-alt me-1"></i>{{ $restaurant->address }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
    @endif

    <section class="offers-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="offer-card offer-primary">
                        <div class="offer-content"><span class="offer-badge">Limited Time</span>
                            <h3>Get 50% OFF</h3>
                            <p>On your first order! Use code <strong>FIRST50</strong></p><a href="{{ route('menu.index') }}"
                                class="btn btn-offer text-decoration-none">Order Now</a>
                        </div>
                        <div class="offer-image"><img
                                src="https://images.unsplash.com/photo-1551782450-a2132b4ba21d?w=300" alt="Deal"></div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="offer-card offer-secondary">
                        <div class="offer-content"><span class="offer-badge">Free Delivery</span>
                            <h3>Free Delivery Week</h3>
                            <p>All orders over $25 get free delivery!</p><button class="btn btn-offer-outline">Learn
                                More</button>
                        </div>
                        <div class="offer-image"><img
                                src="https://images.unsplash.com/photo-1571091718767-18b5b1457add?w=300" alt="Delivery">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="how-it-works-section" id="how-it-works">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up"><span class="section-badge">Simple Steps</span>
                <h2 class="section-title">How It <span class="text-gradient">Works</span></h2>
            </div>
            <div class="row g-4 mt-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up">
                    <div class="step-card">
                        <div class="step-number">01</div>
                        <div class="step-icon"><i class="bi bi-geo-alt"></i></div>
                        <h4>Set Location</h4>
                        <p>Enter your address</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-card">
                        <div class="step-number">02</div>
                        <div class="step-icon"><i class="bi bi-search"></i></div>
                        <h4>Choose Food</h4>
                        <p>Browse menus</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-card">
                        <div class="step-number">03</div>
                        <div class="step-icon"><i class="bi bi-credit-card"></i></div>
                        <h4>Easy Payment</h4>
                        <p>Pay securely</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-card">
                        <div class="step-number">04</div>
                        <div class="step-icon"><i class="bi bi-emoji-smile"></i></div>
                        <h4>Enjoy Food</h4>
                        <p>Get it delivered</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="reviews-section" id="reviews">
        <div class="container">
            <div class="section-header text-center" data-aos="fade-up"><span class="section-badge">Reviews</span>
                <h2 class="section-title">What Our <span class="text-gradient">Customers</span> Say</h2>
            </div>
            <div class="row g-4 mt-4">
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="review-card">
                        <div class="review-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i></div>
                        <p class="review-text">"Amazing service! Food arrived hot and fresh. Definitely my go-to for
                            food delivery!"</p>
                        <div class="reviewer"><img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah">
                            <div class="reviewer-info">
                                <h5>Sarah Johnson</h5><span>Verified Customer</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="review-card featured">
                        <div class="review-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i></div>
                        <p class="review-text">"Best food delivery in town! Great variety and excellent customer
                            support. 10/10!"</p>
                        <div class="reviewer"><img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael">
                            <div class="reviewer-info">
                                <h5>Michael Chen</h5><span>Verified Customer</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="review-card">
                        <div class="review-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-half"></i></div>
                        <p class="review-text">"Love the exclusive discounts! Saved so much while enjoying delicious
                            meals."</p>
                        <div class="reviewer"><img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emily">
                            <div class="reviewer-info">
                                <h5>Emily Davis</h5><span>Verified Customer</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="newsletter-section">
        <div class="container">
            <div class="newsletter-wrapper" data-aos="zoom-in">
                <div class="newsletter-content">
                    <h3>Get Exclusive Deals</h3>
                    <p>Subscribe and never miss out on special offers</p>
                </div>
                <form class="newsletter-form" id="newsletterForm"><input type="email" placeholder="Enter your email"
                        required><button type="submit">Subscribe <i class="bi bi-send"></i></button></form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
function toggleLike(menuItemId, btn) {
    @auth
        fetch(`/menu-items/${menuItemId}/toggle-like`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const icon = btn.querySelector('i');
                if (data.liked) {
                    btn.classList.add('active');
                    icon.classList.remove('bi-heart');
                    icon.classList.add('bi-heart-fill');
                } else {
                    btn.classList.remove('active');
                    icon.classList.remove('bi-heart-fill');
                    icon.classList.add('bi-heart');
                }
            }
        })
        .catch(error => console.error('Error:', error));
    @else
        window.location.href = "{{ route('login') }}";
    @endauth
}
</script>
<style>
.btn-favorite {
    background: rgba(255, 255, 255, 0.82);
    border: none;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ff4757;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}
.btn-favorite:hover {
    transform: scale(1.1);
    background: white;
}
.btn-favorite.active {
    background: #ff4757;
    color: white;
}
</style>
@endpush

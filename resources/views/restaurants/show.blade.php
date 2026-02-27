@extends('layouts.app')

@section('title', 'Restaurant Details')

@section('content')
    <!-- Restaurant Header -->
    <section class="restaurant-header" id="restaurantHeader">
        <div class="restaurant-banner">
            <img src="{{ $restaurant->image }}" alt="{{ $restaurant->name }}" id="bannerImage">
            <div class="banner-overlay"></div>
        </div>
        <div class="container">
            <div class="restaurant-header-content" data-aos="fade-up">
                <h1 id="restaurantName">{{ $restaurant->name }}</h1>
                <div class="restaurant-meta-header">
                    <span class="rating"><i class="bi bi-star-fill"></i> <span id="restaurantRating">{{ $restaurant->rating }}</span></span>
                    <span id="restaurantReviews">({{ $restaurant->review_count }} reviews)</span>
                    <span class="separator">•</span>
                    <span id="restaurantTags">
                        @if($restaurant->tags)
                            @foreach($restaurant->tags as $tag)
                                <span class="header-tag">{{ $tag }}</span>
                            @endforeach
                        @endif
                    </span>
                </div>
                <div class="restaurant-info-header">
                    <span><i class="bi bi-clock"></i> <span id="deliveryTime">{{ $restaurant->delivery_time }}</span> min</span>
                    <span><i class="bi bi-bicycle"></i> <span id="deliveryFee">
                        @if($restaurant->delivery_fee == 0)
                            Free
                        @else
                            ${{ $restaurant->delivery_fee }}
                        @endif
                    </span> delivery</span>
                    <span><i class="bi bi-basket"></i> Min. $<span id="minOrder">{{ $restaurant->min_order }}</span></span>
                </div>
            </div>
        </div>
    </section>

    <!-- Restaurant Menu -->
    <section class="restaurant-menu-section">
        <div class="container">
            <div class="row">
                <!-- Menu Categories Sidebar -->
                <div class="col-lg-3">
                    <div class="menu-categories-sidebar" data-aos="fade-right">
                        <h5>Menu</h5>
                        <ul class="category-list" id="categoryList">
                            <li class="active" data-category="all">All Items</li>
                            @foreach($restaurant->menuItems->pluck('category.name', 'category.slug')->unique() as $slug => $name)
                                <li data-category="{{ $slug }}">{{ $name }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Menu Items -->
                <div class="col-lg-9">
                    <div class="menu-items-grid" id="menuItemsGrid">
                        @forelse($restaurant->menuItems as $item)
                        <div class="menu-item-card" data-category="{{ $item->category->slug ?? 'other' }}" data-aos="fade-up">
                            <div class="menu-item-image">
                                <img src="{{ $item->image }}" alt="{{ $item->name }}">
                            </div>
                            <div class="menu-item-content">
                                <h5>{{ $item->name }}</h5>
                                <p>{{ $item->description }}</p>
                                <div class="menu-item-footer">
                                    <span class="menu-item-price">${{ $item->price }}</span>
                                    <button class="btn-add-item" 
                                        data-id="{{ $item->id }}" 
                                        data-name="{{ $item->name }}"
                                        data-price="{{ $item->price }}"
                                        data-image="{{ $item->image }}"
                                        data-restaurant="{{ $restaurant->name }}">
                                        <i class="bi bi-plus"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center py-5">
                            <p class="text-muted">No menu items found.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="restaurant-reviews">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
                <h2 class="section-title">Customer <span class="text-gradient">Reviews</span></h2>
            </div>
            <div class="row g-4 mt-3" id="reviewsSection">
                @forelse($restaurant->reviews as $review)
                <div class="col-lg-4" data-aos="fade-up">
                    <div class="review-card">
                        <div class="review-stars">
                            @for($i = 0; $i < 5; $i++)
                                <i class="bi bi-star{{ $i < $review->rating ? '-fill' : '' }}"></i>
                            @endfor
                        </div>
                        <p class="review-text">"{{ $review->comment }}"</p>
                        <div class="reviewer">
                            <img src="{{ $review->user->avatar ?? 'https://ui-avatars.com/api/?name='.$review->user->name }}" alt="{{ $review->user->name }}">
                            <div class="reviewer-info">
                                <h5>{{ $review->user->name }}</h5>
                                <span>{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No reviews yet.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/restaurant-detail.js') }}"></script>
    <script>
        // Pass the ID from Laravel route parameter to JS if needed, 
        // though the JS currently parses URL parameters or uses dummy data.
        // We might need to adjust JS to read from current URL correctly.
    </script>
@endpush

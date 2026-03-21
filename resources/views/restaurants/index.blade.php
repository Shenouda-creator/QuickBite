@extends('layouts.app')

@section('title', 'Restaurants')

@section('content')
    <section class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="section-badge">Discover</span>
                    <h1 class="page-title">Top <span class="text-gradient">Restaurants</span></h1>
                    <p class="page-subtitle">Find the best restaurants delivering to you</p>
                </div>
                <div class="col-lg-6">
                    <form action="{{ route('restaurants.index') }}" method="GET" class="search-box menu-search">
                        @if(request('cuisine'))
                            <input type="hidden" name="cuisine" value="{{ request('cuisine') }}">
                        @endif
                        @if(request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" placeholder="Search restaurants..." id="restaurantSearch" value="{{ request('search') }}" data-autocomplete="restaurants">
                        <button type="submit" class="btn btn-find"><i class="bi bi-search"></i> Search</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Restaurants -->
    <section class="featured-restaurants">
        <div class="container">
            <div class="section-header" data-aos="fade-up">
            <div class="section-badge">Featured</div>
                <h2 class="section-title">Popular <span class="text-gradient">Near You</span></h2>
            </div>
            <div class="row g-4 mt-3" id="featuredGrid">
                <!-- Featured logic can be similar or separate query, for now showing top rated or just handled by main grid if verified, but request implies search on page. 
                     The original page had two sections: Featured and All. 
                     If we want to keep both, we should pass $featuredRestaurants as well.
                     For now, let's just comment out Featured or make it static/hidden if not needed for search task, OR fetch featured in controller.
                     I'll comment it out to focus on search results which usually replace the whole view or just the list.
                     Actually, usually search pages just show results. The "Featured" section might be distracting if searching.
                     I'll conditionally show it only if NO search.
                 -->
                 @if(!request('search') && !request('cuisine'))
                    @foreach($featuredRestaurants as $restaurant)
                    <div class="col-md-6 col-lg-3" data-aos="fade-up">
                        <a href="{{ route('restaurants.show', $restaurant->id) }}" class="restaurant-card featured-card h-100">
                            <div class="restaurant-image">
                                @if($restaurant->image)
                                    <img src="{{ Storage::url($restaurant->image) }}" alt="{{ $restaurant->name }}">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                        <i class="bi bi-shop fs-1 text-muted"></i>
                                    </div>
                                @endif
                                @if($restaurant->promo)
                                    <span class="restaurant-promo">{{ $restaurant->promo }}</span>
                                @endif
                            </div>
                            <div class="restaurant-info">
                                <h5 class="mb-1">{{ $restaurant->name }}</h5>
                                <div class="restaurant-meta">
                                    <span class="rating text-warning"><i class="bi bi-star-fill"></i> {{ $restaurant->rating }}</span>
                                    <span class="reviews text-muted">({{ $restaurant->review_count }})</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                 @endif
            </div>
        </div>
    </section>

    <!-- All Restaurants -->
    <section class="all-restaurants mb-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4" data-aos="fade-up">
                <div class="cuisine-filters mb-0">
                    <a href="{{ route('restaurants.index', ['cuisine' => 'all'] + request()->except('cuisine', 'page')) }}" class="cuisine-btn {{ request('cuisine', 'all') == 'all' ? 'active' : '' }}">All</a>
                    @foreach(['American' => '🍔', 'Italian' => '🍕', 'Asian' => '🍜', 'Japanese' => '🍣', 'Mexican' => '🌮', 'Dessert' => '🍰'] as $key => $icon)
                        <a href="{{ route('restaurants.index', ['cuisine' => $key] + request()->except('cuisine', 'page')) }}" class="cuisine-btn {{ request('cuisine') == $key ? 'active' : '' }}">{{ $icon }} {{ $key }}</a>
                    @endforeach
                </div>
                
                <div class="sort-options">
                    <form action="{{ route('restaurants.index') }}" method="GET" id="sortForm" class="d-flex align-items-center gap-2">
                        @foreach(request()->except('sort', 'page') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <span class="text-muted small fw-bold text-nowrap"><i class="bi bi-sort-down"></i> Sort By:</span>
                        <select name="sort" class="form-select form-select-sm rounded-pill border-0 shadow-sm px-3" onchange="this.form.submit()" style="width: auto; min-width: 150px;">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Most Recent</option>
                            <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                            <option value="delivery_time" {{ request('sort') == 'delivery_time' ? 'selected' : '' }}>Fastest Delivery</option>
                            <option value="min_order" {{ request('sort') == 'min_order' ? 'selected' : '' }}>Lowest Min. Order</option>
                        </select>
                    </form>
                </div>
            </div>

            <div class="row g-4 mt-4" id="restaurantsGrid">
                @forelse($restaurants as $restaurant)
                <div class="col-md-6 col-lg-4" data-aos="fade-up">
                    <a href="{{ route('restaurants.show', $restaurant->id) }}" class="restaurant-card h-100">
                        <div class="restaurant-image">
                            @if($restaurant->image)
                                <img src="{{ Storage::url($restaurant->image) }}" alt="{{ $restaurant->name }}">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                    <i class="bi bi-shop fs-1 text-muted"></i>
                                </div>
                            @endif
                            @if($restaurant->promo)
                                <span class="restaurant-promo">{{ $restaurant->promo }}</span>
                            @endif
                        </div>
                        <div class="restaurant-info">
                            <h5 class="mb-2">{{ $restaurant->name }}</h5>
                            <div class="restaurant-meta mb-3">
                                <span class="rating text-warning"><i class="bi bi-star-fill"></i> {{ $restaurant->rating }}</span>
                                <span class="reviews text-muted">({{ $restaurant->review_count }} reviews)</span>
                            </div>
                            <div class="restaurant-tags mb-3">
                                @if($restaurant->tags)
                                    @foreach($restaurant->tags as $tag)
                                        <span class="tag">{{ $tag }}</span>
                                    @endforeach
                                @endif
                            </div>
                            <div class="restaurant-delivery text-muted small mb-2">
                                <span class="me-3"><i class="bi bi-clock"></i> {{ $restaurant->delivery_time }} min</span>
                                <span>
                                    @if($restaurant->delivery_fee == 0)
                                        <i class="bi bi-bicycle"></i> Free Delivery
                                    @else
                                        <i class="bi bi-bicycle"></i> ${{ $restaurant->delivery_fee }} delivery
                                    @endif
                                </span>
                            </div>
                            <div class="restaurant-min-order text-muted small">
                                Min. order: ${{ $restaurant->min_order }}
                            </div>
                        </div>
                    </a>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <div class="empty-state">
                        <i class="bi bi-search fs-1 text-muted mb-3 d-block"></i>
                        <h4 class="text-muted">No restaurants found</h4>
                        <p class="text-muted">Try adjusting your search or filters</p>
                    </div>
                </div>
                @endforelse
            </div>
            
            <div class="mt-4">
                {{ $restaurants->withQueryString()->links('pagination::custom') }}
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/restaurants.js') }}"></script>
    <script>
        // Helper to generate route for JS - Only needed if other JS uses it
        window.restaurantRoute = "{{ route('restaurants.show', ':id') }}";
    </script>
@endpush

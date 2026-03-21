@extends('layouts.app')

@section('title', $restaurant->name . ' - Details')

@section('content')
    <!-- Page Header (Sync with Menu Page) -->
    <section class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="section-badge">{{ $restaurant->cuisine->name ?? 'Restaurant' }}</span>
                        <div class="restaurant-badges d-flex gap-2">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                                <i class="bi bi-star-fill me-1"></i> {{ $restaurant->rating }}
                            </span>
                        </div>
                    </div>
                    <h1 class="page-title"><span class="text-gradient">{{ $restaurant->name }}</span></h1>
                    <div class="restaurant-meta d-flex flex-wrap gap-4 mt-3 text-muted fw-500">
                        <span><i class="bi bi-clock me-2 text-primary"></i> {{ $restaurant->delivery_time }} min</span>
                        <span><i class="bi bi-bicycle me-2 text-primary"></i> 
                            @if($restaurant->delivery_fee == 0) Free Delivery @else ${{ $restaurant->delivery_fee }} Delivery @endif
                        </span>
                        <span><i class="bi bi-basket me-2 text-primary"></i> Min. ${{ $restaurant->min_order }}</span>
                    </div>
                </div>
                <div class="col-lg-5" data-aos="fade-left">
                    <div class="search-box menu-search">
                        <i class="bi bi-search"></i>
                        <input type="text" placeholder="Search in menu..." id="itemSearch" data-autocomplete="menu_items">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="menu-content pb-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar (Sync with Menu Page) -->
                <div class="col-lg-3">
                    <div class="filter-sidebar" data-aos="fade-right">
                        <div class="filter-group">
                            <h6>Categories</h6>
                            <div class="filter-options" id="categoryFilter">
                                <label class="filter-option">
                                    <input type="radio" name="category" value="all" checked>
                                    <span>All Items</span>
                                    <span class="count">{{ $restaurant->menuItems->count() }}</span>
                                </label>
                                @foreach($restaurant->menuItems->groupBy('category_id') as $catId => $items)
                                    @php $category = $items->first()->category; @endphp
                                    @if($category)
                                        <label class="filter-option">
                                            <input type="radio" name="category" value="{{ $category->slug }}">
                                            <span>{{ $category->name }}</span>
                                            <span class="count">{{ $items->count() }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Menu Items Container (Sync with Menu Page) -->
                <div class="col-lg-9">
                    <div class="menu-header mb-4 d-flex justify-content-between align-items-center">
                        <div class="results-info">
                            Showing <span id="resultCount" class="fw-bold">{{ $restaurant->menuItems->count() }}</span> items
                        </div>
                        <div class="sort-options">
                            <label class="me-2 text-muted small">Sort by:</label>
                            <select class="form-select form-select-sm border-0 bg-light rounded-3 px-3 py-2 fw-600" id="sortSelect">
                                <option value="default">Default</option>
                                <option value="price-low">Price: Low to High</option>
                                <option value="price-high">Price: High to Low</option>
                                <option value="popular">Popularity</option>
                            </select>
                        </div>
                    </div>

                    <div class="menu-items-grid" id="menuItemsGrid">
                        @forelse($restaurant->menuItems as $item)
                            <div class="menu-item-card" 
                                 data-category="{{ $item->category->slug ?? 'other' }}"
                                 data-price="{{ $item->price }}"
                                 data-name="{{ strtolower($item->name) }}"
                                 data-aos="fade-up">
                                <div class="item-image position-relative">
                                    <img src="{{ $item->image ? Storage::url($item->image) : asset('images/clean-plate.jpg') }}" 
                                         alt="{{ $item->name }}" 
                                         class="img-fluid w-100 h-100 object-fit-cover">
                                    <div class="favorite-btn-wrapper position-absolute top-0 start-0 m-3">
                                        <button class="btn btn-favorite {{ $item->isLikedBy(auth()->user()) ? 'active' : '' }}" 
                                                onclick="toggleLike({{ $item->id }}, this)">
                                            <i class="bi {{ $item->isLikedBy(auth()->user()) ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="item-content p-4">
                                    <h5 class="item-name mb-1 fw-700">{{ $item->name }}</h5>
                                    <p class="item-description text-muted small mb-4 line-clamp-2" style="height: 2.8rem;">
                                        {{ $item->description }}
                                    </p>
                                    <div class="item-footer d-flex justify-content-between align-items-center">
                                        <div class="item-price">
                                            <span class="current-price fw-800 fs-5 text-primary">${{ number_format($item->price, 2) }}</span>
                                        </div>
                                        <button class="btn btn-add-to-cart btn-sm px-3 py-2 rounded-pill fw-600"
                                                data-id="{{ $item->id }}"
                                                data-name="{{ $item->name }}"
                                                data-price="{{ $item->price }}"
                                                data-image="{{ $item->image ? Storage::url($item->image) : asset('images/clean-plate.jpg') }}">
                                            <i class="bi bi-cart-plus me-1"></i> Add
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <div class="no-items-message">
                                    <i class="bi bi-search fs-1 text-muted opacity-25 d-block mb-3"></i>
                                    <h5 class="text-muted fw-bold">No items found</h5>
                                    <p class="text-muted small">Try searching for something else or browse another category.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- No Results Placeholder -->
                    <div id="noResults" class="col-12 text-center py-5 d-none">
                        <div class="no-items-message py-5">
                            <i class="bi bi-emoji-frown fs-1 text-muted opacity-25 d-block mb-3"></i>
                            <h5 class="text-muted fw-bold">No results matching your filter</h5>
                            <p class="text-muted small">We couldn't find any items in this category.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section (Sync Style) -->
    <section class="reviews-section py-6 bg-light bg-opacity-50">
        <div class="container">
            <div class="row mb-5">
                <div class="col-md-8 mx-auto text-center" data-aos="fade-up">
                    <span class="section-badge">Social Proof</span>
                    <h2 class="section-title">What our <span class="text-gradient">Customers</span> say</h2>
                </div>
            </div>
            <div class="row g-4">
                @forelse($restaurant->reviews->take(3) as $review)
                    <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="review-card p-4 rounded-4 bg-white shadow-sm border-0 h-100">
                            <div class="review-stars text-warning mb-3">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                @endfor
                            </div>
                            <p class="review-text text-muted fst-italic mb-4">"{{ $review->comment }}"</p>
                            <div class="reviewer d-flex align-items-center gap-3">
                                <img src="{{ $review->user->avatar ? Storage::url($review->user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($review->user->name) }}" 
                                     class="rounded-circle shadow-sm" width="45" height="45">
                                <div class="reviewer-info">
                                    <h6 class="mb-0 fw-bold">{{ $review->user->name }}</h6>
                                    <span class="text-muted small">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">No reviews yet for this restaurant.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/restaurant-detail.js') }}"></script>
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
@endpush

@push('styles')
    <style>
        .page-header { background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 80px 0 60px; }
        [data-theme="dark"] .page-header { background: linear-gradient(135deg, #12122b 0%, #0a0a1a 100%); }
        
        .filter-sidebar { background: var(--theme-bg-card); padding: 25px; border-radius: 20px; box-shadow: var(--shadow-sm); }
        .filter-group h6 { font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 0.8rem; margin-bottom: 20px; color: var(--primary); }
        .filter-options { display: flex; flex-direction: column; gap: 8px; }
        .filter-option { 
            display: flex; align-items: center; gap: 12px; padding: 12px 15px; border-radius: 12px; 
            cursor: pointer; transition: all 0.3s ease; border: 1px solid transparent; width: 100%;
        }
        .filter-option:hover { background: var(--theme-bg-subtle-alt); }
        .filter-option input { display: none; }
        .filter-option:has(input:checked) { background: var(--primary); color: white; box-shadow: 0 8px 20px rgba(255, 107, 53, 0.25); }
        .filter-option .count { margin-left: auto; font-size: 0.8rem; opacity: 0.7; }
        
        .menu-item-card { background: var(--theme-bg-card); border-radius: 20px; overflow: hidden; border: 1px solid var(--theme-border); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .menu-item-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-md); border-color: var(--primary); }
        .item-image { height: 180px; overflow: hidden; }
        .item-image img { transition: transform 0.5s ease; }
        .menu-item-card:hover .item-image img { transform: scale(1.1); }
        
        .btn-favorite { background: rgba(255, 255, 255, 0.9); border: none; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; color: #ff4757; transition: all 0.3s ease; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .btn-favorite.active { background: #ff4757; color: white; }
        
        .btn-add-to-cart { background: var(--primary); color: white; border: none; transition: all 0.3s ease; }
        .btn-add-to-cart:hover { background: var(--primary-dark); transform: scale(1.05); }
        
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .fw-500 { font-weight: 500; }
        .fw-600 { font-weight: 600; }
        .fw-700 { font-weight: 700; }
        .fw-800 { font-weight: 800; }
        .py-6 { padding: 6rem 0; }
    </style>
@endpush

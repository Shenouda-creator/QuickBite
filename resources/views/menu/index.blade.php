@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <section class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="section-badge">Explore</span>
                    <h1 class="page-title">Our <span class="text-gradient">Menu</span></h1>
                    <p class="page-subtitle">Discover delicious food from the best restaurants</p>
                </div>
                <div class="col-lg-6">
                    <div class="search-box menu-search">
                        <i class="bi bi-search"></i>
                        <input type="text" placeholder="Search for food..." id="menuSearch">
                        <button class="btn btn-find" id="searchBtn"><i class="bi bi-search"></i> Search</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="menu-content">
        <div class="container">
            <div class="row">
                <!-- Sidebar Filters -->
                <div class="col-lg-3">
                    <div class="filter-sidebar" data-aos="fade-right">
                        <div class="filter-header">
                            <h5><i class="bi bi-funnel"></i> Filters</h5>
                            <button class="btn-clear" id="clearFilters">Clear All</button>
                        </div>

                        <!-- Categories -->
                        <div class="filter-group">
                            <h6>Categories</h6>
                            <div class="filter-options">
                                <label class="filter-option">
                                    <a href="{{ route('menu.index') }}" class="text-decoration-none d-block">
                                        <input type="radio" name="category" value="all" {{ !request('category') ? 'checked' : '' }}> All Items
                                    </a>
                                </label>
                                @foreach($categories as $category)
                                    <label class="filter-option">
                                        <a href="{{ route('menu.index', ['category' => $category->slug]) }}" class="text-decoration-none d-block">
                                            <input type="radio" name="category" value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'checked' : '' }}> {{ $category->name }}
                                        </a>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="filter-group">
                            <h6>Price Range</h6>
                            <div class="price-range">
                                <input type="range" min="0" max="50" value="50" id="priceRange">
                                <div class="price-labels">
                                    <span>$0</span>
                                    <span id="priceValue">$50</span>
                                </div>
                            </div>
                        </div>

                        <!-- Rating -->
                        <div class="filter-group">
                            <h6>Rating</h6>
                            <div class="filter-options">
                                <label class="filter-option">
                                    <input type="radio" name="rating" value="4.5"> 4.5+ ⭐
                                    <span class="checkmark radio"></span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="rating" value="4"> 4+ ⭐
                                    <span class="checkmark radio"></span>
                                </label>
                                <label class="filter-option">
                                    <input type="radio" name="rating" value="3.5"> 3.5+ ⭐
                                    <span class="checkmark radio"></span>
                                </label>
                            </div>
                        </div>

                        <!-- Dietary -->
                        <div class="filter-group">
                            <h6>Dietary</h6>
                            <div class="filter-options">
                                <label class="filter-option">
                                    <input type="checkbox" value="vegetarian"> 🥬 Vegetarian
                                    <span class="checkmark"></span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" value="vegan"> 🌱 Vegan
                                    <span class="checkmark"></span>
                                </label>
                                <label class="filter-option">
                                    <input type="checkbox" value="halal"> Halal
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Menu Grid -->
                <div class="col-lg-9">
                    <div class="menu-header">
                        <div class="results-info">
                            <span id="resultCount">{{ $menuItems->total() }}</span> items found
                        </div>
                        <div class="sort-options">
                            <label>Sort by:</label>
                            <select id="sortSelect">
                                <option value="popular">Most Popular</option>
                                <option value="rating">Highest Rated</option>
                                <option value="price-low">Price: Low to High</option>
                                <option value="price-high">Price: High to Low</option>
                                <option value="newest">Newest</option>
                            </select>
                        </div>
                    </div>



                    <!-- Menu Items Grid -->
                    <div class="menu-items-grid">
                        @if($menuItems->count() > 0)
                            @foreach($menuItems as $item)
                                <div class="menu-item-card" data-item-id="{{ $item->id }}">
                                    <div class="item-image">
                                        <img src="{{ $item->image ? Storage::url($item->image) : 'data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'300\' viewBox=\'0 0 400 300\'%3E%3Crect fill=\'%23eee\' width=\'400\' height=\'300\'/%3E%3Ctext fill=\'%23999\' x=\'50%25\' y=\'50%25\' dominant-baseline=\'middle\' text-anchor=\'middle\' font-family=\'sans-serif\' font-size=\'18\'%3ENo image%3C/text%3E%3C/svg%3E' }}" alt="{{ $item->name }}" class="img-fluid">
                                        <div class="favorite-btn-wrapper position-absolute top-0 start-0 m-3">
                                            <button class="btn btn-favorite {{ $item->isLikedBy(auth()->user()) ? 'active' : '' }}" onclick="toggleLike({{ $item->id }}, this)">
                                                <i class="bi {{ $item->isLikedBy(auth()->user()) ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                            </button>
                                        </div>
                                        {{-- @if($item->badge)
                                            <span class="item-badge badge-{{ $item->badge }}">
                                                @if($item->badge == 'hot')
                                                    🔥 Hot
                                                @elseif($item->badge == 'new')
                                                    ✨ New
                                                @elseif($item->badge == 'bestseller')
                                                    ⭐ Bestseller
                                                @endif
                                            </span>
                                        @endif --}}
                                        @if($item->old_price)
                                            <span class="discount-badge">
                                                -{{ round(((($item->old_price - $item->price) / $item->old_price) * 100)) }}%
                                            </span>
                                        @endif
                                    </div>
                                    <div class="item-content">
                                        <h5 class="item-name">{{ $item->name }}</h5>
                                        <p class="item-restaurant">{{ $item->restaurant->name }}</p>
                                        <p class="item-description">{{ Str::limit($item->description, 50) }}</p>
                                        <div class="item-footer">
                                            <div class="item-price">
                                                <span class="current-price">${{ number_format($item->price, 2) }}</span>
                                                @if($item->old_price)
                                                    <span class="old-price">${{ number_format($item->old_price, 2) }}</span>
                                                @endif
                                            </div>
                                            <button class="btn btn-add-to-cart" data-id="{{ $item->id }}">
                                                <i class="bi bi-cart-plus"></i> Add
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="no-items-message">
                                <p>No menu items found. Try adjusting your filters.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Pagination -->
                    @if($menuItems->hasPages())
                        <div class="pagination-wrapper mt-5">
                            <nav>
                                <ul class="pagination justify-content-center">
                                    {{-- Previous Page Link --}}
                                    @if ($menuItems->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">← Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $menuItems->previousPageUrl() }}">← Previous</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($menuItems->getUrlRange(1, $menuItems->lastPage()) as $page => $url)
                                        @if ($page == $menuItems->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link">
                                                    {{ $page }}
                                                    <span class="sr-only">(current)</span>
                                                </span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if ($menuItems->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $menuItems->nextPageUrl() }}">Next →</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">Next →</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/menu.js') }}"></script>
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
        .item-image { position: relative; }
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
            z-index: 10;
        }
        [data-theme="dark"] .btn-favorite {
            background: rgba(31, 31, 58, 0.82);
            color: #ff4757;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .btn-favorite:hover {
            transform: scale(1.1);
            background: white;
        }
        [data-theme="dark"] .btn-favorite:hover {
            background: #2d2d5a;
        }
        .btn-favorite.active {
            background: #ff4757;
            color: white;
        }
    </style>
@endpush

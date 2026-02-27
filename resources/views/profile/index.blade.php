@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <section class="profile-section">
        <div class="container">
            <div class="row g-4">
                <!-- Sidebar -->
                <div class="col-lg-3" data-aos="fade-right">
                    <div class="profile-sidebar">
                        <div class="profile-avatar">
                            <img src="{{ $user->avatar ? Storage::url($user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random' }}" alt="Profile" id="profileAvatarImg">
                            <button class="btn-edit-avatar" onclick="document.getElementById('avatarInput').click()"><i class="bi bi-camera"></i></button>
                            <input type="file" id="avatarInput" style="display: none;" accept="image/*">
                        </div>
                        <h4 class="profile-name">{{ $user->name }}</h4>
                        <p class="profile-email">{{ $user->email }}</p>
                        <div class="profile-stats">
                            <div class="stat">
                                <span class="stat-value">{{ $user->orders->count() }}</span>
                                <span class="stat-label">Orders</span>
                            </div>
                            <div class="stat">
                                <span class="stat-value">${{ number_format($user->orders->sum('total_amount'), 2) }}</span>
                                <span class="stat-label">Spent</span>
                            </div>
                        </div>
                        <nav class="profile-nav">
                            <a href="#" class="profile-nav-item active" data-tab="orders">
                                <i class="bi bi-bag"></i> My Orders
                            </a>
                            <a href="#" class="profile-nav-item" data-tab="addresses">
                                <i class="bi bi-geo-alt"></i> Addresses
                            </a>
                            <a href="#" class="profile-nav-item" data-tab="payments">
                                <i class="bi bi-credit-card"></i> Payment Methods
                            </a>
                            <a href="#" class="profile-nav-item" data-tab="favorites">
                                <i class="bi bi-heart"></i> Favorites
                            </a>
                            <a href="#" class="profile-nav-item" data-tab="settings">
                                <i class="bi bi-gear"></i> Settings
                            </a>
                            <a href="{{ route('home') }}" class="profile-nav-item logout">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Content -->
                <div class="col-lg-9" data-aos="fade-left">
                    <!-- Orders Tab -->
                    <div class="profile-content-card" id="ordersTab">
                        <div class="content-header">
                            <h3><i class="bi bi-bag"></i> My Orders</h3>
                            <div class="order-filter">
                                <select id="orderFilter">
                                    <option value="all">All Orders</option>
                                    <option value="active">Active</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                        </div>

                        <div class="orders-list">
                            @forelse($orders as $order)
                                <div class="order-card">
                                    <div class="order-card-header">
                                        <div>
                                            <span class="order-number">#{{ $order->order_number ?? $order->id }}</span>
                                            <span class="order-status {{ $order->status }}">{{ ucfirst($order->status) }}</span>
                                        </div>
                                        <span class="order-date">{{ $order->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <div class="order-card-body">
                                        <div class="order-restaurant">
                                            @if($order->restaurant && $order->restaurant->image)
                                                <img src="{{ Storage::url($order->restaurant->image) }}" alt="Restaurant">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center border rounded" style="width: 50px; height: 50px;">
                                                    <i class="bi bi-shop"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h5>{{ $order->restaurant ? $order->restaurant->name : 'N/A' }}</h5>
                                                <p>
                                                    @foreach($order->items as $item)
                                                        {{ $item->quantity }}x {{ $item->menuItem->name }}{{ !$loop->last ? ', ' : '' }}
                                                    @endforeach
                                                </p>
                                            </div>
                                        </div>
                                        <div class="order-total">
                                            <span class="total-label">Total</span>
                                            <span class="total-value">${{ number_format($order->total_amount, 2) }}</span>
                                        </div>
                                    </div>
                                    <div class="order-card-actions">
                                        <button class="btn btn-reorder">Reorder</button>
                                        <a href="{{ route('orders.track') }}?order={{ $order->order_number ?? $order->id }}" class="btn btn-track">View Details</a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-bag-x fs-1 d-block mb-2"></i>
                                    <p>You haven't placed any orders yet.</p>
                                    <a href="{{ route('menu.index') }}" class="btn btn-primary rounded-pill mt-2">Order Now</a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Addresses Tab -->
                    <div class="profile-content-card" id="addressesTab" style="display: none;">
                        <div class="content-header">
                            <h3><i class="bi bi-geo-alt"></i> Saved Addresses</h3>
                            <button class="btn btn-add-new"><i class="bi bi-plus"></i> Add New</button>
                        </div>
                        <div class="addresses-list" id="addressesList">
                            @forelse($user->addresses as $address)
                                <div class="address-card {{ $address->is_default ? 'primary' : '' }}" id="address-{{ $address->id }}">
                                    @if($address->is_default)
                                        <div class="address-badge">Primary</div>
                                    @endif
                                    <div class="address-content">
                                        <h5><i class="bi bi-{{ strtolower($address->type) == 'home' ? 'house' : 'building' }}"></i> {{ $address->type }}</h5>
                                        <p>{{ $address->address_line }}<br>{{ $address->city }}</p>
                                    </div>
                                    <div class="address-actions">
                                        <button class="btn-edit" onclick="editAddress({{ json_encode($address) }})"><i class="bi bi-pencil"></i></button>
                                        <button class="btn-delete" onclick="deleteAddress({{ $address->id }})"><i class="bi bi-trash"></i></button>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted w-100">
                                    <p>No addresses saved yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Address Modal (Bootstrap style) -->
                    <div class="modal fade" id="addressModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold" id="addressModalLabel">Add New Address</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="addressForm">
                                        <input type="hidden" id="addressId">
                                        <div class="mb-3">
                                            <label class="form-label">Address Type</label>
                                            <select class="form-select" id="addressType" required>
                                                <option value="Home">Home</option>
                                                <option value="Work">Work</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Address Line</label>
                                            <input type="text" class="form-control" id="addressLine" placeholder="Street name and house number" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">City</label>
                                            <input type="text" class="form-control" id="addressCity" placeholder="City" required>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" id="addressDefault">
                                            <label class="form-check-label" for="addressDefault">Set as primary address</label>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill">Save Address</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Methods Tab -->
                    <div class="profile-content-card" id="paymentsTab" style="display: none;">
                        <div class="content-header">
                            <h3><i class="bi bi-credit-card"></i> Payment Methods</h3>
                            <button class="btn btn-add-new"><i class="bi bi-plus"></i> Add Card</button>
                        </div>
                        <div class="payment-cards-list">
                            <div class="saved-card primary">
                                <div class="card-badge">Primary</div>
                                <div class="card-brand"><i class="bi bi-credit-card-2-front"></i> Visa</div>
                                <div class="card-number">•••• •••• •••• 4242</div>
                                <div class="card-expiry">Expires 09/27</div>
                                <div class="card-actions">
                                    <button class="btn-delete"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                            <div class="saved-card">
                                <div class="card-brand"><i class="bi bi-credit-card-2-front"></i> Mastercard</div>
                                <div class="card-number">•••• •••• •••• 8888</div>
                                <div class="card-expiry">Expires 03/26</div>
                                <div class="card-actions">
                                    <button class="btn-delete"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Favorites Tab -->
                    <div class="profile-content-card" id="favoritesTab" style="display: none;">
                        <div class="content-header">
                            <h3><i class="bi bi-heart"></i> My Favorites</h3>
                        </div>
                        <div class="row g-3" id="favoritesGrid">
                            @forelse(auth()->user()->likedMenuItems as $item)
                                <div class="col-md-6" id="favorite-item-{{ $item->id }}">
                                    <div class="favorite-item">
                                        @if($item->image)
                                            <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; border-radius: 12px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div class="favorite-info">
                                            <h5>{{ $item->name }}</h5>
                                            <p>{{ $item->restaurant->name }}</p>
                                            <span class="favorite-price">${{ $item->price }}</span>
                                        </div>
                                        <button class="btn-remove-favorite" onclick="removeFavorite({{ $item->id }}, this)">
                                            <i class="bi bi-heart-fill"></i>
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center text-muted py-5">
                                    <i class="bi bi-heart fs-1 d-block mb-2"></i>
                                    <p>You haven't liked any items yet.</p>
                                    <a href="{{ route('home') }}#popular" class="btn btn-sm btn-outline-primary rounded-pill mt-2">Explore Menu</a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Settings Tab -->
                    <div class="profile-content-card" id="settingsTab" style="display: none;">
                        <div class="content-header">
                            <h3><i class="bi bi-gear"></i> Account Settings</h3>
                        </div>
                        <form class="settings-form">
                            <div class="settings-section">
                                <h5>Personal Information</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" value="{{ $user->name }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" value="{{ $user->email }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone</label>
                                        <input type="tel" class="form-control" value="{{ $user->phone ?? 'Add phone number' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="settings-section">
                                <h5>Preferences</h5>
                                <div class="preference-item">
                                    <div>
                                        <span class="preference-label">Email Notifications</span>
                                        <span class="preference-desc">Receive order updates and promotions</span>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="email_notifications" id="emailNotif" {{ $user->email_notifications ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div class="preference-item">
                                    <div>
                                        <span class="preference-label">SMS Notifications</span>
                                        <span class="preference-desc">Get delivery updates via text</span>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="sms_notifications" id="smsNotif" {{ $user->sms_notifications ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div class="preference-item">
                                    <div>
                                        <span class="preference-label">Dark Mode</span>
                                        <span class="preference-desc">Toggle dark theme</span>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" name="dark_mode" id="darkMode" {{ $user->dark_mode ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-save">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/profile.js') }}"></script>
    <script>
        // Profile tab switching and settings logic
        function removeFavorite(menuItemId, btn) {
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
                if (data.success && !data.liked) {
                    const item = document.getElementById(`favorite-item-${menuItemId}`);
                    item.style.opacity = '0';
                    setTimeout(() => {
                        item.remove();
                        if (document.querySelectorAll('.favorite-item').length === 0) {
                            location.reload(); // Quick way to show empty message
                        }
                    }, 300);
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
@endpush

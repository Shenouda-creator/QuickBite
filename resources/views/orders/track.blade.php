@extends('layouts.app')

@section('title', 'Track Order')

@section('content')
    <section class="tracking-section">
        <div class="container">
            <!-- Order Search -->
            <div class="order-search-card" data-aos="fade-up">
                <h2><i class="bi bi-search"></i> Track Your Order</h2>
                <div class="order-search-input">
                    <input type="text" id="orderIdInput" placeholder="Enter your order ID (e.g., QB123ABC)">
                    <button class="btn btn-find" id="trackBtn"><i class="bi bi-search"></i> Track</button>
                </div>
            </div>

            <!-- Order Status -->
            <div class="order-status-card" id="orderStatusCard" data-aos="fade-up">
                <div class="order-status-header">
                    <div>
                        <h3>Order <span id="orderId">#QB123ABC</span></h3>
                        <p class="order-date">Placed on <span id="orderDate">Jan 30, 2026 at 3:15 PM</span></p>
                    </div>
                    <div class="order-eta">
                        <span class="eta-label">Estimated Delivery</span>
                        <span class="eta-time" id="etaTime">25-30 min</span>
                    </div>
                </div>

                <!-- Progress Steps -->
                <div class="order-progress">
                    <div class="progress-track">
                        <div class="progress-fill" id="progressFill" style="width: 25%"></div>
                    </div>
                    <div class="progress-steps">
                        <div class="tracking-step completed" id="step1">
                            <div class="step-icon"><i class="bi bi-check-lg"></i></div>
                            <div class="step-info">
                                <h5>Order Confirmed</h5>
                                <p>Your order has been received</p>
                                <span class="step-time">3:15 PM</span>
                            </div>
                        </div>
                        <div class="tracking-step active" id="step2">
                            <div class="step-icon"><i class="bi bi-fire"></i></div>
                            <div class="step-info">
                                <h5>Preparing</h5>
                                <p>The restaurant is preparing your food</p>
                                <span class="step-time">3:18 PM</span>
                            </div>
                        </div>
                        <div class="tracking-step" id="step3">
                            <div class="step-icon"><i class="bi bi-bicycle"></i></div>
                            <div class="step-info">
                                <h5>On The Way</h5>
                                <p>Your order is being delivered</p>
                                <span class="step-time">--:--</span>
                            </div>
                        </div>
                        <div class="tracking-step" id="step4">
                            <div class="step-icon"><i class="bi bi-check-circle"></i></div>
                            <div class="step-info">
                                <h5>Delivered</h5>
                                <p>Enjoy your meal!</p>
                                <span class="step-time">--:--</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Person -->
                <div class="delivery-info" id="deliveryInfo" style="display: none;">
                    <div class="delivery-person">
                        <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Driver">
                        <div class="delivery-person-info">
                            <h5>Alex Rodriguez</h5>
                            <span><i class="bi bi-star-fill text-warning"></i> 4.9 rating</span>
                        </div>
                    </div>
                    <div class="delivery-actions">
                        <button class="btn btn-call"><i class="bi bi-telephone"></i> Call</button>
                        <button class="btn btn-message"><i class="bi bi-chat-dots"></i> Message</button>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="order-details-summary">
                    <h4>Order Details</h4>
                    <div class="order-items-list" id="orderItemsList">
                        <!-- Dynamic Order Items -->
                    </div>
                    <div class="order-total-row">
                        <span>Total</span>
                        <span id="orderTotal">$35.96</span>
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="delivery-address">
                    <h4><i class="bi bi-geo-alt"></i> Delivery Address</h4>
                    <p id="deliveryAddress">123 Main Street, Apt 4B, New York, NY 10001</p>
                </div>
            </div>

            <!-- No Order Found -->
            <div class="no-order-card" id="noOrderCard" style="display: none;" data-aos="fade-up">
                <i class="bi bi-box-seam"></i>
                <h3>No Order Found</h3>
                <p>We couldn't find an order with that ID. Please check and try again.</p>
                <a href="{{ route('menu.index') }}" class="btn btn-order">Order Now</a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/order-tracking.js') }}"></script>
    <script>
        // If order ID is in URL, the JS might need it.
        // Current JS handles URL params.
    </script>
@endpush

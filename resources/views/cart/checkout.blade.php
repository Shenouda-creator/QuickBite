@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <section class="checkout-section">
        <div class="container">
            <div class="checkout-header" data-aos="fade-up">
                <h1><i class="bi bi-bag-check"></i> Checkout</h1>
                <div class="checkout-progress">
                    <div class="progress-step active">
                        <span class="step-number">1</span>
                        <span class="step-label">Cart</span>
                    </div>
                    <div class="progress-line active"></div>
                    <div class="progress-step active">
                        <span class="step-number">2</span>
                        <span class="step-label">Details</span>
                    </div>
                    <div class="progress-line"></div>
                    <div class="progress-step">
                        <span class="step-number">3</span>
                        <span class="step-label">Payment</span>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Checkout Form -->
                <div class="col-lg-8" data-aos="fade-right">
                    <!-- Delivery Address -->
                    <div class="checkout-card">
                        <div class="checkout-card-header">
                            <h4><i class="bi bi-geo-alt"></i> Delivery Address</h4>
                        </div>
                        <div class="checkout-card-body">
                            <form id="addressForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="firstName" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Street Address</label>
                                        <input type="text" class="form-control" id="streetAddress"
                                            placeholder="123 Main Street" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">City</label>
                                        <input type="text" class="form-control" id="city" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">State</label>
                                        <input type="text" class="form-control" id="state" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">ZIP Code</label>
                                        <input type="text" class="form-control" id="zipCode" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="phone" placeholder="+1 234 567 8900"
                                            required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Delivery Instructions (Optional)</label>
                                        <textarea class="form-control" id="instructions" rows="2"
                                            placeholder="Buzzer code, floor, special instructions..."></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="checkout-card">
                        <div class="checkout-card-header">
                            <h4><i class="bi bi-credit-card"></i> Payment Method</h4>
                        </div>
                        <div class="checkout-card-body">
                            <div class="payment-methods">
                                <label class="payment-option active">
                                    <input type="radio" name="payment" value="card" checked>
                                    <div class="payment-option-content">
                                        <i class="bi bi-credit-card-2-front"></i>
                                        <span>Credit/Debit Card</span>
                                    </div>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment" value="paypal">
                                    <div class="payment-option-content">
                                        <i class="bi bi-paypal"></i>
                                        <span>PayPal</span>
                                    </div>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="payment" value="cash">
                                    <div class="payment-option-content">
                                        <i class="bi bi-cash"></i>
                                        <span>Cash on Delivery</span>
                                    </div>
                                </label>
                            </div>

                            <div class="card-details" id="cardDetails">
                                <div class="row g-3 mt-3">
                                    <div class="col-12">
                                        <label class="form-label">Card Number</label>
                                        <input type="text" class="form-control" id="cardNumber"
                                            placeholder="1234 5678 9012 3456" maxlength="19">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Expiry Date</label>
                                        <input type="text" class="form-control" id="expiry" placeholder="MM/YY"
                                            maxlength="5">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">CVV</label>
                                        <input type="text" class="form-control" id="cvv" placeholder="123"
                                            maxlength="4">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Name on Card</label>
                                        <input type="text" class="form-control" id="cardName" placeholder="John Doe">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Promo Code -->
                    <div class="checkout-card">
                        <div class="checkout-card-header">
                            <h4><i class="bi bi-tag"></i> Promo Code</h4>
                        </div>
                        <div class="checkout-card-body">
                            <div class="promo-input-group">
                                <input type="text" class="form-control" id="promoCode" placeholder="Enter promo code">
                                <button class="btn btn-apply" id="applyPromo">Apply</button>
                            </div>
                            <div class="promo-applied" id="promoApplied" style="display: none;">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <span>Code <strong id="appliedCode">FIRST50</strong> applied - <span
                                        id="discountText">50% off</span></span>
                                <button class="btn-remove-promo" id="removePromo"><i class="bi bi-x"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4" data-aos="fade-left">
                    <div class="order-summary-card sticky-top">
                        <div class="order-summary-header">
                            <h4><i class="bi bi-receipt"></i> Order Summary</h4>
                        </div>
                        <div class="order-summary-body">
                            <div class="order-items" id="orderItems">
                                <!-- Items rendered by JS -->
                            </div>

                            <div class="order-breakdown">
                                <div class="breakdown-row">
                                    <span>Subtotal</span>
                                    <span id="subtotal">$0.00</span>
                                </div>
                                <div class="breakdown-row">
                                    <span>Delivery Fee</span>
                                    <span id="deliveryFee">$2.99</span>
                                </div>
                                <div class="breakdown-row discount" id="discountRow" style="display: none;">
                                    <span>Discount</span>
                                    <span id="discount">-$0.00</span>
                                </div>
                                <div class="breakdown-row">
                                    <span>Tax (10%)</span>
                                    <span id="tax">$0.00</span>
                                </div>
                                <div class="breakdown-row total">
                                    <span>Total</span>
                                    <span id="total">$0.00</span>
                                </div>
                            </div>

                            <button class="btn btn-place-order" id="placeOrder">
                                <i class="bi bi-check-circle"></i> Place Order
                            </button>

                            <div class="order-security">
                                <i class="bi bi-shield-check"></i>
                                <span>Secure checkout with SSL encryption</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/checkout.js') }}"></script>
@endpush

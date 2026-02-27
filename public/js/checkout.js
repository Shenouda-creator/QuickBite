// ===============================================
// QuickBite Food Delivery - Checkout JavaScript
// ===============================================

document.addEventListener('DOMContentLoaded', function () {
    // Initialize AOS
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
    }

    let cart = [];
    let discount = 0;
    let promoCode = null;
    const deliveryFee = 2.99;
    const taxRate = 0.10;

    // CSRF Token for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Initialize
    fetchCart();
    initPaymentMethods();
    initPromoCode();
    initFormValidation();

    // Fetch cart from backend
    async function fetchCart() {
        try {
            const response = await fetch('/cart', {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            const data = await response.json();
            if (response.ok) {
                cart = data.cart;
                renderOrderItems();
                updateTotals();
            } else {
                console.error('Failed to fetch cart:', data);
                if (response.status === 401) {
                    window.location.href = '/login';
                }
            }
        } catch (error) {
            console.error('Error fetching cart:', error);
        }
    }

    // Render order items
    function renderOrderItems() {
        const orderItems = document.getElementById('orderItems');
        if (!orderItems) return;

        if (cart.length === 0) {
            orderItems.innerHTML = `
                <div class="empty-cart-message">
                    <i class="bi bi-cart-x"></i>
                    <p>Your cart is empty</p>
                    <a href="/restaurants" class="btn btn-view-all">Browse Restaurants</a>
                </div>
            `;
            return;
        }

        orderItems.innerHTML = cart.map(item => `
            <div class="order-item">
                <img src="${item.image || '/images/clean-plate.jpg'}" alt="${item.name}">
                <div class="order-item-info">
                    <h6>${item.name}</h6>
                    <span class="quantity">x${item.qty}</span>
                </div>
                <span class="order-item-price">$${(item.price * item.qty).toFixed(2)}</span>
            </div>
        `).join('');
    }

    // Update totals
    function updateTotals() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const discountAmount = discount > 0 ? subtotal * discount : 0;
        const taxableAmount = subtotal - discountAmount;
        const tax = taxableAmount * taxRate;
        const total = taxableAmount + deliveryFee + tax;

        document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
        document.getElementById('deliveryFee').textContent = cart.length > 0 ? `$${deliveryFee.toFixed(2)}` : '$0.00';
        document.getElementById('tax').textContent = `$${tax.toFixed(2)}`;
        document.getElementById('total').textContent = `$${total.toFixed(2)}`;

        const discountRow = document.getElementById('discountRow');
        const discountEl = document.getElementById('discount');
        if (discount > 0) {
            discountRow.style.display = 'flex';
            discountEl.textContent = `-$${discountAmount.toFixed(2)}`;
        } else {
            discountRow.style.display = 'none';
        }
    }

    // Payment methods
    function initPaymentMethods() {
        const paymentOptions = document.querySelectorAll('.payment-option');
        const cardDetails = document.getElementById('cardDetails');

        paymentOptions.forEach(option => {
            option.addEventListener('click', function () {
                paymentOptions.forEach(o => o.classList.remove('active'));
                this.classList.add('active');

                const value = this.querySelector('input').value;
                if (value === 'card') {
                    cardDetails.style.display = 'block';
                } else {
                    cardDetails.style.display = 'none';
                }
            });
        });

        // Card number formatting
        const cardNumber = document.getElementById('cardNumber');
        cardNumber?.addEventListener('input', function () {
            let value = this.value.replace(/\s/g, '').replace(/\D/g, '');
            let formatted = value.match(/.{1,4}/g)?.join(' ') || '';
            this.value = formatted;
        });

        // Expiry formatting
        const expiry = document.getElementById('expiry');
        expiry?.addEventListener('input', function () {
            let value = this.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2);
            }
            this.value = value;
        });
    }

    // Promo code
    function initPromoCode() {
        const promoInput = document.getElementById('promoCode');
        const applyBtn = document.getElementById('applyPromo');
        const promoApplied = document.getElementById('promoApplied');
        const appliedCode = document.getElementById('appliedCode');
        const discountText = document.getElementById('discountText');
        const removeBtn = document.getElementById('removePromo');

        const validCodes = {
            'FIRST50': { discount: 0.50, text: '50% off' },
            'SAVE20': { discount: 0.20, text: '20% off' },
            'QUICK10': { discount: 0.10, text: '10% off' }
        };

        applyBtn?.addEventListener('click', function () {
            const code = promoInput.value.trim().toUpperCase();

            if (validCodes[code]) {
                discount = validCodes[code].discount;
                promoCode = code;
                promoInput.style.display = 'none';
                applyBtn.style.display = 'none';
                promoApplied.style.display = 'flex';
                appliedCode.textContent = code;
                discountText.textContent = validCodes[code].text;
                updateTotals();
                showNotification('Promo code applied!');
            } else {
                showNotification('Invalid promo code', 'error');
            }
        });

        removeBtn?.addEventListener('click', function () {
            discount = 0;
            promoCode = null;
            promoInput.style.display = 'block';
            promoInput.value = '';
            applyBtn.style.display = 'block';
            promoApplied.style.display = 'none';
            updateTotals();
        });
    }

    // Form validation and Order submission
    function initFormValidation() {
        const placeOrderBtn = document.getElementById('placeOrder');

        placeOrderBtn?.addEventListener('click', async function () {
            if (cart.length === 0) {
                showNotification('Your cart is empty!', 'error');
                return;
            }

            const firstName = document.getElementById('firstName')?.value.trim();
            const lastName = document.getElementById('lastName')?.value.trim();
            const streetAddress = document.getElementById('streetAddress')?.value.trim();
            const city = document.getElementById('city')?.value.trim();
            const state = document.getElementById('state')?.value.trim();
            const zipCode = document.getElementById('zipCode')?.value.trim();
            const phone = document.getElementById('phone')?.value.trim();
            const instructions = document.getElementById('instructions')?.value.trim();

            if (!firstName || !lastName || !streetAddress || !city || !state || !zipCode || !phone) {
                showNotification('Please fill in all required fields', 'error');
                return;
            }

            const selectedPayment = document.querySelector('input[name="payment"]:checked')?.value;

            if (selectedPayment === 'card') {
                const cardNumber = document.getElementById('cardNumber')?.value.trim();
                const expiry = document.getElementById('expiry')?.value.trim();
                const cvv = document.getElementById('cvv')?.value.trim();

                if (!cardNumber || !expiry || !cvv) {
                    showNotification('Please fill in payment details', 'error');
                    return;
                }
            }

            // Backend Order Placement
            placeOrderBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
            placeOrderBtn.disabled = true;

            try {
                const response = await fetch('/checkout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        first_name: firstName,
                        last_name: lastName,
                        street_address: streetAddress,
                        city: city,
                        state: state,
                        zip_code: zipCode,
                        phone: phone,
                        payment_method: selectedPayment,
                        special_instructions: instructions,
                        promo_code: promoCode
                    })
                });

                const result = await response.json();

                if (response.ok) {
                    showNotification('Order placed successfully!');
                    // Redirect to order tracking
                    setTimeout(() => {
                        window.location.href = '/track-order?order=' + result.order_number;
                    }, 1500);
                } else {
                    showNotification(result.message || 'Failed to place order', 'error');
                    placeOrderBtn.innerHTML = '<i class="bi bi-check-circle"></i> Place Order';
                    placeOrderBtn.disabled = false;
                }
            } catch (error) {
                console.error('Error placing order:', error);
                showNotification('Something went wrong. Please try again.', 'error');
                placeOrderBtn.innerHTML = '<i class="bi bi-check-circle"></i> Place Order';
                placeOrderBtn.disabled = false;
            }
        });
    }

    // Notification
    function showNotification(message, type = 'success') {
        const existing = document.querySelector('.toast-notification');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        toast.innerHTML = `<i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill'}"></i> ${message}`;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, ${type === 'success' ? '#28a745, #20c997' : '#dc3545, #ff6b6b'});
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 9999;
            animation: slideIn 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        `;

        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
});

// ===============================================
// QuickBite Food Delivery - Main JavaScript
// ===============================================

document.addEventListener('DOMContentLoaded', function () {
    // Initialize AOS
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
        offset: 100
    });

    // Navbar scroll effect
    const navbar = document.getElementById('mainNav');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // Smooth scrolling for nav links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Food Data removed (now dynamic via Blade)

    // Cart
    let cart = [];

    function fetchCart() {
        if (!window.isAuthenticated) return;

        fetch('/cart')
            .then(response => response.json())
            .then(data => {
                cart = data.cart;
                renderCart();
                updateCartBadge();
            })
            .catch(err => console.error('Error fetching cart:', err));
    }

    window.fetchCart = fetchCart;

    function renderFoods(filter = 'all') {
        const foodItems = document.querySelectorAll('.food-item');
        if (foodItems.length === 0) return;

        foodItems.forEach(item => {
            const category = item.dataset.category;
            if (filter === 'all' || category === filter) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });

        // Reinitialize AOS for visibility changes
        AOS.refresh();
    }

    // Cart Functions
    function addToCart(id) {
        if (!window.isAuthenticated) {
            window.location.href = '/login';
            return;
        }

        fetch('/cart', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            },
            body: JSON.stringify({
                menu_item_id: id,
                quantity: 1
            })
        })
            .then(response => {
                if (response.ok) {
                    return response.json();
                }
                throw new Error('Failed to add to cart');
            })
            .then(data => {
                showNotification('Added to cart!');
                fetchCart(); // Reload cart from server
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error adding to cart');
            });
    }
    window.addToCart = addToCart;

    function updateCartBadge() {
        const badge = document.querySelector('.cart-badge');
        if (!badge) return;
        const total = cart.reduce((sum, item) => sum + item.qty, 0);
        badge.textContent = total;
    }

    function renderCart() {
        const cartItems = document.getElementById('cartItems');
        const totalEl = document.querySelector('.total-amount');
        if (!cartItems || !totalEl) return;

        if (cart.length === 0) {
            cartItems.innerHTML = '<p class="text-center text-muted p-4">Your cart is empty</p>';
            totalEl.textContent = '$0.00';
            return;
        }

        cartItems.innerHTML = cart.map(item => `
            <div class="cart-item">
                <img src="${item.image}" alt="${item.name}">
                <div class="cart-item-info">
                    <h5>${item.name}</h5>
                    <span class="price">$${(item.price * item.qty).toFixed(2)}</span>
                </div>
                <div class="quantity-control">
                    <button class="qty-btn minus" data-id="${item.id}"><i class="bi bi-dash"></i></button>
                    <span class="qty">${item.qty}</span>
                    <button class="qty-btn plus" data-id="${item.id}"><i class="bi bi-plus"></i></button>
                </div>
            </div>
        `).join('');

        const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        totalEl.textContent = `$${total.toFixed(2)}`;

        // Add quantity control listeners
        document.querySelectorAll('.qty-btn.minus').forEach(btn => {
            btn.addEventListener('click', () => updateQty(parseInt(btn.dataset.id), -1));
        });

        document.querySelectorAll('.qty-btn.plus').forEach(btn => {
            btn.addEventListener('click', () => updateQty(parseInt(btn.dataset.id), 1));
        });
    }

    function updateQty(id, change) {
        // id here is the menu_item_id or cart_item_id. 
        // Based on my controller implementation, it expects menu_item_id (or similar identifier used in routes).
        // Let's check what 'id' is passed. In renderCart, it's item.id which is menu_item_id.
        // My controller update method accepts $itemId. 

        const item = cart.find(i => i.id === id);
        if (!item) return;

        const newQty = item.qty + change;

        if (newQty <= 0) {
            // Remove item
            fetch(`/cart/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                }
            })
                .then(res => {
                    if (res.ok) fetchCart();
                });
        } else {
            // Update quantity
            fetch(`/cart/${id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify({ quantity: newQty })
            })
                .then(res => {
                    if (res.ok) fetchCart();
                });
        }
    }

    // Cart Sidebar Toggle
    const cartBtn = document.getElementById('cartBtn');
    const cartSidebar = document.getElementById('cartSidebar');
    const cartOverlay = document.getElementById('cartOverlay');
    const closeCart = document.getElementById('closeCart');

    if (cartBtn && cartSidebar && cartOverlay && closeCart) {
        cartBtn.addEventListener('click', () => {
            cartSidebar.classList.add('open');
            cartOverlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        });

        function closeCartSidebar() {
            cartSidebar.classList.remove('open');
            cartOverlay.classList.remove('open');
            document.body.style.overflow = '';
        }

        closeCart.addEventListener('click', closeCartSidebar);
        cartOverlay.addEventListener('click', closeCartSidebar);
    }

    // Filter Tabs
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            renderFoods(this.dataset.filter);
        });
    });

    // Category Cards
    document.querySelectorAll('.category-card').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('.category-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Newsletter Form
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            showNotification('Thanks for subscribing!');
            this.reset();
        });
    }

    // Login Form
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            showNotification('Login successful!');
            bootstrap.Modal.getInstance(document.getElementById('loginModal')).hide();
        });
    }

    // Signup Form
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
        signupForm.addEventListener('submit', function (e) {
            e.preventDefault();
            showNotification('Account created successfully!');
            bootstrap.Modal.getInstance(document.getElementById('signupModal')).hide();
        });
    }

    // Notification Toast
    function showNotification(message) {
        const existing = document.querySelector('.toast-notification');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        toast.innerHTML = `<i class="bi bi-check-circle-fill"></i> ${message}`;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 9999;
            animation: slideIn 0.3s ease;
            box-shadow: 0 5px 20px rgba(40, 167, 69, 0.4);
        `;

        const style = document.createElement('style');
        style.textContent = `@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }`;
        document.head.appendChild(style);

        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    window.showNotification = showNotification;

    // Search functionality
    const btnFind = document.querySelector('.btn-find');
    if (btnFind) {
        btnFind.addEventListener('click', function () {
            const addressInput = document.getElementById('addressInput');
            const address = addressInput ? addressInput.value : '';
            if (address.trim()) {
                showNotification(`Searching restaurants near: ${address}`);
            } else {
                showNotification('Please enter your address');
            }
        });
    }

    // Checkout button
    const checkoutBtn = document.querySelector('.btn-checkout');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function () {
            if (cart.length > 0) {
                showNotification('Proceeding to checkout...');
                closeCartSidebar();
            } else {
                showNotification('Your cart is empty!');
            }
        });
    }

    function switchTheme(newTheme, persist = true) {
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('quickbite_theme', newTheme);
        const profileToggle = document.querySelector('input[name="dark_mode"]');
        if (profileToggle) profileToggle.checked = (newTheme === 'dark');
        if (persist && window.isAuthenticated) {
            fetch('/profile', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') },
                body: JSON.stringify({ dark_mode: newTheme === 'dark' ? 1 : 0, _only_theme: true })
            }).catch(err => console.error('Error persisting theme:', err));
        }
    }
    window.switchTheme = switchTheme;

    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            switchTheme(newTheme);
        });
    }

    // Initialize
    if (window.isAuthenticated) {
        fetchCart();
    } else {
        renderCart();
    }
});

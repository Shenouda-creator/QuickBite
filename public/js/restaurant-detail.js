// ===============================================
// QuickBite Food Delivery - Restaurant Detail JS
// ===============================================

document.addEventListener('DOMContentLoaded', function () {
    // Restaurant data
    // Cart data
    // let cart = JSON.parse(localStorage.getItem('quickbite_cart')) || []; // Removed localStorage
    let cart = []; // Local cache of backend cart
    let currentCategory = 'all';

    // CSRF Token for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // Initialize
    fetchCart(); // Load from backend
    // updateCartBadge(); // Called after fetch
    initCartSidebar();
    initCategoryNavigation();
    initAddToCartListeners();

    // AOS Init if not already done globally
    if (typeof AOS !== 'undefined') AOS.init();

    function initCategoryNavigation() {
        const categoryInputs = document.querySelectorAll('#categoryFilter input[name="category"]');
        categoryInputs.forEach(input => {
            input.addEventListener('change', function () {
                currentCategory = this.value;
                filterMenuItems();
            });
        });

        // Search Input
        const searchInput = document.getElementById('itemSearch');
        searchInput?.addEventListener('input', function () {
            filterMenuItems();
        });

        // Sort Select
        const sortSelect = document.getElementById('sortSelect');
        sortSelect?.addEventListener('change', function () {
            sortMenuItems(this.value);
        });
    }

    function filterMenuItems() {
        const query = document.getElementById('itemSearch')?.value.toLowerCase() || '';
        const items = document.querySelectorAll('.menu-item-card-wrapper');
        let visibleCount = 0;

        items.forEach(item => {
            const categoryMatch = currentCategory === 'all' || item.dataset.category === currentCategory;
            const nameMatch = item.dataset.name.includes(query);

            if (categoryMatch && nameMatch) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        const noResults = document.getElementById('noResults');
        const grid = document.getElementById('menuItemsGrid');
        
        if (visibleCount === 0) {
            noResults?.classList.remove('d-none');
            grid?.classList.add('d-none');
        } else {
            noResults?.classList.add('d-none');
            grid?.classList.remove('d-none');
        }

        const resultCount = document.getElementById('resultCount');
        if (resultCount) resultCount.textContent = visibleCount;

        if (typeof AOS !== 'undefined') AOS.refresh();
    }

    function sortMenuItems(criteria) {
        const grid = document.getElementById('menuItemsGrid');
        const items = Array.from(grid.querySelectorAll('.menu-item-card-wrapper'));

        items.sort((a, b) => {
            if (criteria === 'price-low') {
                return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            } else if (criteria === 'price-high') {
                return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            } else if (criteria === 'name') {
                return a.dataset.name.localeCompare(b.dataset.name);
            }
            return 0; // Default
        });

        items.forEach(item => grid.appendChild(item));
        if (typeof AOS !== 'undefined') AOS.refresh();
    }

    function initAddToCartListeners() {
        document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = parseInt(this.dataset.id); // Menu Item ID
                // Construct item from data attributes just for optimistic UI or fallback
                const item = {
                    id: id,
                    name: this.dataset.name,
                    price: parseFloat(this.dataset.price),
                    image: this.dataset.image,
                    restaurant: this.dataset.restaurant
                };

                addToCart(item);
            });
        });
    }

    // --- Backend Cart Functions ---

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
                cart = data.cart; // Expecting { cart: [...items], total: ... }
                updateCartBadge();
                renderCart(); // If sidebar is open, this refreshes it
            } else {
                console.error('Failed to fetch cart:', data);
            }
        } catch (error) {
            console.error('Error fetching cart:', error);
        }
    }

    async function addToCart(item) {
        // Optimistic check for auth? Backend will return 401 if not auth.
        // But we can check window.isAuthenticated if set (usually set in layout).
        // For now, let's rely on backend response.

        try {
            const response = await fetch('/cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    menu_item_id: item.id,
                    quantity: 1
                })
            });

            if (response.ok) {
                showNotification('Added to cart!');
                fetchCart(); // Refresh cart from server
            } else if (response.status === 401) {
                window.location.href = '/login';
            } else {
                const data = await response.json();
                showNotification(data.message || 'Failed to add item', 'error');
            }
        } catch (error) {
            console.error('Error adding to cart:', error);
            showNotification('Something went wrong', 'error');
        }
    }

    function saveCart() {
        // No-op: Saved to backend automatically
    }

    function updateCartBadge() {
        const badge = document.querySelector('.cart-badge');
        if (badge) {
            // Calculate total qty from backend cart items
            const total = cart.reduce((sum, item) => sum + item.qty, 0); // CartController returns 'qty'
            badge.textContent = total;
        }
    }

    function initCartSidebar() {
        const cartBtn = document.getElementById('cartBtn');
        const cartSidebar = document.getElementById('cartSidebar');
        const cartOverlay = document.getElementById('cartOverlay');
        const closeCart = document.getElementById('closeCart');

        cartBtn?.addEventListener('click', () => {
            cartSidebar?.classList.add('open');
            cartOverlay?.classList.add('open');
            document.body.style.overflow = 'hidden';
            renderCart(); // Ensure latest state is rendered
        });

        function closeCartSidebar() {
            cartSidebar?.classList.remove('open');
            cartOverlay?.classList.remove('open');
            document.body.style.overflow = '';
        }

        closeCart?.addEventListener('click', closeCartSidebar);
        cartOverlay?.addEventListener('click', closeCartSidebar);
    }

    function renderCart() {
        const cartItems = document.getElementById('cartItems');
        const totalEl = document.querySelector('.total-amount');

        if (!cartItems) return;

        if (cart.length === 0) {
            cartItems.innerHTML = '<p class="text-center text-muted p-4">Your cart is empty</p>';
            if (totalEl) totalEl.textContent = '$0.00';
            return;
        }

        cartItems.innerHTML = cart.map(item => `
            <div class="cart-item">
                <img src="${item.image || '/images/clean-plate.jpg'}" alt="${item.name}">
                <div class="cart-item-info">
                    <h5>${item.name}</h5>
                    <span class="price">$${(item.price * item.qty).toFixed(2)}</span>
                </div>
                <div class="quantity-control">
                    <button class="qty-btn minus" data-id="${item.id}" data-type="minus"><i class="bi bi-dash"></i></button>
                    <span class="qty">${item.qty}</span>
                    <button class="qty-btn plus" data-id="${item.id}" data-type="plus"><i class="bi bi-plus"></i></button>
                </div>
            </div>
        `).join('');

        const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        if (totalEl) totalEl.textContent = `$${total.toFixed(2)}`;

        // Attach listeners using event delegation or direct
        document.querySelectorAll('.qty-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = parseInt(this.dataset.id);
                const type = this.dataset.type; // 'plus' or 'minus'
                const item = cart.find(i => i.id === id); // id is menu_item_id from controller response

                if (item) {
                    const newQty = type === 'plus' ? item.qty + 1 : item.qty - 1;
                    if (newQty > 0) {
                        updateQty(id, newQty);
                    } else {
                        removeFromCart(id);
                    }
                }
            });
        });
    }

    async function updateQty(menuItemId, quantity) {
        try {
            // Using menu_item_id as ID based on CartController logic
            const response = await fetch(`/cart/${menuItemId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ quantity: quantity })
            });

            if (response.ok) {
                fetchCart(); // Refresh
            } else {
                console.error('Failed to update cart');
            }
        } catch (error) {
            console.error('Error updating cart:', error);
        }
    }

    async function removeFromCart(menuItemId) {
        try {
            const response = await fetch(`/cart/${menuItemId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            if (response.ok) {
                fetchCart(); // Refresh
            } else {
                console.error('Failed to remove item');
            }
        } catch (error) {
            console.error('Error removing item:', error);
        }
    }

    function showNotification(message, type = 'success') {
        const existing = document.querySelector('.toast-notification');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = `toast-notification ${type}`;

        let icon = type === 'error' ? '<i class="bi bi-x-circle-fill"></i>' : '<i class="bi bi-check-circle-fill"></i>';
        let bg = type === 'error' ? 'linear-gradient(135deg, #dc3545, #c82333)' : 'linear-gradient(135deg, #28a745, #20c997)';

        toast.innerHTML = `${icon} ${message}`;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: ${bg};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 9999;
            animation: slideIn 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        `;

        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
});

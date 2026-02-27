// ===============================================
// QuickBite Food Delivery - Menu Page JavaScript
// ===============================================

document.addEventListener('DOMContentLoaded', function () {

    // Initialize Event Listeners
    attachMenuEventListeners();
    setupSearchAndFilters();

    // Check for cart update if needed (main.js handles init)

    function attachMenuEventListeners() {
        // Use event delegation for better performance and dynamic content support
        const menuGrid = document.querySelector('.menu-items-grid');

        if (menuGrid) {
            menuGrid.addEventListener('click', function (e) {
                const btn = e.target.closest('.btn-add-to-cart');
                if (btn) {
                    const id = btn.getAttribute('data-id');
                    if (id) {
                        addToCart(id);

                        // Optional: Add visual feedback button animation
                        const originalContent = btn.innerHTML;
                        btn.innerHTML = '<i class="bi bi-check2"></i> Added';
                        btn.classList.add('btn-success');
                        setTimeout(() => {
                            btn.innerHTML = originalContent;
                            btn.classList.remove('btn-success');
                        }, 2000);
                    }
                }

                const wishBtn = e.target.closest('.wishlist-btn');
                if (wishBtn) {
                    wishBtn.classList.toggle('active');
                    const icon = wishBtn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('bi-heart');
                        icon.classList.toggle('bi-heart-fill');
                    }
                    showNotification(wishBtn.classList.contains('active') ? 'Added to wishlist!' : 'Removed from wishlist');
                }
            });
        }
    }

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
                if (response.ok) return response.json();
                throw new Error('Failed to add to cart');
            })
            .then(data => {
                showNotification('Added to cart!');
                // Update global cart using function from main.js
                if (window.fetchCart) {
                    window.fetchCart();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error adding to cart');
            });
    }

    function setupSearchAndFilters() {
        // Redirect to same page with query params for search/filtering
        const searchInput = document.getElementById('menuSearch');
        const searchBtn = document.getElementById('searchBtn');
        const sortSelect = document.getElementById('sortSelect');
        const priceRange = document.getElementById('priceRange');
        const priceValue = document.getElementById('priceValue');

        // Search
        function performSearch() {
            const query = searchInput.value.trim();
            const url = new URL(window.location.href);
            if (query) {
                url.searchParams.set('search', query);
            } else {
                url.searchParams.delete('search');
            }
            url.searchParams.set('page', 1); // Reset to page 1
            window.location.href = url.toString();
        }

        if (searchBtn) {
            searchBtn.addEventListener('click', performSearch);
        }
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') performSearch();
            });
        }

        // Sort
        if (sortSelect) {
            sortSelect.addEventListener('change', function () {
                const url = new URL(window.location.href);
                url.searchParams.set('sort', this.value);
                window.location.href = url.toString();
            });
        }

        // Price Range Display
        if (priceRange && priceValue) {
            priceRange.addEventListener('input', function () {
                priceValue.textContent = '$' + this.value;
            });

            priceRange.addEventListener('change', function () {
                // Apply filter on release
                const url = new URL(window.location.href);
                url.searchParams.set('max_price', this.value);
                window.location.href = url.toString();
            });
        }

        // Clear Filters
        const clearBtn = document.getElementById('clearFilters');
        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                window.location.href = window.location.pathname;
            });
        }

        // Filter Options (Radio/Checkbox)
        document.querySelectorAll('.filter-option input').forEach(input => {
            input.addEventListener('change', function () {
                if (this.type === 'radio' && this.name === 'rating') {
                    const url = new URL(window.location.href);
                    url.searchParams.set('rating', this.value);
                    window.location.href = url.toString();
                }
                // Handle categories (already links in blade, but good to have logic if we change to inputs)
            });
        });
    }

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

        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
});

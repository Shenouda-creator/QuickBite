// ===============================================
// QuickBite Food Delivery - Profile JavaScript
// ===============================================

document.addEventListener('DOMContentLoaded', function () {
    // Initialize AOS
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
    }

    initTabs();
    initProfileActions();
    initAvatarUpload();
    initSettingsUpdate();
    initAddressManagement();

    // Tab navigation
    function initTabs() {
        const navItems = document.querySelectorAll('.profile-nav-item');
        const tabs = {
            'orders': 'ordersTab',
            'addresses': 'addressesTab',
            'payments': 'paymentsTab',
            'favorites': 'favoritesTab',
            'settings': 'settingsTab'
        };

        navItems.forEach(item => {
            item.addEventListener('click', function (e) {
                if (this.classList.contains('logout')) return;
                if (this.getAttribute('href') && this.getAttribute('href') !== '#') return;

                e.preventDefault();

                // Update active state
                navItems.forEach(n => n.classList.remove('active'));
                this.classList.add('active');

                // Show corresponding tab
                const tabName = this.dataset.tab;
                Object.values(tabs).forEach(tabId => {
                    const tab = document.getElementById(tabId);
                    if (tab) tab.style.display = 'none';
                });

                const activeTab = document.getElementById(tabs[tabName]);
                if (activeTab) activeTab.style.display = 'block';
            });
        });
    }

    // Avatar Upload
    function initAvatarUpload() {
        const avatarInput = document.getElementById('avatarInput');
        if (!avatarInput) return;

        avatarInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const formData = new FormData();
                formData.append('avatar', this.files[0]);
                formData.append('_token', getCsrfToken());

                fetch('/profile/avatar', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('profileAvatarImg').src = data.avatar_url;
                            showNotification('Avatar updated successfully!');
                        } else {
                            showNotification(data.message || 'Update failed', 'error');
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        });
    }

    // Settings Update
    function initSettingsUpdate() {
        const settingsForm = document.querySelector('.settings-form');
        if (!settingsForm) return;

        settingsForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {
                _token: getCsrfToken(),
                name: settingsForm.querySelector('input[type="text"]').value,
                email: settingsForm.querySelector('input[type="email"]').value,
                phone: settingsForm.querySelector('input[type="tel"]').value,
                email_notifications: settingsForm.querySelector('input[name="email_notifications"]').checked ? 1 : 0,
                sms_notifications: settingsForm.querySelector('input[name="sms_notifications"]').checked ? 1 : 0,
                dark_mode: settingsForm.querySelector('input[name="dark_mode"]').checked ? 1 : 0
            };

            fetch('/profile', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify(data)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Settings saved successfully!');
                        // Update UI names
                        document.querySelector('.profile-name').textContent = data.user.name;
                        document.querySelector('.profile-email').textContent = data.user.email;

                        // Update theme immediately
                        const theme = data.user.dark_mode ? 'dark' : 'light';
                        document.documentElement.setAttribute('data-theme', theme);
                        localStorage.setItem('quickbite_theme', theme);
                    } else {
                        showNotification('Failed to save settings', 'error');
                    }
                })
                .catch(error => console.error('Error:', error));
        });

        // Add real-time theme toggle for better UX
        const darkModeToggle = settingsForm.querySelector('input[name="dark_mode"]');
        if (darkModeToggle) {
            darkModeToggle.addEventListener('change', function () {
                const theme = this.checked ? 'dark' : 'light';
                if (typeof window.switchTheme === 'function') {
                    window.switchTheme(theme);
                } else {
                    document.documentElement.setAttribute('data-theme', theme);
                    localStorage.setItem('quickbite_theme', theme);
                }
            });
        }
    }

    // Address Management
    function initAddressManagement() {
        const addressForm = document.getElementById('addressForm');
        const addBtn = document.querySelector('.btn-add-new');

        if (addBtn) {
            addBtn.addEventListener('click', function () {
                document.getElementById('addressId').value = '';
                addressForm.reset();
                document.getElementById('addressModalLabel').textContent = 'Add New Address';
                const modal = new bootstrap.Modal(document.getElementById('addressModal'));
                modal.show();
            });
        }

        if (addressForm) {
            addressForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const id = document.getElementById('addressId').value;
                const isEdit = id !== '';
                const url = isEdit ? `/addresses/${id}` : '/addresses';
                const method = isEdit ? 'PATCH' : 'POST';

                const data = {
                    type: document.getElementById('addressType').value,
                    address_line: document.getElementById('addressLine').value,
                    city: document.getElementById('addressCity').value,
                    is_default: document.getElementById('addressDefault').checked ? 1 : 0,
                    _token: getCsrfToken()
                };

                fetch(url, {
                    method: isEdit ? 'POST' : 'POST', // Laravel uses POST with _method for PATCH
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify(isEdit ? { ...data, _method: 'PATCH' } : data)
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload(); // Simplest way to update the list
                        } else {
                            showNotification('Failed to save address', 'error');
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        }
    }

    window.editAddress = function (address) {
        document.getElementById('addressId').value = address.id;
        document.getElementById('addressType').value = address.type;
        document.getElementById('addressLine').value = address.address_line;
        document.getElementById('addressCity').value = address.city;
        document.getElementById('addressDefault').checked = address.is_default;
        document.getElementById('addressModalLabel').textContent = 'Edit Address';

        const modal = new bootstrap.Modal(document.getElementById('addressModal'));
        modal.show();
    };

    window.deleteAddress = function (id) {
        if (!confirm('Are you sure you want to delete this address?')) return;

        fetch(`/addresses/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify({ _method: 'DELETE' })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const el = document.getElementById(`address-${id}`);
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 300);
                    showNotification('Address deleted');
                }
            })
            .catch(error => console.error('Error:', error));
    };

    function initProfileActions() {
        // Reorder buttons logic
        document.querySelectorAll('.btn-reorder').forEach(btn => {
            btn.addEventListener('click', function () {
                showNotification('Feature coming soon!');
            });
        });
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    }

    function showNotification(message, type = 'success') {
        const existing = document.querySelector('.toast-notification');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        const color = type === 'success' ? 'linear-gradient(135deg, #28a745, #20c997)' : 'linear-gradient(135deg, #dc3545, #c82333)';
        toast.innerHTML = `<i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'}"></i> ${message}`;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: ${color};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 9999;
            animation: slideIn 0.3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        `;

        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
});

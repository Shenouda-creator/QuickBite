// ===============================================
// QuickBite Food Delivery - Order Tracking JS
// ===============================================

document.addEventListener('DOMContentLoaded', function () {
    // Initialize AOS
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
    }

    // Check for order ID in URL
    const urlParams = new URLSearchParams(window.location.search);
    const orderId = urlParams.get('order') || localStorage.getItem('quickbite_lastOrder');

    if (orderId) {
        document.getElementById('orderIdInput').value = orderId;
        fetchOrderStatus(orderId);
    }

    // Track button
    document.getElementById('trackBtn')?.addEventListener('click', function () {
        const inputId = document.getElementById('orderIdInput').value.trim();
        if (inputId) {
            fetchOrderStatus(inputId);
        }
    });

    // Enter key
    document.getElementById('orderIdInput')?.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            const inputId = this.value.trim();
            if (inputId) fetchOrderStatus(inputId);
        }
    });

    function fetchOrderStatus(orderId) {
        fetch(`/api/orders/${orderId}/track`)
            .then(response => {
                if (!response.ok) throw new Error('Order not found');
                return response.json();
            })
            .then(data => {
                renderOrderData(data.order);
            })
            .catch(error => {
                console.error('Error:', error);
                showNoOrder();
            });
    }

    function renderOrderData(order) {
        const statusCard = document.getElementById('orderStatusCard');
        const noOrderCard = document.getElementById('noOrderCard');

        statusCard.style.display = 'block';
        noOrderCard.style.display = 'none';

        document.getElementById('orderId').textContent = '#' + order.order_number;
        document.getElementById('orderDate').textContent = 'Placed on ' + order.created_at;
        document.getElementById('etaTime').textContent = order.eta;
        document.getElementById('orderTotal').textContent = '$' + parseFloat(order.total_amount).toFixed(2);
        document.getElementById('deliveryAddress').textContent = order.delivery_address;

        // Render progress steps
        updateProgressUI(order.status_step, order.history);

        // Render items
        const itemsList = document.getElementById('orderItemsList');
        itemsList.innerHTML = order.items.map(item => `
            <div class="order-item-summary">
                <div class="item-name-qty">
                    <span class="qty">${item.quantity}x</span>
                    <span class="name">${item.name}</span>
                </div>
                <span class="price">$${(item.price * item.quantity).toFixed(2)}</span>
            </div>
        `).join('');
    }

    function updateProgressUI(currentStep, history) {
        const steps = ['step1', 'step2', 'step3', 'step4'];
        const progressFill = document.getElementById('progressFill');
        
        // Reset all
        steps.forEach(stepId => {
            const el = document.getElementById(stepId);
            el.classList.remove('completed', 'active');
            el.querySelector('.step-time').textContent = '--:--';
        });

        // Set width
        const widths = [0, 25, 50, 75, 100];
        progressFill.style.width = (widths[currentStep] || 0) + '%';

        // Update completed steps
        for(let i = 0; i < currentStep; i++) {
            const stepId = steps[i];
            const el = document.getElementById(stepId);
            el.classList.add('completed');
            
            // Find time from history
            const statusNames = ['pending', 'preparing', 'on_way', 'delivered'];
            const h = history.find(item => item.status === statusNames[i]);
            if (h) {
                el.querySelector('.step-time').textContent = h.time;
            }
        }

        // Set active step
        if (currentStep > 0 && currentStep <= 4) {
            const activeEl = document.getElementById(steps[currentStep - 1]);
            activeEl.classList.add('active');
        }
    }

    function showNoOrder() {
        document.getElementById('orderStatusCard').style.display = 'none';
        document.getElementById('noOrderCard').style.display = 'block';
    }

    function showNotification(message) {
        const existing = document.querySelector('.toast-notification');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        toast.innerHTML = `<i class="bi bi-info-circle-fill"></i> ${message}`;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 9999;
            animation: slideIn 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 123, 255, 0.4);
        `;

        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }
});

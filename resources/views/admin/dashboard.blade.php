@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="row g-4 mb-4">
        <!-- Stats Cards -->
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon bg-orange-soft">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <h3 class="stat-value">${{ number_format($totalRevenue, 2) }}</h3>
                <span class="stat-label">Total Revenue</span>
                <small class="text-success d-block mt-1">
                    <i class="bi bi-arrow-up"></i> ${{ number_format($todayRevenue, 2) }} today
                </small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon bg-blue-soft">
                    <i class="bi bi-bag-check"></i>
                </div>
                <h3 class="stat-value">{{ number_format($totalOrders) }}</h3>
                <span class="stat-label">Total Orders</span>
                <small class="text-warning d-block mt-1">
                    <i class="bi bi-clock"></i> {{ $pendingOrders }} pending
                </small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon bg-green-soft">
                    <i class="bi bi-people"></i>
                </div>
                <h3 class="stat-value">{{ number_format($totalCustomers) }}</h3>
                <span class="stat-label">Total Customers</span>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon bg-purple-soft">
                    <i class="bi bi-shop"></i>
                </div>
                <h3 class="stat-value">{{ number_format($totalRestaurants) }}</h3>
                <span class="stat-label">Active Restaurants</span>
            </div>
        </div>
    </div>

    <!-- Charts & Recent Orders -->
    <div class="row g-4 mb-4">
        <!-- Revenue Trend Chart -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Revenue Trend</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" style="max-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <!-- Category Doughnut -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Popular Categories</h5>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" style="max-height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Recent Orders</h5>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-light">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th class="text-secondary" style="font-size: 0.85rem;">ORDER ID</th>
                                    <th class="text-secondary" style="font-size: 0.85rem;">CUSTOMER</th>
                                    <th class="text-secondary" style="font-size: 0.85rem;">RESTAURANT</th>
                                    <th class="text-secondary" style="font-size: 0.85rem;">STATUS</th>
                                    <th class="text-secondary" style="font-size: 0.85rem;">AMOUNT</th>
                                    <th class="text-secondary" style="font-size: 0.85rem;">DATE</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentOrders as $order)
                                <tr>
                                    <td class="fw-bold">#{{ $order->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle p-1 me-2" style="width: 32px; height: 32px; display:flex; align-items:center; justify-content:center; font-size: 0.75rem; font-weight: 600;">
                                                {{ $order->user ? strtoupper(substr($order->user->name, 0, 2)) : 'NA' }}
                                            </div>
                                            <span>{{ $order->user->name ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $order->restaurant->name ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'pending'   => 'secondary',
                                                'preparing' => 'warning',
                                                'on_way'    => 'primary',
                                                'delivered' => 'success',
                                                'cancelled' => 'danger',
                                            ];
                                            $color = $statusColors[$order->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} px-3 py-2">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>
                                    <td class="fw-bold">${{ number_format($order->total_amount, 2) }}</td>
                                    <td class="text-muted">{{ $order->created_at->diffForHumans() }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No orders yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // --- Revenue Trend Line Chart ---
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: @json($revenueLabels),
            datasets: [{
                label: 'Revenue ($)',
                data: @json($revenueData),
                borderColor: '#ff6b35',
                backgroundColor: 'rgba(255, 107, 53, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#ff6b35',
                pointBorderWidth: 2,
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) { return '$' + value.toLocaleString(); }
                    }
                }
            }
        }
    });

    // --- Category Doughnut Chart ---
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const chartColors = ['#ff6b35', '#2b2d42', '#198754', '#ffc107', '#0d6efd', '#6f42c1'];
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: @json($categoryLabels),
            datasets: [{
                data: @json($categoryData),
                backgroundColor: chartColors.slice(0, @json(count($categoryLabels))),
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endpush

@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
    <div class="row g-4">
        <!-- User Info Card -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body text-center py-4">
                    <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem; font-weight: 700; color: var(--primary-color);">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'info' }} bg-opacity-10 text-{{ $user->role === 'admin' ? 'danger' : 'info' }} px-3 py-2 mb-3">
                        {{ ucfirst($user->role) }}
                    </span>

                    <div class="text-start mt-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-envelope text-muted me-3"></i>
                            <span>{{ $user->email }}</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-phone text-muted me-3"></i>
                            <span>{{ $user->phone ?? 'Not set' }}</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-calendar text-muted me-3"></i>
                            <span>Joined {{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-bag text-muted me-3"></i>
                            <span>{{ $user->orders_count }} total orders</span>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary flex-fill">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary flex-fill">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Recent Orders</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th class="text-secondary" style="font-size: 0.85rem;">ORDER ID</th>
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
                                    <td colspan="5" class="text-center text-muted py-4">No orders yet.</td>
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

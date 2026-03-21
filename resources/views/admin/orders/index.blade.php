@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold">Orders</h2>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="admin-card">
    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">All Orders</h5>
        <div class="d-flex gap-2">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search orders..." value="{{ request('search') }}">
                </div>
            </form>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="120">Order ID</th>
                        <th>Customer</th>
                        <th>Restaurant</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date & Time</th>
                        <th width="120" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-primary">{{ $order->order_number ?? 'N/A' }}</span>
                                    <small class="text-muted">ID: #{{ $order->id }}</small>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        {{ substr($order->user->name, 0, 1) }}
                                    </div>
                                    <span>{{ $order->user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $order->restaurant ? $order->restaurant->name : 'N/A' }}</td>
                            <td class="fw-bold">${{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'pending' => 'badge-soft-warning',
                                        'preparing' => 'badge-soft-info',
                                        'on_way' => 'badge-soft-primary',
                                        'delivered' => 'badge-soft-success',
                                        'cancelled' => 'badge-soft-danger',
                                    ];
                                    $sClass = $statusClasses[$order->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge badge-soft {{ $sClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="small">{{ $order->created_at->format('M d, Y') }}</span>
                                    <small class="text-muted">{{ $order->created_at->format('H:i A') }}</small>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="action-btn action-btn-info" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this order?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-btn-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-bag-x fs-1 text-muted opacity-25 d-block mb-3"></i>
                                    <h6 class="text-muted fw-normal">No orders found in the system.</h6>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent border-0 px-4 py-3">
        {{ $orders->links('pagination::custom') }}
    </div>
</div>
@endsection

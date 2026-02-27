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

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Restaurant</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="fw-bold">
                                <div>{{ $order->order_number ?? 'N/A' }}</div>
                                <small class="text-muted fw-normal">#{{ $order->id }}</small>
                            </td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->restaurant ? $order->restaurant->name : 'N/A' }}</td>
                            <td class="fw-bold">${{ $order->total_amount }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-warning',
                                        'preparing' => 'bg-info',
                                        'on_way' => 'bg-primary',
                                        'delivered' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                    ];
                                    $color = $statusColors[$order->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $color }} text-dark bg-opacity-25 border border-{{ str_replace('bg-', '', $color) }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $order->created_at->format('M d, H:i') }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> View</a>
                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this order?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-bag fs-1 d-block mb-2"></i>
                                No orders found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $orders->links('pagination::custom') }}
        </div>
    </div>
</div>
@endsection

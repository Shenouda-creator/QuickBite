@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="fw-bold mb-0">Order #{{ $order->id }}Details</h2>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <!-- Order Items -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Items</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                @if($item->menuItem && $item->menuItem->image)
                                                    <img src="{{ Storage::url($item->menuItem->image) }}" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border me-3" style="width: 50px; height: 50px;">
                                                        <i class="bi bi-image"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-0">{{ $item->menuItem ? $item->menuItem->name : 'Item Removed' }}</h6>
                                                    <small class="text-muted">{{ $item->menuItem && $item->menuItem->category ? $item->menuItem->category->name : '' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">x{{ $item->quantity }}</td>
                                        <td class="text-end pe-4 fw-bold">${{ $item->price }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="2" class="text-end fw-bold py-3">Total Amount:</td>
                                    <td class="text-end pe-4 fw-bold fs-5 py-3 text-primary">${{ $order->total_amount }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Status Update -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Update Status</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row g-3 align-items-end">
                                <div class="col-md-5">
                                    <label for="status" class="form-label text-muted small text-uppercase fw-bold">Order Status</label>
                                    <select class="form-select form-select-lg" name="status" id="status">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                                        <option value="on_way" {{ $order->status == 'on_way' ? 'selected' : '' }}>On Way</option>
                                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label for="comment" class="form-label text-muted small text-uppercase fw-bold">Comment (Optional)</label>
                                    <input type="text" class="form-control form-control-lg" name="comment" id="comment" placeholder="Add a note...">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary btn-lg w-100 px-0">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Status History -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Status History</h5>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($order->statusHistories as $history)
                                <li class="list-group-item p-3">
                                    <div class="d-flex justify-content-between">
                                        <span class="badge bg-{{ $history->status == 'delivered' ? 'success' : ($history->status == 'cancelled' ? 'danger' : 'primary') }} text-uppercase">
                                            {{ $history->status }}
                                        </span>
                                        <small class="text-muted">{{ $history->created_at->format('M d, Y H:i') }}</small>
                                    </div>
                                    <p class="mb-0 mt-2">{{ $history->comment }}</p>
                                    @if($history->administrator)
                                        <small class="text-muted">Updated by: {{ $history->administrator->name }}</small>
                                    @endif
                                </li>
                            @empty
                                <li class="list-group-item p-4 text-center text-muted">No history found</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Customer Details -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Customer Details</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light rounded-circle p-3 me-3 text-primary">
                                <i class="bi bi-person fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $order->user->name }}</h6>
                                <small class="text-muted">{{ $order->user->email }}</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-telephone text-muted me-2 mt-1"></i>
                            <span>{{ $order->user->phone ?? 'No Phone' }}</span>
                        </div>
                        <div class="d-flex align-items-start">
                            <i class="bi bi-geo-alt text-muted me-2 mt-1"></i>
                            <span>{{ $order->delivery_address }}</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Payment Info</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Method:</span>
                            <span class="fw-bold text-uppercase">{{ $order->payment_method }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Date:</span>
                            <span>{{ $order->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        @if($order->special_instructions)
                            <hr>
                            <h6 class="fw-bold mb-1">Instructions:</h6>
                            <p class="text-muted small mb-0">{{ $order->special_instructions }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

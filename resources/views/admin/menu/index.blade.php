@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold">Menu Items</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.menu.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Menu Item</a>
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
        <h5 class="mb-0 fw-bold">All Menu Items</h5>
        <div class="d-flex gap-2">
            <form action="{{ route('admin.menu.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search menu..." value="{{ request('search') }}">
                </div>
            </form>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th width="80">Image</th>
                        <th>Item Details</th>
                        <th>Restaurant</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th width="120" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menuItems as $item)
                        <tr>
                            <td>
                                @if($item->image)
                                    <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" class="rounded-3 shadow-sm" width="48" height="48" style="object-fit: cover;">
                                @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted border" style="width: 48px; height: 48px;">
                                        <i class="bi bi-image fs-5"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="theme-text-bold">{{ $item->name }}</span>
                                    @if($item->badge)
                                        <span class="badge badge-soft badge-soft-warning mt-1" style="width: fit-content;">{{ $item->badge }}</span>
                                    @endif
                                </div>
                            </td>
                            <td><span class="small text-muted">{{ $item->restaurant->name }}</span></td>
                            <td>
                                @if($item->category)
                                    <span class="badge badge-soft badge-soft-info">{{ $item->category->name }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="fw-bold text-primary">${{ number_format($item->price, 2) }}</td>
                            <td>
                                @if($item->is_available)
                                    <span class="badge badge-soft badge-soft-success">Available</span>
                                @else
                                    <span class="badge badge-soft badge-soft-danger">Unavailable</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.menu.edit', $item->id) }}" class="action-btn action-btn-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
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
                                    <i class="bi bi-book fs-1 text-muted opacity-25 d-block mb-3"></i>
                                    <h6 class="text-muted fw-normal">No menu items found.</h6>
                                    <a href="{{ route('admin.menu.create') }}" class="btn btn-sm btn-primary mt-2">Add New Item</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent border-0 px-4 py-3">
        {{ $menuItems->links('pagination::custom') }}
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="fw-bold">Restaurants</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.restaurants.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add Restaurant</a>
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
        <h5 class="mb-0 fw-bold">All Restaurants</h5>
        <div class="d-flex gap-2">
            <form action="{{ route('admin.restaurants.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search..." value="{{ request('search') }}" data-autocomplete="admin_restaurants">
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
                        <th>Restaurant Information</th>
                        <th>Cuisine</th>
                        <th>Performance</th>
                        <th>Status</th>
                        <th width="120" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($restaurants as $restaurant)
                        <tr>
                            <td>
                                @if($restaurant->image)
                                    <img src="{{ Storage::url($restaurant->image) }}" alt="{{ $restaurant->name }}" class="rounded-3 shadow-sm" width="48" height="48" style="object-fit: cover;">
                                @else
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted border" style="width: 48px; height: 48px;">
                                        <i class="bi bi-shop fs-5"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="theme-text-bold">{{ $restaurant->name }}</span>
                                    <span class="text-muted small">Min. Order: ${{ $restaurant->min_order }}</span>
                                </div>
                                @if($restaurant->is_featured)
                                    <span class="badge badge-soft badge-soft-warning mt-1"><i class="bi bi-star-fill me-1"></i>Featured</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-soft badge-soft-info">{{ $restaurant->cuisine_type }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="text-warning fw-bold"><i class="bi bi-star-fill me-1"></i>{{ $restaurant->rating }}</span>
                                    <span class="text-muted small">({{ $restaurant->review_count }} reviews)</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-soft badge-soft-success">Active</span>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.restaurants.edit', $restaurant->id) }}" class="action-btn action-btn-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.restaurants.destroy', $restaurant->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this restaurant?');">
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
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-shop fs-1 text-muted opacity-25 d-block mb-3"></i>
                                    <h6 class="text-muted fw-normal">No restaurants found matching your criteria.</h6>
                                    <a href="{{ route('admin.restaurants.create') }}" class="btn btn-sm btn-primary mt-2">Add New Restaurant</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-transparent border-0 px-4 py-3">
        {{ $restaurants->links('pagination::custom') }}
    </div>
</div>
@endsection

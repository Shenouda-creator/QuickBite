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

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="100">Image</th>
                        <th>Name</th>
                        <th>Cuisine</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($restaurants as $restaurant)
                        <tr>
                            <td>
                                @if($restaurant->image)
                                    <img src="{{ Storage::url($restaurant->image) }}" alt="{{ $restaurant->name }}" class="rounded shadow-sm" width="50" height="50" style="object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border" style="width: 50px; height: 50px;">
                                        <i class="bi bi-shop"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-medium">
                                {{ $restaurant->name }}
                                @if($restaurant->is_featured)
                                    <span class="badge bg-warning text-dark ms-1"><i class="bi bi-star-fill"></i></span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $restaurant->cuisine_type }}</td>
                            <td><i class="bi bi-star-fill text-warning"></i> {{ $restaurant->rating }}</td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.restaurants.edit', $restaurant->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.restaurants.destroy', $restaurant->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this restaurant?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-shop fs-1 d-block mb-2"></i>
                                No restaurants found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $restaurants->links() }}
        </div>
    </div>
</div>
@endsection

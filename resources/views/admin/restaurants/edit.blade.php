@extends('layouts.admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="fw-bold mb-0">Edit Restaurant</h2>
            <a href="{{ route('admin.restaurants.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.restaurants.update', $restaurant->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="name" class="form-label">Restaurant Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $restaurant->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="cuisine_type" class="form-label">Cuisine Type</label>
                        <input type="text" class="form-control @error('cuisine_type') is-invalid @enderror" id="cuisine_type" name="cuisine_type" value="{{ old('cuisine_type', $restaurant->cuisine_type) }}" required>
                        @error('cuisine_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label for="delivery_time" class="form-label">Delivery Time</label>
                            <input type="text" class="form-control @error('delivery_time') is-invalid @enderror" id="delivery_time" name="delivery_time" value="{{ old('delivery_time', $restaurant->delivery_time) }}">
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="delivery_fee" class="form-label">Delivery Fee</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control @error('delivery_fee') is-invalid @enderror" id="delivery_fee" name="delivery_fee" value="{{ old('delivery_fee', $restaurant->delivery_fee) }}">
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="min_order" class="form-label">Min Order</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control @error('min_order') is-invalid @enderror" id="min_order" name="min_order" value="{{ old('min_order', $restaurant->min_order) }}">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label">Restaurant Image</label>
                        @if($restaurant->image)
                            <div class="mb-2">
                                <img src="{{ Storage::url($restaurant->image) }}" alt="{{ $restaurant->name }}" class="rounded shadow-sm" width="100">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                        <div class="form-text">Leave empty to keep current image.</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4 form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $restaurant->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">Featured Restaurant</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Update Restaurant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

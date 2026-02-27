@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <!-- General Settings -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-gear me-2"></i> General Settings</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="site_name" class="form-label fw-semibold">Site Name</label>
                        <input type="text" name="site_name" id="site_name" class="form-control"
                               value="{{ old('site_name', $settings['site_name'] ?? 'QuickBite') }}"
                               placeholder="QuickBite">
                    </div>
                    <div class="col-md-6">
                        <label for="currency" class="form-label fw-semibold">Currency Symbol</label>
                        <input type="text" name="currency" id="currency" class="form-control"
                               value="{{ old('currency', $settings['currency'] ?? '$') }}"
                               placeholder="$">
                    </div>
                    <div class="col-md-6">
                        <label for="contact_email" class="form-label fw-semibold">Contact Email</label>
                        <input type="email" name="contact_email" id="contact_email" class="form-control"
                               value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                               placeholder="admin@quickbite.com">
                    </div>
                    <div class="col-md-6">
                        <label for="contact_phone" class="form-label fw-semibold">Contact Phone</label>
                        <input type="text" name="contact_phone" id="contact_phone" class="form-control"
                               value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                               placeholder="+1 234 567 890">
                    </div>
                </div>
            </div>
        </div>

        <!-- Delivery & Fees -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-truck me-2"></i> Delivery & Fees</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="default_delivery_fee" class="form-label fw-semibold">Default Delivery Fee ($)</label>
                        <input type="number" step="0.01" name="default_delivery_fee" id="default_delivery_fee" class="form-control"
                               value="{{ old('default_delivery_fee', $settings['default_delivery_fee'] ?? '0') }}"
                               placeholder="2.99">
                    </div>
                    <div class="col-md-6">
                        <label for="tax_rate" class="form-label fw-semibold">Tax Rate (%)</label>
                        <input type="number" step="0.01" name="tax_rate" id="tax_rate" class="form-control"
                               value="{{ old('tax_rate', $settings['tax_rate'] ?? '0') }}"
                               placeholder="10">
                    </div>
                </div>
            </div>
        </div>

        <!-- Maintenance -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-tools me-2"></i> Maintenance</h5>
            </div>
            <div class="card-body">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintenance_mode"
                           {{ old('maintenance_mode', $settings['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="maintenance_mode">
                        Enable Maintenance Mode
                    </label>
                    <div class="form-text">When enabled, customers will see a "Coming Soon" page instead of the site.</div>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button type="submit" class="btn text-white px-4" style="background: var(--primary-color);">
            <i class="bi bi-check-lg me-1"></i> Save Settings
        </button>
    </form>
@endsection

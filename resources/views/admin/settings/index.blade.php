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
        <div class="admin-card mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-gear-fill me-2"></i> General Settings</h5>
                <p class="text-muted small mb-0 mt-1">Configure your site identify and contact information.</p>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="site_name" class="form-label small fw-bold text-secondary">Site Name</label>
                        <input type="text" name="site_name" id="site_name" class="form-control form-control-sm border-light shadow-sm bg-light bg-opacity-50"
                               value="{{ old('site_name', $settings['site_name'] ?? 'QuickBite') }}"
                               placeholder="QuickBite">
                    </div>
                    <div class="col-md-6">
                        <label for="currency" class="form-label small fw-bold text-secondary">Currency Symbol</label>
                        <input type="text" name="currency" id="currency" class="form-control form-control-sm border-light shadow-sm bg-light bg-opacity-50"
                               value="{{ old('currency', $settings['currency'] ?? '$') }}"
                               placeholder="$">
                    </div>
                    <div class="col-md-6">
                        <label for="contact_email" class="form-label small fw-bold text-secondary">Contact Email</label>
                        <input type="email" name="contact_email" id="contact_email" class="form-control form-control-sm border-light shadow-sm bg-light bg-opacity-50"
                               value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                               placeholder="admin@quickbite.com">
                    </div>
                    <div class="col-md-6">
                        <label for="contact_phone" class="form-label small fw-bold text-secondary">Contact Phone</label>
                        <input type="text" name="contact_phone" id="contact_phone" class="form-control form-control-sm border-light shadow-sm bg-light bg-opacity-50"
                               value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                               placeholder="+1 234 567 890">
                    </div>
                </div>
            </div>
        </div>

        <!-- Delivery & Fees -->
        <div class="admin-card mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-truck me-2"></i> Delivery & Fees</h5>
                <p class="text-muted small mb-0 mt-1">Manage transactional defaults and taxation.</p>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="default_delivery_fee" class="form-label small fw-bold text-secondary">Default Delivery Fee ($)</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted">$</span>
                            <input type="number" step="0.01" name="default_delivery_fee" id="default_delivery_fee" class="form-control border-start-0 shadow-sm bg-light bg-opacity-50"
                                   value="{{ old('default_delivery_fee', $settings['default_delivery_fee'] ?? '0') }}"
                                   placeholder="2.99">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="tax_rate" class="form-label small fw-bold text-secondary">Tax Rate (%)</label>
                        <div class="input-group input-group-sm">
                            <input type="number" step="0.01" name="tax_rate" id="tax_rate" class="form-control border-end-0 shadow-sm bg-light bg-opacity-50"
                                   value="{{ old('tax_rate', $settings['tax_rate'] ?? '0') }}"
                                   placeholder="10">
                            <span class="input-group-text bg-white border-start-0 text-muted">%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Maintenance -->
        <div class="admin-card mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="mb-0 fw-bold text-danger"><i class="bi bi-tools me-2"></i> Maintenance Control</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="form-check form-switch custom-switch">
                    <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintenance_mode" value="1"
                           {{ old('maintenance_mode', $settings['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold ms-2" for="maintenance_mode">
                        Enable Maintenance Mode
                    </label>
                    <div class="form-text mt-2 ps-1 border-start border-3 border-danger bg-danger bg-opacity-10 py-2 px-3 rounded small text-danger">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> When enabled, customers will see a "Coming Soon" page instead of the site. Use this during critical updates.
                    </div>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <h6 class="fw-bold"><i class="bi bi-x-circle me-2"></i> Please fix the following errors:</h6>
                <ul class="mb-0 small ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex justify-content-end mb-5">
            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm" style="border-radius: 8px;">
                <i class="bi bi-save2 me-2"></i> Save System Settings
            </button>
        </div>
    </form>
@endsection

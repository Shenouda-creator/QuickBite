@extends('layouts.app')

@section('title', 'Join QuickBite')

@push('styles')
<style>
    /* Override navbar to be transparent on this page */
    #mainNav {
        background: transparent !important;
        box-shadow: none !important;
    }
    body {
        padding-top: 0 !important;
    }
</style>
@endpush

@section('content')
<section class="auth-section p-0 overflow-hidden">
    <div class="auth-wrapper">
        <!-- Visual Column -->
        <div class="auth-visual">
            <div class="auth-visual-overlay">
                <div class="auth-visual-content" data-aos="fade-up">
                    <span class="badge-featured bg-primary text-white mb-3">Join the Community</span>
                    <h2>Start Your <br><span class="highlight-text">Delicious Journey</span></h2>
                    <p>Order from the best restaurants and track your delivery in real-time.</p>
                </div>
            </div>
        </div>

        <!-- Form Column -->
        <div class="auth-form-container">
            <div class="auth-card" data-aos="fade-left">
                <div class="auth-header text-center text-md-start">
                    <h3>Create Account</h3>
                    <p>Join QuickBite today and start ordering!</p>
                </div>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4 rounded-3 border-0">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Full Name -->
                    <div class="auth-input-group @error('name') border-danger @enderror">
                        <i class="bi bi-person"></i>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Full Name" required autofocus>
                    </div>
                    @error('name')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                    <!-- Email -->
                    <div class="auth-input-group @error('email') border-danger @enderror">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Email Address" required>
                    </div>
                    @error('email')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                    <!-- Phone Number -->
                    <div class="auth-input-group @error('phone') border-danger @enderror">
                        <i class="bi bi-telephone"></i>
                        <select name="country_code">
                            <option value="+20" {{ old('country_code') == '+20' ? 'selected' : '' }}>+20</option>
                            <option value="+1" {{ old('country_code') == '+1' ? 'selected' : '' }}>+1</option>
                            <option value="+44" {{ old('country_code') == '+44' ? 'selected' : '' }}>+44</option>
                            <option value="+966" {{ old('country_code') == '+966' ? 'selected' : '' }}>+966</option>
                        </select>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Phone Number" required>
                    </div>
                    @error('phone')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                    <div class="row g-3">
                        <div class="col-md-6">
                            <!-- Password -->
                            <div class="auth-input-group @error('password') border-danger @enderror">
                                <i class="bi bi-lock"></i>
                                <input type="password" name="password" id="password" placeholder="Password" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <!-- Confirm Password -->
                            <div class="auth-input-group">
                                <i class="bi bi-shield-lock"></i>
                                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm" required>
                            </div>
                        </div>
                    </div>
                    @error('password')
                        <span class="invalid-feedback-custom">{{ $message }}</span>
                    @enderror

                    <button type="submit" class="btn-auth-submit">Create Account</button>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-0">Already have an account? <a href="{{ route('login') }}" class="fw-bold text-decoration-none text-primary">Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

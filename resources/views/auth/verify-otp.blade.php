@extends('layouts.app')

@section('title', 'Verify Phone')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4" data-aos="fade-up">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock text-primary display-4 mb-3"></i>
                        <h3 class="fw-bold">Verify Phone</h3>
                        <p class="text-muted">Enter the 6-digit code sent to your phone.</p>
                        
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(isset($otp))
                            <div class="alert alert-info border-2 border-info">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                <strong>Simulation Mode:</strong> Your OTP is <span class="badge bg-dark fs-6">{{ $otp }}</span>
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('otp.verify.post') }}" method="POST">
                        @csrf
                        
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-4">
                            <label for="otp" class="form-label text-center w-100">Verification Code</label>
                            <div class="has-validation">
                                <input type="text" class="form-control form-control-lg text-center letter-spacing-2 @error('otp') is-invalid @enderror" 
                                       id="otp" name="otp" placeholder="123456" maxlength="6" 
                                       style="letter-spacing: 0.5em; font-size: 1.5rem;" required autofocus>
                                @error('otp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill mb-3">Verify & Login</button>
                        
                        <div class="text-center">
                            <button type="button" class="btn btn-link text-decoration-none text-muted">Resend Code</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

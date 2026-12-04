@extends('layouts.app')
@section('title', 'Register - ShoeShop')

@section('styles')
<style>
    .auth-wrapper {
        min-height: calc(100vh - 220px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
    }

    .auth-card {
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 20px 60px rgba(15, 12, 41, 0.12);
        border: 1px solid rgba(0, 0, 0, 0.05);
        overflow: hidden;
        max-width: 900px;
        width: 100%;
    }

    .auth-sidebar {
        background: linear-gradient(135deg, #0f0c29 0%, #302b63 60%, #e94560 100%);
        color: white;
        padding: 40px 35px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .auth-sidebar::before {
        content: '';
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(233, 69, 96, 0.25);
        filter: blur(50px);
        top: -60px;
        right: -60px;
    }

    .auth-content {
        padding: 45px 40px;
    }

    .form-control-custom {
        height: 48px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        padding-left: 44px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .form-control-custom:focus {
        border-color: #e94560;
        box-shadow: 0 0 0 4px rgba(233, 69, 96, 0.15);
    }

    .input-icon-wrap {
        position: relative;
    }

    .input-icon-wrap i.field-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1rem;
        z-index: 4;
    }

    .btn-register-submit {
        background: linear-gradient(135deg, #e94560, #d63031);
        color: #ffffff;
        font-weight: 700;
        border-radius: 12px;
        padding: 12px;
        border: none;
        width: 100%;
        transition: all 0.25s ease;
        box-shadow: 0 4px 15px rgba(233, 69, 96, 0.35);
    }

    .btn-register-submit:hover {
        background: linear-gradient(135deg, #d63031, #b71c1c);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 8px 25px rgba(233, 69, 96, 0.5);
    }
</style>
@endsection

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="row g-0">
            <!-- Left Info Panel -->
            <div class="col-lg-5 d-none d-lg-flex auth-sidebar">
                <div class="position-relative" style="z-index: 2;">
                    <a href="{{ route('home') }}" class="text-white text-decoration-none fw-bold fs-4">
                        <i class="fas fa-shoe-prints me-2" style="color: #e94560;"></i>Shoe<span style="color:#e94560;">Shop</span>
                    </a>
                    <h2 class="mt-4 fw-black">Join our Footwear Community.</h2>
                    <p class="text-white-50 mt-2">Sign up today to track your shoe orders, get personalized discounts, and experience fast checkout.</p>
                </div>

                <div class="position-relative" style="z-index: 2;">
                    <ul class="list-unstyled text-white-50 small mb-4">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Free delivery on orders over ₹999</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> 7-day hassle-free return policy</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> 100% Genuine branded footwear</li>
                    </ul>
                    <div class="text-white-50 small">
                        &copy; {{ date('Y') }} ShoeShop. All rights reserved.
                    </div>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="col-lg-7 auth-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold mb-1" style="color: #0f0c29;">Create Account</h3>
                        <p class="text-muted small mb-0">Fill in the fields below to get started.</p>
                    </div>
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="fas fa-sign-in-alt me-1"></i> Sign In
                    </a>
                </div>

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Full Name</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-user field-icon"></i>
                            <input type="text" name="name" id="name"
                                class="form-control form-control-custom @error('name') is-invalid @enderror"
                                placeholder="Your full name"
                                value="{{ old('name') }}" required autofocus>
                        </div>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Email Address</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-envelope field-icon"></i>
                            <input type="email" name="email" id="email"
                                class="form-control form-control-custom @error('email') is-invalid @enderror"
                                placeholder="name@example.com"
                                value="{{ old('email') }}" required>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Password</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-lock field-icon"></i>
                            <input type="password" name="password" id="password"
                                class="form-control form-control-custom @error('password') is-invalid @enderror"
                                placeholder="At least 6 characters" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Confirm Password</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-shield-alt field-icon"></i>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control form-control-custom"
                                placeholder="Confirm your password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-register-submit">
                        <i class="fas fa-user-plus me-2"></i> Register Account
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="small text-muted mb-0">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #0f0c29;">
                            Sign in here
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ShoeShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #eceef2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle soft background circles */
        .bg-shape-1 {
            position: fixed;
            top: -120px;
            left: -100px;
            width: 460px;
            height: 460px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.55);
            z-index: 0;
            pointer-events: none;
        }

        .bg-shape-2 {
            position: fixed;
            bottom: -140px;
            right: -80px;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: rgba(226, 230, 238, 0.75);
            z-index: 0;
            pointer-events: none;
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 900px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 22px;
            box-shadow: 0 28px 65px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            display: flex;
            flex-direction: row;
            min-height: 510px;
        }

        /* Left Visual Showcase */
        .login-visual {
            width: 52%;
            position: relative;
            background: #1b1817;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
        }

        .login-visual img.hero-shoe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .login-visual-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.08) 0%, rgba(0, 0, 0, 0.55) 100%);
        }

        .brand-mark-left {
            position: relative;
            z-index: 2;
            padding: 28px 30px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            font-size: 1.35rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .brand-mark-left i {
            color: #f38235;
            font-size: 1.5rem;
        }

        /* Right Form Panel */
        .login-form-panel {
            width: 48%;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .login-form-body {
            padding: 46px 42px 24px 42px;
        }

        .welcome-title {
            font-weight: 900;
            font-size: 1.85rem;
            color: #111827;
            letter-spacing: -0.6px;
            margin-bottom: 8px;
        }

        .welcome-subtitle {
            color: #7c8492;
            font-size: 0.85rem;
            line-height: 1.55;
            margin-bottom: 26px;
        }

        .soft-input-box {
            background: #f4f5f7;
            border-radius: 10px;
            padding: 9px 16px;
            margin-bottom: 14px;
            border: 1.5px solid transparent;
            transition: all 0.2s ease;
            position: relative;
        }

        .soft-input-box:focus-within {
            background: #ffffff;
            border-color: #f38235;
            box-shadow: 0 0 0 3px rgba(243, 130, 53, 0.14);
        }

        .soft-input-box.has-error {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .soft-input-label {
            display: block;
            font-size: 0.72rem;
            color: #9ca3af;
            font-weight: 500;
            margin-bottom: 2px;
        }

        .soft-input-control {
            width: 100%;
            border: none;
            background: transparent;
            outline: none;
            font-size: 0.92rem;
            font-weight: 500;
            color: #1f2937;
            padding: 2px 0;
        }

        .soft-input-control::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }

        .password-box {
            padding-right: 44px;
        }

        .eye-toggle-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #6b7280;
            cursor: pointer;
            padding: 4px;
            font-size: 0.95rem;
        }

        .eye-toggle-btn:hover {
            color: #111827;
        }

        .options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 14px;
            font-size: 0.78rem;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4b5563;
            cursor: pointer;
            user-select: none;
        }

        .remember-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #f38235;
            cursor: pointer;
        }

        .forgot-link {
            color: #4b5563;
            text-decoration: underline;
            font-weight: 500;
        }

        .forgot-link:hover {
            color: #f38235;
        }

        /* Bottom Bar with Corner Login Button */
        .login-bottom-bar {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-top: 24px;
        }

        .register-prompt {
            padding: 0 16px 26px 42px;
            font-size: 0.78rem;
            line-height: 1.5;
        }

        .register-prompt .prompt-muted {
            color: #9ca3af;
            display: block;
        }

        .register-prompt a {
            color: #111827;
            font-weight: 700;
            text-decoration: none;
        }

        .register-prompt a:hover {
            color: #f38235;
        }

        .btn-login-orange {
            background: #f38235;
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            padding: 20px 52px;
            border-top-left-radius: 14px;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
            flex-shrink: 0;
        }

        .btn-login-orange:hover {
            background: #e27022;
        }

        .admin-portal-link {
            text-align: center;
            margin-top: 18px;
            font-size: 0.82rem;
            color: #6b7280;
        }

        .admin-portal-link a {
            color: #374151;
            font-weight: 600;
            text-decoration: none;
        }

        .admin-portal-link a:hover {
            color: #f38235;
            text-decoration: underline;
        }

        @media (max-width: 767.98px) {
            .login-card {
                flex-direction: column;
                min-height: auto;
            }
            .login-visual {
                width: 100%;
                min-height: 220px;
            }
            .login-form-panel {
                width: 100%;
            }
            .login-form-body {
                padding: 32px 24px 16px 24px;
            }
            .login-bottom-bar {
                flex-direction: column-reverse;
                align-items: stretch;
                padding: 12px 24px 28px 24px;
                gap: 16px;
            }
            .register-prompt {
                padding: 0;
                text-align: center;
            }
            .btn-login-orange {
                border-radius: 12px;
                padding: 14px;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="bg-shape-1"></div>
    <div class="bg-shape-2"></div>

    <div class="login-container">
        <div class="login-card">
            <!-- Left Shoe Visual -->
            <div class="login-visual">
                <img src="{{ asset('images/login-shoe.jpg') }}" alt="ShoeShop Sneaker" class="hero-shoe">
                <div class="login-visual-overlay"></div>
                <div class="brand-mark-left">
                    <i class="fas fa-shoe-prints"></i>
                    <span>ShoeShop</span>
                </div>
            </div>

            <!-- Right Customer Login Form -->
            <div class="login-form-panel">
                <form action="{{ route('login.post') }}" method="POST" class="d-flex flex-column justify-content-between h-100">
                    @csrf

                    <div class="login-form-body">
                        <h1 class="welcome-title">Welcome Back!</h1>
                        <p class="welcome-subtitle">
                            Log in now to explore all the features and benefits of our platform and see what's new.
                        </p>

                        @if(session('success'))
                            <div class="alert alert-success py-2 px-3 small rounded-3 mb-3">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="soft-input-box @error('email') has-error @enderror">
                            <label for="email" class="soft-input-label">Enter your email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="soft-input-control"
                                placeholder="johndoe@mail.domain"
                                value="{{ old('email') }}"
                                required
                                autofocus
                            >
                        </div>

                        <div class="soft-input-box password-box @error('password') has-error @enderror">
                            <label for="userPassword" class="soft-input-label">Enter your Password</label>
                            <input
                                type="password"
                                id="userPassword"
                                name="password"
                                class="soft-input-control"
                                placeholder="••••••••••"
                                required
                            >
                            <button type="button" class="eye-toggle-btn" onclick="toggleUserPassword()" aria-label="Toggle password visibility">
                                <i class="far fa-eye" id="userEyeIcon"></i>
                            </button>
                        </div>

                        <div class="options-row">
                            <label class="remember-label">
                                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                <span>Remember my account</span>
                            </label>
                            <a href="#" class="forgot-link" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">
                                Forgot Password?
                            </a>
                        </div>
                    </div>

                    <div class="login-bottom-bar">
                        <div class="register-prompt">
                            <span class="prompt-muted">Don't have an account?</span>
                            <a href="{{ route('register') }}">Register Now &gt;&gt;&gt;</a>
                        </div>

                        <button type="submit" class="btn-login-orange">
                            Login
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="admin-portal-link">
            Store Administrator? <a href="{{ route('admin.login') }}">Go to Admin Login &rarr;</a>
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold">Forgot Password?</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body small text-muted">
                    Please contact ShoeShop support at <strong>support@shoeshop.com</strong> or register a new customer account if you forgot your password.
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm text-white rounded-pill px-3" style="background: #f38235;" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleUserPassword() {
            const input = document.getElementById('userPassword');
            const icon = document.getElementById('userEyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>

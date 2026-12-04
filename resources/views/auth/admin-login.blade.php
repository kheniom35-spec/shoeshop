<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ShoeShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: #162235;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }

        .admin-login-wrapper {
            width: 100%;
            max-width: 400px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .admin-brand-header {
            text-align: center;
            margin-bottom: 26px;
        }

        .admin-brand-emblem {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            color: #e2e8f0;
            margin-bottom: 14px;
        }

        .admin-brand-emblem span {
            font-size: 0.72rem;
            letter-spacing: 0.18em;
            font-weight: 600;
            text-transform: uppercase;
            color: #cbd5e1;
        }

        .admin-login-title {
            color: #ffffff;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .admin-login-subtitle {
            color: #94a3b8;
            font-size: 0.85rem;
            margin: 0;
        }

        .admin-card {
            width: 100%;
            background: #ffffff;
            border-radius: 14px;
            padding: 32px 28px;
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.35);
        }

        .admin-field-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        .admin-input-wrap {
            position: relative;
            margin-bottom: 18px;
        }

        .admin-input-wrap i.left-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 0.9rem;
            pointer-events: none;
        }

        .admin-input {
            width: 100%;
            height: 44px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            padding: 0 40px 0 40px;
            font-size: 0.9rem;
            color: #111827;
            background: #ffffff;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .admin-input::placeholder {
            color: #9ca3af;
        }

        .admin-input:focus {
            border-color: #119289;
            box-shadow: 0 0 0 3px rgba(17, 146, 137, 0.14);
        }

        .admin-eye-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #9ca3af;
            cursor: pointer;
            padding: 4px;
            font-size: 0.9rem;
        }

        .admin-eye-btn:hover {
            color: #374151;
        }

        .admin-remember-row {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .admin-remember-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
            color: #4b5563;
            cursor: pointer;
            user-select: none;
        }

        .admin-remember-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #119289;
            cursor: pointer;
        }

        .btn-admin-signin {
            width: 100%;
            height: 44px;
            background: #119289;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-admin-signin:hover {
            background: #0d7a72;
        }

        .back-to-website {
            margin-top: 22px;
            color: #94a3b8;
            font-size: 0.82rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s ease;
        }

        .back-to-website:hover {
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="admin-login-wrapper">
        <div class="admin-brand-header">
            <div class="admin-brand-emblem">
                <svg width="34" height="24" viewBox="0 0 36 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 11C9 6 15 6 20 10C24 13 28 13 32 9" stroke="white" stroke-width="2.6" stroke-linecap="round"/>
                    <path d="M4 17C9 12 15 12 20 16C24 19 28 19 32 15" stroke="white" stroke-width="2.6" stroke-linecap="round"/>
                </svg>
                <span>ShoeShop</span>
            </div>
            <h1 class="admin-login-title">Admin Login</h1>
            <p class="admin-login-subtitle">ShoeShop Admin Panel</p>
        </div>

        <div class="admin-card">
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

            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf

                <div>
                    <label for="adminEmail" class="admin-field-label">Email Address</label>
                    <div class="admin-input-wrap">
                        <i class="far fa-envelope left-icon"></i>
                        <input
                            type="email"
                            id="adminEmail"
                            name="email"
                            class="admin-input"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div>
                    <label for="adminPassword" class="admin-field-label">Password</label>
                    <div class="admin-input-wrap">
                        <i class="fas fa-lock left-icon"></i>
                        <input
                            type="password"
                            id="adminPassword"
                            name="password"
                            class="admin-input"
                            placeholder="Enter your password"
                            required
                        >
                        <button type="button" class="admin-eye-btn" onclick="toggleAdminPassword()" aria-label="Toggle password visibility">
                            <i class="far fa-eye" id="adminEyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="admin-remember-row">
                    <label class="admin-remember-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Remember me</span>
                    </label>
                </div>

                <button type="submit" class="btn-admin-signin">
                    Sign In
                </button>
            </form>
        </div>

        <a href="{{ route('login') }}" class="back-to-website">
            &larr; Back to Website
        </a>
    </div>

    <script>
        function toggleAdminPassword() {
            const input = document.getElementById('adminPassword');
            const icon = document.getElementById('adminEyeIcon');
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

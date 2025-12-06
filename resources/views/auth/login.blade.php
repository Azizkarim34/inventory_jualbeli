<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login - Inventory JualBeli</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Figtree', sans-serif;
                background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                position: relative;
            }

            /* Animated Background */
            .particles {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 1;
                pointer-events: none;
            }

            .particle {
                position: absolute;
                background: radial-gradient(circle, #00ffff, transparent);
                border-radius: 50%;
                opacity: 0.2;
                animation: float 20s infinite;
            }

            @keyframes float {
                0%, 100% { transform: translate(0, 0); }
                25% { transform: translate(100px, -100px); }
                50% { transform: translate(50px, 100px); }
                75% { transform: translate(-100px, 50px); }
            }

            .login-container {
                position: relative;
                z-index: 2;
                width: 100%;
                max-width: 450px;
                padding: 20px;
            }

            .login-card {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(20px);
                border: 2px solid #00ffff;
                border-radius: 20px;
                padding: 50px 40px;
                box-shadow: 0 0 40px rgba(0, 255, 255, 0.2), inset 0 0 40px rgba(0, 255, 255, 0.1);
                animation: slideInUp 0.8s ease-out;
            }

            @keyframes slideInUp {
                from {
                    opacity: 0;
                    transform: translateY(50px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .login-header {
                text-align: center;
                margin-bottom: 40px;
            }

            .login-icon {
                font-size: 60px;
                color: #00ffff;
                margin-bottom: 15px;
                filter: drop-shadow(0 0 15px rgba(0, 255, 255, 0.5));
                animation: pulse 2s ease-in-out infinite;
            }

            @keyframes pulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.1); }
            }

            .login-title {
                font-size: 2rem;
                font-weight: 800;
                background: linear-gradient(135deg, #00ffff, #ff00ff);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                margin-bottom: 10px;
                letter-spacing: 1px;
            }

            .login-subtitle {
                color: #a0a0a0;
                font-size: 0.9rem;
            }

            .form-group {
                margin-bottom: 25px;
            }

            .form-label {
                color: #e0e0e0;
                font-weight: 600;
                margin-bottom: 10px;
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 0.95rem;
                letter-spacing: 0.5px;
            }

            .form-control {
                background: rgba(255, 255, 255, 0.08);
                border: 2px solid rgba(0, 255, 255, 0.3);
                color: #e0e0e0;
                padding: 12px 15px;
                border-radius: 12px;
                font-size: 1rem;
                transition: all 0.3s ease;
                font-weight: 500;
            }

            .form-control::placeholder {
                color: #888;
            }

            .form-control:focus {
                background: rgba(255, 255, 255, 0.12);
                border-color: #00ffff;
                color: #00ffff;
                box-shadow: 0 0 20px rgba(0, 255, 255, 0.3);
                outline: none;
            }

            .form-control.is-invalid {
                border-color: #ff4444;
                background: rgba(255, 68, 68, 0.1);
            }

            .form-control.is-invalid:focus {
                box-shadow: 0 0 20px rgba(255, 68, 68, 0.3);
            }

            .invalid-feedback {
                color: #ff6b6b;
                font-size: 0.85rem;
                margin-top: 5px;
                display: block;
            }

            .remember-forget {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 30px;
                font-size: 0.9rem;
            }

            .form-check-input {
                background: rgba(0, 255, 255, 0.2);
                border: 2px solid #00ffff;
                cursor: pointer;
            }

            .form-check-input:checked {
                background: #00ffff;
                border-color: #00ffff;
            }

            .form-check-label {
                color: #e0e0e0;
                cursor: pointer;
                margin-bottom: 0;
                font-weight: 500;
            }

            .forgot-password {
                color: #00ffff;
                text-decoration: none;
                transition: all 0.3s;
            }

            .forgot-password:hover {
                color: #ff00ff;
                text-shadow: 0 0 10px rgba(255, 0, 255, 0.5);
            }

            .login-btn {
                width: 100%;
                padding: 14px;
                font-size: 1.1rem;
                font-weight: 700;
                background: linear-gradient(135deg, #00ffff, #ff00ff);
                color: #0f0c29;
                border: none;
                border-radius: 12px;
                cursor: pointer;
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                letter-spacing: 1px;
                box-shadow: 0 0 20px rgba(0, 255, 255, 0.4);
                margin-bottom: 20px;
            }

            .login-btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 0 40px rgba(0, 255, 255, 0.6), 0 0 20px rgba(255, 0, 255, 0.6);
            }

            .login-btn:active {
                transform: translateY(-1px);
            }

            .divider {
                position: relative;
                margin: 30px 0;
                text-align: center;
                color: #888;
                font-size: 0.9rem;
            }

            .divider::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 0;
                right: 0;
                height: 1px;
                background: linear-gradient(90deg, transparent, rgba(0, 255, 255, 0.3), transparent);
            }

            .divider span {
                background: rgba(15, 12, 41, 0.8);
                padding: 0 15px;
                position: relative;
            }

            .register-link {
                text-align: center;
                color: #e0e0e0;
                font-size: 0.95rem;
            }

            .register-link a {
                color: #ff00ff;
                text-decoration: none;
                font-weight: 700;
                transition: all 0.3s;
            }

            .register-link a:hover {
                color: #00ffff;
                text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
            }

            .back-home {
                position: absolute;
                top: 20px;
                left: 20px;
                color: #00ffff;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s;
                z-index: 10;
            }

            .back-home:hover {
                color: #ff00ff;
                transform: translateX(-5px);
            }

            /* Input Icons */
            .input-group-text {
                background: rgba(0, 255, 255, 0.2);
                border: 2px solid rgba(0, 255, 255, 0.3);
                color: #00ffff;
                border-right: none;
            }

            .input-group .form-control {
                border-left: none;
            }

            @media (max-width: 480px) {
                .login-card {
                    padding: 35px 25px;
                }

                .login-title {
                    font-size: 1.6rem;
                }
            }
        </style>
    </head>
    <body>
        <!-- Particles -->
        <div class="particles">
            <div class="particle" style="width: 100px; height: 100px; left: 10%; top: 20%; animation-delay: 0s;"></div>
            <div class="particle" style="width: 150px; height: 150px; right: 15%; top: 50%; animation-delay: 2s;"></div>
            <div class="particle" style="width: 80px; height: 80px; left: 50%; bottom: 20%; animation-delay: 4s;"></div>
        </div>

        <!-- Back Button -->
        <a href="{{ route('welcome') }}" class="back-home">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <!-- Login Container -->
        <div class="login-container">
            <div class="login-card">
                <!-- Header -->
                <div class="login-header">
                    <div class="login-icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <h1 class="login-title">LOGIN</h1>
                    <p class="login-subtitle">Masuk ke Inventory JualBeli</p>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email Address
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-at"></i>
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="admin@example.com"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus>
                        </div>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-key"></i>
                            </span>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="••••••••"
                                   required>
                            <button class="input-group-text" type="button" onclick="togglePassword()">
                                <i id="toggleIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="remember-forget">
                        <div class="form-check">
                            <input type="checkbox"
                                   id="remember"
                                   name="remember"
                                   class="form-check-input"
                                   {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                Ingat Saya
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a class="forgot-password" href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="login-btn">
                        <i class="fas fa-sign-in-alt"></i> LOGIN
                    </button>

                    <!-- Demo Accounts -->
                    <div class="divider">
                        <span>Demo Akun</span>
                    </div>

                    <div style="margin-bottom: 20px; padding: 15px; background: rgba(0, 255, 255, 0.1); border: 1px solid rgba(0, 255, 255, 0.3); border-radius: 12px; font-size: 0.85rem; color: #e0e0e0;">
                        <p style="margin-bottom: 8px;"><strong><i class="fas fa-user"></i> User:</strong></p>
                        <p style="margin-bottom: 8px;">Email: <code style="color: #00ffff;">user@example.com</code></p>
                        <p style="margin-bottom: 15px;">Password: <code style="color: #00ffff;">password</code></p>

                        <p style="margin-bottom: 8px;"><strong><i class="fas fa-shield-alt"></i> Admin:</strong></p>
                        <p style="margin-bottom: 8px;">Email: <code style="color: #ff00ff;">admin@example.com</code></p>
                        <p>Password: <code style="color: #ff00ff;">password</code></p>
                    </div>

                    <!-- Register Link -->
                    <div class="register-link">
                        Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function togglePassword() {
                const passwordInput = document.getElementById('password');
                const toggleIcon = document.getElementById('toggleIcon');

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                }
            }

            // Focus effect
            document.querySelectorAll('.form-control').forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                });
            });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

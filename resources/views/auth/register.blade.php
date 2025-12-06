<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Register - Inventory JualBeli</title>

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
                padding: 20px;
                overflow-x: hidden;
            }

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
                background: radial-gradient(circle, #ff00ff, transparent);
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

            .register-container {
                position: relative;
                z-index: 2;
                width: 100%;
                max-width: 500px;
            }

            .register-card {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(20px);
                border: 2px solid #ff00ff;
                border-radius: 20px;
                padding: 45px 40px;
                box-shadow: 0 0 40px rgba(255, 0, 255, 0.2), inset 0 0 40px rgba(255, 0, 255, 0.1);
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

            .register-header {
                text-align: center;
                margin-bottom: 35px;
            }

            .register-icon {
                font-size: 60px;
                color: #ff00ff;
                margin-bottom: 15px;
                filter: drop-shadow(0 0 15px rgba(255, 0, 255, 0.5));
                animation: pulse 2s ease-in-out infinite;
            }

            @keyframes pulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.1); }
            }

            .register-title {
                font-size: 2rem;
                font-weight: 800;
                background: linear-gradient(135deg, #ff00ff, #00ffff);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                margin-bottom: 10px;
                letter-spacing: 1px;
            }

            .register-subtitle {
                color: #a0a0a0;
                font-size: 0.9rem;
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-label {
                color: #e0e0e0;
                font-weight: 600;
                margin-bottom: 8px;
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 0.9rem;
                letter-spacing: 0.5px;
            }

            .form-control {
                background: rgba(255, 255, 255, 0.08);
                border: 2px solid rgba(255, 0, 255, 0.3);
                color: #e0e0e0;
                padding: 10px 12px;
                border-radius: 12px;
                font-size: 0.95rem;
                transition: all 0.3s ease;
                font-weight: 500;
            }

            .form-control::placeholder {
                color: #888;
            }

            .form-control:focus {
                background: rgba(255, 255, 255, 0.12);
                border-color: #ff00ff;
                color: #ff00ff;
                box-shadow: 0 0 20px rgba(255, 0, 255, 0.3);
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
                font-size: 0.8rem;
                margin-top: 5px;
                display: block;
            }

            .register-btn {
                width: 100%;
                padding: 12px;
                font-size: 1.1rem;
                font-weight: 700;
                background: linear-gradient(135deg, #ff00ff, #00ffff);
                color: #0f0c29;
                border: none;
                border-radius: 12px;
                cursor: pointer;
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                letter-spacing: 1px;
                box-shadow: 0 0 20px rgba(255, 0, 255, 0.4);
                margin-top: 10px;
                margin-bottom: 20px;
            }

            .register-btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 0 40px rgba(255, 0, 255, 0.6), 0 0 20px rgba(0, 255, 255, 0.6);
            }

            .login-link {
                text-align: center;
                color: #e0e0e0;
                font-size: 0.95rem;
            }

            .login-link a {
                color: #00ffff;
                text-decoration: none;
                font-weight: 700;
                transition: all 0.3s;
            }

            .login-link a:hover {
                color: #ff00ff;
                text-shadow: 0 0 10px rgba(255, 0, 255, 0.5);
            }

            .back-home {
                position: absolute;
                top: 20px;
                left: 20px;
                color: #ff00ff;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s;
                z-index: 10;
            }

            .back-home:hover {
                color: #00ffff;
                transform: translateX(-5px);
            }

            .input-group-text {
                background: rgba(255, 0, 255, 0.2);
                border: 2px solid rgba(255, 0, 255, 0.3);
                color: #ff00ff;
                border-right: none;
            }

            .input-group .form-control {
                border-left: none;
            }

            @media (max-width: 480px) {
                .register-card {
                    padding: 30px 20px;
                }

                .register-title {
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

        <!-- Register Container -->
        <div class="register-container">
            <div class="register-card">
                <!-- Header -->
                <div class="register-header">
                    <div class="register-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h1 class="register-title">REGISTER</h1>
                    <p class="register-subtitle">Buat akun baru Anda</p>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i> Nama Lengkap
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-id-card"></i>
                            </span>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Masukkan nama lengkap"
                                   value="{{ old('name') }}"
                                   required>
                        </div>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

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
                                   placeholder="nama@example.com"
                                   value="{{ old('email') }}"
                                   required>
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
                            <button class="input-group-text" type="button" onclick="togglePassword('password')">
                                <i id="toggleIcon1" class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            <i class="fas fa-lock"></i> Konfirmasi Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-key"></i>
                            </span>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control @error('password_confirmation') is-invalid @enderror"
                                   placeholder="••••••••"
                                   required>
                            <button class="input-group-text" type="button" onclick="togglePassword('password_confirmation')">
                                <i id="toggleIcon2" class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Register Button -->
                    <button type="submit" class="register-btn">
                        <i class="fas fa-user-plus"></i> REGISTER
                    </button>

                    <!-- Login Link -->
                    <div class="login-link">
                        Sudah punya akun? <a href="{{ route('login') }}">Login di Sini</a>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function togglePassword(fieldId) {
                const passwordInput = document.getElementById(fieldId);
                const iconId = fieldId === 'password' ? 'toggleIcon1' : 'toggleIcon2';
                const toggleIcon = document.getElementById(iconId);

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
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

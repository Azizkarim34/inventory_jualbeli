<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Inventory JualBeli - Sistem Manajemen Inventory Modern</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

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

            /* Animated background particles */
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
                opacity: 0.3;
                animation: float 20s infinite;
            }

            @keyframes float {
                0%, 100% { transform: translate(0, 0); }
                25% { transform: translate(100px, -100px); }
                50% { transform: translate(50px, 100px); }
                75% { transform: translate(-100px, 50px); }
            }

            .content {
                position: relative;
                z-index: 2;
                text-align: center;
                width: 100%;
            }

            .logo-container {
                margin-bottom: 40px;
                animation: fadeInDown 1s ease-out;
            }

            .logo-icon {
                font-size: 80px;
                background: linear-gradient(135deg, #00ffff, #ff00ff);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                filter: drop-shadow(0 0 20px rgba(0, 255, 255, 0.5));
                animation: pulse-glow 2s ease-in-out infinite;
            }

            @keyframes pulse-glow {
                0%, 100% { filter: drop-shadow(0 0 20px rgba(0, 255, 255, 0.5)); }
                50% { filter: drop-shadow(0 0 40px rgba(255, 0, 255, 0.8)); }
            }

            .title {
                font-size: 3.5rem;
                font-weight: 900;
                margin-bottom: 15px;
                background: linear-gradient(135deg, #00ffff, #ff00ff, #00ffff);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                text-shadow: 0 0 30px rgba(0, 255, 255, 0.3);
                animation: fadeInDown 1.2s ease-out;
                letter-spacing: 2px;
            }

            .subtitle {
                font-size: 1.3rem;
                color: #00ffff;
                margin-bottom: 50px;
                font-weight: 300;
                animation: fadeInUp 1.2s ease-out;
                text-shadow: 0 0 10px rgba(0, 255, 255, 0.3);
            }

            .role-container {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 40px;
                max-width: 900px;
                margin: 0 auto;
                margin-bottom: 40px;
                animation: fadeInUp 1.4s ease-out;
            }

            .role-card {
                position: relative;
                padding: 40px 30px;
                border-radius: 20px;
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(10px);
                border: 2px solid transparent;
                cursor: pointer;
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                overflow: hidden;
                transform: scale(1);
            }

            .role-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(0, 255, 255, 0.3), transparent);
                transition: left 0.5s;
            }

            .role-card:hover::before {
                left: 100%;
            }

            /* User Card */
            .user-card {
                border-color: #00ffff;
                box-shadow: 0 0 20px rgba(0, 255, 255, 0.3), inset 0 0 20px rgba(0, 255, 255, 0.1);
            }

            .user-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 0 40px rgba(0, 255, 255, 0.6), inset 0 0 30px rgba(0, 255, 255, 0.2);
                border-color: #00ffff;
            }

            /* Admin Card */
            .admin-card {
                border-color: #ff00ff;
                box-shadow: 0 0 20px rgba(255, 0, 255, 0.3), inset 0 0 20px rgba(255, 0, 255, 0.1);
            }

            .admin-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 0 40px rgba(255, 0, 255, 0.6), inset 0 0 30px rgba(255, 0, 255, 0.2);
                border-color: #ff00ff;
            }

            .role-icon {
                font-size: 70px;
                margin-bottom: 20px;
                display: block;
            }

            .user-card .role-icon {
                color: #00ffff;
                filter: drop-shadow(0 0 15px rgba(0, 255, 255, 0.5));
            }

            .admin-card .role-icon {
                color: #ff00ff;
                filter: drop-shadow(0 0 15px rgba(255, 0, 255, 0.5));
            }

            .role-title {
                font-size: 1.8rem;
                font-weight: 700;
                margin-bottom: 15px;
                letter-spacing: 1px;
            }

            .user-card .role-title {
                color: #00ffff;
                text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
            }

            .admin-card .role-title {
                color: #ff00ff;
                text-shadow: 0 0 10px rgba(255, 0, 255, 0.5);
            }

            .role-description {
                color: #e0e0e0;
                font-size: 0.95rem;
                margin-bottom: 30px;
                font-weight: 300;
                line-height: 1.6;
            }

            .login-btn {
                padding: 12px 40px;
                font-size: 1rem;
                font-weight: 600;
                border: 2px solid;
                border-radius: 50px;
                background: transparent;
                transition: all 0.3s ease;
                cursor: pointer;
                text-decoration: none;
                display: inline-block;
                letter-spacing: 1px;
                position: relative;
                overflow: hidden;
            }

            .user-btn {
                color: #00ffff;
                border-color: #00ffff;
                box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
            }

            .user-btn:hover {
                color: #0f0c29;
                background: #00ffff;
                box-shadow: 0 0 30px rgba(0, 255, 255, 0.6);
            }

            .admin-btn {
                color: #ff00ff;
                border-color: #ff00ff;
                box-shadow: 0 0 15px rgba(255, 0, 255, 0.3);
            }

            .admin-btn:hover {
                color: #0f0c29;
                background: #ff00ff;
                box-shadow: 0 0 30px rgba(255, 0, 255, 0.6);
            }

            .features {
                display: flex;
                justify-content: center;
                gap: 50px;
                margin-top: 50px;
                flex-wrap: wrap;
                animation: fadeInUp 1.6s ease-out;
            }

            .feature-item {
                text-align: center;
                color: #e0e0e0;
                font-size: 0.9rem;
            }

            .feature-icon {
                font-size: 2rem;
                margin-bottom: 10px;
                background: linear-gradient(135deg, #00ffff, #ff00ff);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            @keyframes fadeInDown {
                from {
                    opacity: 0;
                    transform: translateY(-30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Responsive */
            @media (max-width: 768px) {
                .title {
                    font-size: 2.5rem;
                }

                .subtitle {
                    font-size: 1rem;
                }

                .role-container {
                    grid-template-columns: 1fr;
                    gap: 30px;
                }

                .features {
                    gap: 30px;
                }

                .feature-item {
                    flex: 0 0 calc(50% - 15px);
                }
            }
        </style>
    </head>
    <body>
        <!-- Particle Background -->
        <div class="particles">
            <div class="particle" style="width: 100px; height: 100px; left: 10%; top: 20%; animation-delay: 0s;"></div>
            <div class="particle" style="width: 150px; height: 150px; right: 15%; top: 50%; animation-delay: 2s;"></div>
            <div class="particle" style="width: 80px; height: 80px; left: 50%; bottom: 20%; animation-delay: 4s;"></div>
            <div class="particle" style="width: 120px; height: 120px; right: 10%; bottom: 30%; animation-delay: 6s;"></div>
        </div>

        <!-- Main Content -->
        <div class="content">
            <!-- Logo & Title -->
            <div class="logo-container">
                <div class="logo-icon">
                    <i class="fas fa-boxes"></i>
                </div>
            </div>

            <h1 class="title">INVENTORY JUALBELI</h1>
            <p class="subtitle">Sistem Manajemen Inventory Modern & Profesional</p>

            <!-- Role Selection -->
            <div class="role-container">
                <!-- User Card -->
                <div class="role-card user-card">
                    <span class="role-icon">
                        <i class="fas fa-user"></i>
                    </span>
                    <h2 class="role-title">USER</h2>
                    <p class="role-description">
                        Kelola pembelian, lihat riwayat transaksi, dan pantau daftar barang dengan mudah
                    </p>
                    @auth
                        <a href="{{ route('dashboard') }}" class="login-btn user-btn">
                            <i class="fas fa-arrow-right"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="login-btn user-btn">
                            <i class="fas fa-sign-in-alt"></i> Login User
                        </a>
                    @endauth
                </div>

                <!-- Admin Card -->
                <div class="role-card admin-card">
                    <span class="role-icon">
                        <i class="fas fa-shield-alt"></i>
                    </span>
                    <h2 class="role-title">ADMIN</h2>
                    <p class="role-description">
                        Kelola produk, stok masuk/keluar, dan lihat laporan penjualan lengkap
                    </p>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('dashboard') }}" class="login-btn admin-btn">
                                <i class="fas fa-arrow-right"></i> Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('logout') }}" class="login-btn admin-btn" onclick="event.preventDefault(); document.getElementById('logout-form-welcome').submit();">
                                <i class="fas fa-sign-out-alt"></i> Logout & Login Admin
                            </a>
                            <form id="logout-form-welcome" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="login-btn admin-btn">
                            <i class="fas fa-sign-in-alt"></i> Login Admin
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Features -->
            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div>Cepat & Responsif</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div>Aman & Terpercaya</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div>Laporan Lengkap</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div>Mobile Friendly</div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

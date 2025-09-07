<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ahmad-SHD - Toko Online Profesional</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .hero-section {
            padding: 100px 0;
            color: white;
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
            transition: transform 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .btn-custom {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            color: white;
        }
        .logo {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: rgba(0,0,0,0.1); backdrop-filter: blur(10px);">
        <div class="container">
            <a class="navbar-brand logo" href="#">Ahmad-SHD</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/products">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-custom ms-2" href="/login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-2" href="/register">Daftar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Selamat Datang di Ahmad-SHD</h1>
                    <p class="lead mb-4">Toko online profesional dengan sistem manajemen inventori yang canggih dan mudah digunakan.</p>
                    <div class="d-flex gap-3">
                        <a href="/products" class="btn btn-custom btn-lg">
                            <i class="fas fa-shopping-cart me-2"></i>Lihat Produk
                        </a>
                        <a href="/" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-cog me-2"></i>Admin Panel
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-store fa-10x opacity-75"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="feature-card text-center">
                        <i class="fas fa-box fa-3x mb-3 text-warning"></i>
                        <h4>Manajemen Produk</h4>
                        <p>Kelola produk dengan mudah, termasuk kategori, stok, dan harga dengan sistem yang intuitif.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card text-center">
                        <i class="fas fa-chart-bar fa-3x mb-3 text-success"></i>
                        <h4>Laporan Lengkap</h4>
                        <p>Dapatkan insight bisnis dengan laporan penjualan dan statistik yang detail dan real-time.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-card text-center">
                        <i class="fas fa-mobile-alt fa-3x mb-3 text-info"></i>
                        <h4>Responsive Design</h4>
                        <p>Akses sistem dari mana saja dengan desain yang responsif dan user-friendly di semua perangkat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-5 fw-bold mb-4 text-white">Tentang Ahmad-SHD</h2>
                    <p class="lead text-white-50">
                        Ahmad-SHD adalah sistem manajemen toko online yang dibangun dengan teknologi modern Laravel. 
                        Kami menyediakan solusi lengkap untuk mengelola inventori, penjualan, dan laporan bisnis Anda.
                    </p>
                    <div class="row mt-5">
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="fas fa-users fa-2x text-warning mb-3"></i>
                                <h5 class="text-white">User Friendly</h5>
                                <p class="text-white-50">Interface yang mudah digunakan</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="fas fa-shield-alt fa-2x text-success mb-3"></i>
                                <h5 class="text-white">Aman & Terpercaya</h5>
                                <p class="text-white-50">Keamanan data terjamin</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <i class="fas fa-rocket fa-2x text-info mb-3"></i>
                                <h5 class="text-white">Cepat & Efisien</h5>
                                <p class="text-white-50">Performance yang optimal</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 text-center text-white-50">
        <div class="container">
            <p>&copy; {{ date('Y') }} Ahmad-SHD. Toko Online Profesional. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

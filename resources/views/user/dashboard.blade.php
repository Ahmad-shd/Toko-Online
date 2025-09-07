@extends('layouts.user')

@section('title', 'Dashboard - Ahmad-SHD')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center">
                <h1 class="display-4 fw-bold mb-3">Selamat Datang di Ahmad-SHD</h1>
                <p class="lead text-muted">Temukan produk terbaik dengan kualitas terjamin</p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-5">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card text-center h-100 border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-box fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold">{{ $totalProducts }}</h3>
                    <p class="text-muted mb-0">Total Produk</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card text-center h-100 border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-tags fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold">{{ $totalCategories }}</h3>
                    <p class="text-muted mb-0">Kategori</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card text-center h-100 border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                    <h3 class="fw-bold">4.8</h3>
                    <p class="text-muted mb-0">Rating</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card text-center h-100 border-0 shadow-sm">
                <div class="card-body">
                    <i class="fas fa-shipping-fast fa-3x text-info mb-3"></i>
                    <h3 class="fw-bold">24/7</h3>
                    <p class="text-muted mb-0">Layanan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Produk Unggulan</h2>
                <a href="{{ route('user.products') }}" class="btn btn-outline-primary">
                    Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($featuredProducts as $product)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card product-card h-100">
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                    <i class="fas fa-box fa-4x text-muted"></i>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($product->description, 100) }}</p>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-primary">{{ $product->category->name }}</span>
                        <span class="badge bg-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}">
                            Stok: {{ $product->stock }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="text-primary mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</h4>
                        <a href="{{ route('user.product.detail', $product) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-1"></i>Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-box fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Belum ada produk</h4>
                <p class="text-muted">Produk akan segera ditambahkan</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Features Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h2 class="fw-bold text-center mb-5">Mengapa Memilih Ahmad-SHD?</h2>
        </div>
        <div class="col-md-4 mb-4">
            <div class="text-center">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fas fa-shipping-fast fa-2x"></i>
                </div>
                <h5>Pengiriman Cepat</h5>
                <p class="text-muted">Pengiriman ke seluruh Indonesia dengan layanan terbaik</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="text-center">
                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fas fa-shield-alt fa-2x"></i>
                </div>
                <h5>Produk Asli</h5>
                <p class="text-muted">Semua produk dijamin asli dan berkualitas tinggi</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="text-center">
                <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fas fa-headset fa-2x"></i>
                </div>
                <h5>Customer Service</h5>
                <p class="text-muted">Layanan pelanggan 24/7 siap membantu Anda</p>
            </div>
        </div>
    </div>
</div>
@endsection

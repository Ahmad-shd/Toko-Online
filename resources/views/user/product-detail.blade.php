@extends('layouts.user')

@section('title', $product->name . ' - Ahmad-SHD')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.products') }}">Produk</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Image -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-5">
                    <i class="fas fa-box fa-10x text-muted"></i>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h1 class="fw-bold mb-3">{{ $product->name }}</h1>
                    
                    <div class="mb-3">
                        <span class="badge bg-primary fs-6">{{ $product->category->name }}</span>
                        <span class="badge bg-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }} fs-6 ms-2">
                            Stok: {{ $product->stock }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold">Deskripsi Produk</h5>
                        <p class="text-muted">{{ $product->description }}</p>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold">Informasi Produk</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>SKU:</strong></td>
                                <td>{{ $product->sku }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kategori:</strong></td>
                                <td>{{ $product->category->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Stok:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}">
                                        {{ $product->stock }} unit
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Harga:</strong></td>
                                <td class="text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="d-grid gap-2">
                        @if($product->stock > 0)
                            <button class="btn btn-primary btn-lg" disabled>
                                <i class="fas fa-shopping-cart me-2"></i>Beli Sekarang
                            </button>
                        @else
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="fas fa-times me-2"></i>Stok Habis
                            </button>
                        @endif
                        <a href="{{ route('user.products') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="fw-bold mb-4">Produk Terkait</h3>
        </div>
        @foreach($relatedProducts as $relatedProduct)
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card product-card h-100">
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                    <i class="fas fa-box fa-3x text-muted"></i>
                </div>
                <div class="card-body">
                    <h6 class="card-title">{{ $relatedProduct->name }}</h6>
                    <p class="card-text text-muted small">{{ Str::limit($relatedProduct->description, 60) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-primary fw-bold">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</span>
                        <a href="{{ route('user.product.detail', $relatedProduct) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

@extends('layouts.user')

@section('title', 'Produk - Ahmad-SHD')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">Semua Produk</h1>
            <p class="text-muted">Temukan produk terbaik sesuai kebutuhan Anda</p>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Categories -->
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Kategori</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('user.products') }}" class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                            <i class="fas fa-th-large me-2"></i>Semua Produk
                        </a>
                        @foreach($categories as $category)
                        <a href="{{ route('user.products', ['category' => $category->id]) }}" 
                           class="list-group-item list-group-item-action {{ request('category') == $category->id ? 'active' : '' }}">
                            <i class="fas fa-folder me-2"></i>{{ $category->name }}
                            <span class="badge bg-secondary float-end">{{ $category->products_count }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            @if($products->count() > 0)
                <div class="row">
                    @foreach($products as $product)
                    <div class="col-md-6 col-xl-4 mb-4">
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
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Tidak ada produk</h4>
                    <p class="text-muted">Produk akan segera ditambahkan</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', $product->name . ' - Inventory JualBeli')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-4">
                <i class="fas fa-box text-primary"></i> {{ $product->name }}
            </h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Informasi Produk</h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Nama Produk</p>
                            <h6 class="mb-3">{{ $product->name }}</h6>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Kategori</p>
                            <h6 class="mb-3"><span class="badge bg-info">{{ $product->category }}</span></h6>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Harga per Unit</p>
                            <h5 class="text-success mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h5>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Stok Tersedia</p>
                            <h5 class="mb-3">
                                <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}">
                                    {{ $product->stock }} Unit
                                </span>
                            </h5>
                        </div>
                    </div>

                    @if($product->description)
                        <div class="mb-3">
                            <p class="text-muted mb-1">Deskripsi</p>
                            <p class="mb-0">{{ $product->description }}</p>
                        </div>
                    @endif
                </div>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="card shadow">
                    <div class="card-header bg-warning">
                        <h6 class="mb-0 text-dark"><i class="fas fa-tools"></i> Menu Admin</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Produk
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fas fa-trash"></i> Hapus Produk
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-3 border-info">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Ringkasan</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>ID Produk:</strong><br>
                        <code>#{{ $product->id }}</code>
                    </p>
                    <p class="mb-2">
                        <strong>Status Stok:</strong><br>
                        @if($product->stock > 10)
                            <span class="badge bg-success">Stok Banyak</span>
                        @elseif($product->stock > 0)
                            <span class="badge bg-warning">Stok Terbatas</span>
                        @else
                            <span class="badge bg-danger">Stok Habis</span>
                        @endif
                    </p>
                    <p class="mb-0">
                        <strong>Nilai Stok:</strong><br>
                        <span class="text-success">Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}</span>
                    </p>
                </div>
            </div>

            <div class="card shadow border-secondary">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="fas fa-calendar"></i> Timeline</h6>
                </div>
                <div class="card-body small">
                    <p class="text-muted mb-2">
                        <strong>Ditambahkan:</strong><br>
                        {{ $product->created_at->format('d/m/Y H:i') }}<br>
                        <small class="text-muted">{{ $product->created_at->diffForHumans() }}</small>
                    </p>
                    <p class="text-muted mb-0">
                        <strong>Diperbarui:</strong><br>
                        {{ $product->updated_at->format('d/m/Y H:i') }}<br>
                        <small class="text-muted">{{ $product->updated_at->diffForHumans() }}</small>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

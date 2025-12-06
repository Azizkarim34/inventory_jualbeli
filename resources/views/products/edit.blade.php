@extends('layouts.app')

@section('title', 'Edit Produk - Inventory JualBeli')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-4">
                <i class="fas fa-edit text-warning"></i> Edit Produk: {{ $product->name }}
            </h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('products.update', $product) }}" method="POST" id="productForm">
                        @csrf
                        @method('PUT')

                        <!-- Nama Produk -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <strong>Nama Produk</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $product->name) }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <strong>Deskripsi</strong>
                            </label>
                            <textarea name="description"
                                      id="description"
                                      class="form-control @error('description') is-invalid @enderror"
                                      rows="3">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div class="mb-3">
                            <label for="category" class="form-label">
                                <strong>Kategori</strong>
                                <span class="text-danger">*</span>
                            </label>
                            <select name="category"
                                    id="category"
                                    class="form-control @error('category') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Makanan" {{ old('category', $product->category) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                <option value="Minuman" {{ old('category', $product->category) == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                <option value="Snack" {{ old('category', $product->category) == 'Snack' ? 'selected' : '' }}>Snack</option>
                                <option value="Barang Elektronik" {{ old('category', $product->category) == 'Barang Elektronik' ? 'selected' : '' }}>Barang Elektronik</option>
                                <option value="Pakaian" {{ old('category', $product->category) == 'Pakaian' ? 'selected' : '' }}>Pakaian</option>
                                <option value="Lainnya" {{ old('category', $product->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Harga -->
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">
                                    <strong>Harga (Rp)</strong>
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number"
                                           name="price"
                                           id="price"
                                           class="form-control @error('price') is-invalid @enderror"
                                           step="0.01"
                                           min="0"
                                           value="{{ old('price', $product->price) }}"
                                           required>
                                    @error('price')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Stok -->
                            <div class="col-md-6 mb-3">
                                <label for="stock" class="form-label">
                                    <strong>Stok</strong>
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number"
                                           name="stock"
                                           id="stock"
                                           class="form-control @error('stock') is-invalid @enderror"
                                           min="0"
                                           value="{{ old('stock', $product->stock) }}"
                                           required>
                                    <span class="input-group-text">Unit</span>
                                    @error('stock')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="alert alert-info mt-3 mb-3">
                            <small>
                                <strong>Dibuat:</strong> {{ $product->created_at->format('d/m/Y H:i') }} |
                                <strong>Diperbarui:</strong> {{ $product->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Update Produk
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Stok -->
        <div class="col-md-4">
            <div class="card shadow mb-3 border-primary">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-box"></i> Info Stok</h6>
                </div>
                <div class="card-body">
                    <p class="mb-1">
                        <strong>Stok Saat Ini:</strong>
                        <span class="badge bg-{{ $product->stock < 10 ? 'warning' : 'success' }}">{{ $product->stock }} Unit</span>
                    </p>
                    <p class="mb-1">
                        <strong>Harga:</strong>
                        <span class="text-success">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </p>
                    <p class="mb-0">
                        <strong>Kategori:</strong>
                        <span class="badge bg-info">{{ $product->category }}</span>
                    </p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-history"></i> Aktivitas</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-2">Produk ini telah ada di sistem:</p>
                    <p class="small">
                        <strong>Sejak:</strong><br>
                        {{ $product->created_at->diffForHumans() }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

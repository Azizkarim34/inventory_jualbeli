@extends('layouts.app')

@section('title', 'Tambah Produk - Inventory JualBeli')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-4">
                <i class="fas fa-plus-circle text-success"></i> Tambah Produk Baru
            </h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('products.store') }}" method="POST" id="productForm">
                        @csrf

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
                                   placeholder="Contoh: Nasi Goreng, Kopi, dll"
                                   value="{{ old('name') }}"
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
                                      rows="3"
                                      placeholder="Deskripsi produk (opsional)">{{ old('description') }}</textarea>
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
                                <option value="Makanan" {{ old('category') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                <option value="Minuman" {{ old('category') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                <option value="Snack" {{ old('category') == 'Snack' ? 'selected' : '' }}>Snack</option>
                                <option value="Barang Elektronik" {{ old('category') == 'Barang Elektronik' ? 'selected' : '' }}>Barang Elektronik</option>
                                <option value="Pakaian" {{ old('category') == 'Pakaian' ? 'selected' : '' }}>Pakaian</option>
                                <option value="Lainnya" {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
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
                                           placeholder="0"
                                           step="0.01"
                                           min="0"
                                           value="{{ old('price') }}"
                                           required>
                                    @error('price')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted">Harga jual produk per unit</small>
                            </div>

                            <!-- Stok Awal -->
                            <div class="col-md-6 mb-3">
                                <label for="stock" class="form-label">
                                    <strong>Stok Awal</strong>
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number"
                                           name="stock"
                                           id="stock"
                                           class="form-control @error('stock') is-invalid @enderror"
                                           placeholder="0"
                                           min="0"
                                           value="{{ old('stock') }}"
                                           required>
                                    <span class="input-group-text">Unit</span>
                                    @error('stock')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <small class="text-muted">Jumlah stok saat produk ditambahkan</small>
                            </div>
                        </div>

                        <!-- Preview Info -->
                        <div class="card bg-light mt-4 mb-4">
                            <div class="card-body">
                                <h6 class="card-title">Preview Produk</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Nama:</strong> <span id="previewName" class="text-muted">-</span></p>
                                        <p class="mb-1"><strong>Kategori:</strong> <span id="previewCategory" class="text-muted">-</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Harga:</strong> <span id="previewPrice" class="text-muted">-</span></p>
                                        <p class="mb-1"><strong>Stok:</strong> <span id="previewStock" class="text-muted">-</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Simpan Produk
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Informasi Tambahan -->
        <div class="col-md-4">
            <div class="card shadow mb-3">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small">
                        <strong>Catatan:</strong>
                    </p>
                    <ul class="text-muted small">
                        <li>Isi semua field yang bertanda (*)</li>
                        <li>Harga harus berupa angka positif</li>
                        <li>Stok minimal adalah 0 unit</li>
                        <li>Kategori membantu mengorganisir produk</li>
                        <li>Deskripsi bersifat opsional</li>
                    </ul>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-list"></i> Daftar Kategori</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled text-muted small">
                        <li><span class="badge bg-secondary">Makanan</span></li>
                        <li><span class="badge bg-secondary">Minuman</span></li>
                        <li><span class="badge bg-secondary">Snack</span></li>
                        <li><span class="badge bg-secondary">Barang Elektronik</span></li>
                        <li><span class="badge bg-secondary">Pakaian</span></li>
                        <li><span class="badge bg-secondary">Lainnya</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Preview real-time
    document.getElementById('name').addEventListener('input', function() {
        document.getElementById('previewName').textContent = this.value || '-';
    });

    document.getElementById('category').addEventListener('change', function() {
        document.getElementById('previewCategory').textContent = this.value || '-';
    });

    document.getElementById('price').addEventListener('input', function() {
        const price = this.value ? 'Rp ' + parseInt(this.value).toLocaleString('id-ID') : '-';
        document.getElementById('previewPrice').textContent = price;
    });

    document.getElementById('stock').addEventListener('input', function() {
        const stock = this.value ? this.value + ' Unit' : '-';
        document.getElementById('previewStock').textContent = stock;
    });

    // Form validation
    document.getElementById('productForm').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const price = document.getElementById('price').value;
        const stock = document.getElementById('stock').value;
        const category = document.getElementById('category').value;

        if (!name || !price || !stock || !category) {
            e.preventDefault();
            alert('Mohon isi semua field yang diperlukan!');
        }
    });
</script>

<style>
    .form-label {
        margin-bottom: 0.5rem;
    }
    .input-group-text {
        background-color: #f8f9fa;
    }
    .card {
        border-radius: 8px;
    }
</style>
@endsection

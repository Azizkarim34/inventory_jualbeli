@extends('layouts.app')

@section('title', 'Tambah Stok Keluar - Inventory JualBeli')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-arrow-up text-danger"></i> Tambah Stok Keluar</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('stock-out.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="product_id" class="form-label"><strong>Pilih Produk</strong> <span class="text-danger">*</span></label>
                            <select name="product_id" id="product_id" class="form-control @error('product_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} (Stok: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label"><strong>Jumlah Keluar</strong> <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" min="1" value="{{ old('quantity') }}" required>
                                <span class="input-group-text">Unit</span>
                            </div>
                            @error('quantity') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="reason" class="form-label"><strong>Alasan Keluar</strong> <span class="text-danger">*</span></label>
                            <select name="reason" id="reason" class="form-control @error('reason') is-invalid @enderror" required>
                                <option value="">-- Pilih Alasan --</option>
                                <option value="Rusak" {{ old('reason') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                <option value="Kadaluarsa" {{ old('reason') == 'Kadaluarsa' ? 'selected' : '' }}>Kadaluarsa</option>
                                <option value="Return" {{ old('reason') == 'Return' ? 'selected' : '' }}>Return</option>
                                <option value="Inventaris" {{ old('reason') == 'Inventaris' ? 'selected' : '' }}>Inventaris</option>
                                <option value="Lainnya" {{ old('reason') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('reason') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="{{ route('stock-out.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

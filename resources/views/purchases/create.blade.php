@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Beli Barang</h2>

    <form action="{{ route('purchases.store') }}" method="POST" class="mt-4">
        @csrf
        <div id="items-container">
            <div class="item-row mb-3 p-3 border">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label>Produk</label>
                        <select name="items[0][product_id]" class="form-control product-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                                    {{ $product->name }} (Stok: {{ $product->stock }}) - Rp {{ number_format($product->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label>Jumlah</label>
                        <input type="number" name="items[0][quantity]" class="form-control quantity" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger mt-4" onclick="removeItem(this)">Hapus</button>
                    </div>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-secondary mb-3" onclick="addItem()">+ Tambah Item</button>
        <button type="submit" class="btn btn-success">Proses Pembelian</button>
    </form>
</div>

<script>
let itemCount = 1;

function addItem() {
    const container = document.getElementById('items-container');
    const html = `
        <div class="item-row mb-3 p-3 border">
            <div class="row">
                <div class="col-md-6 mb-2">
                    <label>Produk</label>
                    <select name="items[${itemCount}][product_id]" class="form-control product-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                                {{ $product->name }} (Stok: {{ $product->stock }}) - Rp {{ number_format($product->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-2">
                    <label>Jumlah</label>
                    <input type="number" name="items[${itemCount}][quantity]" class="form-control quantity" min="1" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger mt-4" onclick="removeItem(this)">Hapus</button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    itemCount++;
}

function removeItem(btn) {
    btn.closest('.item-row').remove();
}
</script>
@endsection

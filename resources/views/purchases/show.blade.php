@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Pembelian #{{ $purchase->id }}</h2>
    <p><strong>Tanggal:</strong> {{ $purchase->created_at->format('d/m/Y H:i:s') }}</p>
    <p><strong>Status:</strong> <span class="badge bg-success">{{ $purchase->status }}</span></p>

    <h4 class="mt-4">Item Pembelian</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchase->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4 class="text-end">Total: <strong>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</strong></h4>

    <a href="{{ route('purchases.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection

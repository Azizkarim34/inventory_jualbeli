@extends('layouts.app')

@section('title', 'Detail Laporan - Inventory JualBeli')

@section('content')
<div class="container">
    <h2 class="mb-4">Detail Penjualan #{{ $purchase->id }}</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">Informasi Penjualan</h5>
                    <p><strong>Pembeli:</strong> {{ $purchase->user->name }}</p>
                    <p><strong>Tanggal:</strong> {{ $purchase->created_at->format('d/m/Y H:i:s') }}</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">{{ $purchase->status }}</span></p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">Detail Item</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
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
                </div>
                <div class="card-footer text-end">
                    <h5>Total: <strong>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</strong></h5>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('reports.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection

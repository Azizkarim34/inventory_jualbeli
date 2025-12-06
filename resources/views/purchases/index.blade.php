@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Riwayat Pembelian</h2>
    <a href="{{ route('purchases.create') }}" class="btn btn-primary mb-3">+ Beli Barang</a>

    @if($purchases->isEmpty())
        <p>Belum ada riwayat pembelian</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchases as $purchase)
                    <tr>
                        <td>#{{ $purchase->id }}</td>
                        <td>{{ $purchase->created_at->format('d/m/Y H:i') }}</td>
                        <td>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-success">{{ $purchase->status }}</span></td>
                        <td><a href="{{ route('purchases.show', $purchase) }}" class="btn btn-sm btn-info">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $purchases->links() }}
    @endif
</div>
@endsection

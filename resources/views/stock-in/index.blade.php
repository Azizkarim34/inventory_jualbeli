@extends('layouts.app')

@section('title', 'Stok Masuk - Inventory JualBeli')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-arrow-down text-success"></i> Stok Masuk</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('stock-in.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Tambah Stok Masuk
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Admin</th>
                        <th>Tanggal</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockIns as $stockIn)
                        <tr>
                            <td>#{{ $stockIn->id }}</td>
                            <td>
                                <strong>{{ $stockIn->product->name }}</strong><br>
                                <small class="text-muted">{{ $stockIn->product->category }}</small>
                            </td>
                            <td><span class="badge bg-success">+{{ $stockIn->quantity }}</span></td>
                            <td>{{ $stockIn->user->name }}</td>
                            <td>{{ $stockIn->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $stockIn->notes ?? '-' }}</td>
                            <td>
                                <a href="{{ route('stock-in.show', $stockIn) }}" class="btn btn-sm btn-info">Detail</a>
                                <form action="{{ route('stock-in.destroy', $stockIn) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada stok masuk</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $stockIns->links() }}
        </div>
    </div>
</div>
@endsection

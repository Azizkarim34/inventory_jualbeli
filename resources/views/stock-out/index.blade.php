@extends('layouts.app')

@section('title', 'Stok Keluar - Inventory JualBeli')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-arrow-up text-danger"></i> Stok Keluar</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('stock-out.create') }}" class="btn btn-danger">
                <i class="fas fa-plus"></i> Tambah Stok Keluar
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
                        <th>Alasan</th>
                        <th>Admin</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockOuts as $stockOut)
                        <tr>
                            <td>#{{ $stockOut->id }}</td>
                            <td>
                                <strong>{{ $stockOut->product->name }}</strong><br>
                                <small class="text-muted">{{ $stockOut->product->category }}</small>
                            </td>
                            <td><span class="badge bg-danger">-{{ $stockOut->quantity }}</span></td>
                            <td>{{ $stockOut->reason }}</td>
                            <td>{{ $stockOut->user->name }}</td>
                            <td>{{ $stockOut->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('stock-out.show', $stockOut) }}" class="btn btn-sm btn-info">Detail</a>
                                <form action="{{ route('stock-out.destroy', $stockOut) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada stok keluar</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $stockOuts->links() }}
        </div>
    </div>
</div>
@endsection

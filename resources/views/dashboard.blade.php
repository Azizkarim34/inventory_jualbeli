@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="mb-4">Dashboard Inventory</h1>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Produk</h5>
                    <h2>{{ $totalProducts }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Stok</h5>
                    <h2>{{ $totalStock }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Pembelian</h5>
                    <h2>{{ $totalPurchases }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Penjualan</h5>
                    <h2>Rp {{ number_format($totalSales, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Utama -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h4 class="mb-3">Menu Utama</h4>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Beli Barang -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-shopping-cart fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Beli Barang</h5>
                    <p class="card-text text-muted">Proses pembelian barang/makanan</p>
                    <a href="{{ route('purchases.create') }}" class="btn btn-primary w-100">Mulai Beli</a>
                </div>
            </div>
        </div>

        <!-- Riwayat Pembelian -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-history fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Riwayat Pembelian</h5>
                    <p class="card-text text-muted">Lihat riwayat pembelian Anda</p>
                    <a href="{{ route('purchases.index') }}" class="btn btn-warning w-100">Lihat Riwayat</a>
                </div>
            </div>
        </div>

        <!-- Daftar Barang -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-list fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Daftar Barang</h5>
                    <p class="card-text text-muted">Lihat semua daftar barang</p>
                    <a href="{{ route('products.index') }}" class="btn btn-info w-100">Lihat Daftar</a>
                </div>
            </div>
        </div>

        @if(auth()->user()->isAdmin())
        <!-- Tambah Barang (Admin Only) -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-plus-circle fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Tambah Barang</h5>
                    <p class="card-text text-muted">Tambah produk baru ke inventory</p>
                    <a href="{{ route('products.create') }}" class="btn btn-success w-100">Tambah</a>
                </div>
            </div>
        </div>
        @endif
    </div>

    @if(auth()->user()->isAdmin())
    <!-- Menu Admin -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h4 class="mb-3">Menu Admin</h4>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Stok Masuk -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm border-success">
                <div class="card-body text-center">
                    <i class="fas fa-arrow-down fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Stok Masuk</h5>
                    <p class="card-text text-muted">Tambah stok produk</p>
                    <a href="{{ route('stock-in.index') }}" class="btn btn-success w-100">Kelola Stok Masuk</a>
                </div>
            </div>
        </div>

        <!-- Stok Keluar -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm border-danger">
                <div class="card-body text-center">
                    <i class="fas fa-arrow-up fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Stok Keluar</h5>
                    <p class="card-text text-muted">Kurangi stok produk</p>
                    <a href="{{ route('stock-out.index') }}" class="btn btn-danger w-100">Kelola Stok Keluar</a>
                </div>
            </div>
        </div>

        <!-- Kelola Produk -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm border-primary">
                <div class="card-body text-center">
                    <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Kelola Produk</h5>
                    <p class="card-text text-muted">Edit atau hapus produk</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary w-100">Kelola</a>
                </div>
            </div>
        </div>

        <!-- Laporan -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card h-100 shadow-sm border-info">
                <div class="card-body text-center">
                    <i class="fas fa-chart-bar fa-3x text-info mb-3"></i>
                    <h5 class="card-title">Laporan</h5>
                    <p class="card-text text-muted">Lihat laporan penjualan</p>
                    <a href="{{ route('reports.index') }}" class="btn btn-info w-100">Lihat Laporan</a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Pembelian Terbaru -->
    <div class="row mt-5">
        <div class="col-md-12">
            <h4 class="mb-3">Pembelian Terbaru</h4>
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Pembeli</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPurchases as $purchase)
                                <tr>
                                    <td>#{{ $purchase->id }}</td>
                                    <td>{{ $purchase->user->name }}</td>
                                    <td>{{ $purchase->created_at->format('d/m/Y H:i') }}</td>
                                    <td><strong>Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</strong></td>
                                    <td><span class="badge bg-success">{{ $purchase->status }}</span></td>
                                    <td><a href="{{ route('purchases.show', $purchase) }}" class="btn btn-sm btn-info">Detail</a></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada pembelian</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Stok Rendah (Admin Only) -->
    @if(auth()->user()->isAdmin())
    <div class="row mt-4">
        <div class="col-md-12">
            <h4 class="mb-3">Produk Stok Rendah (< 10)</h4>
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Stok Saat Ini</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockProducts as $product)
                                <tr class="table-warning">
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->category }}</td>
                                    <td><strong>{{ $product->stock }}</strong></td>
                                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td>
                                        <a href="{{ route('stock-in.create', $product) }}" class="btn btn-sm btn-success">Tambah Stok</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Semua produk memiliki stok cukup</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .table-responsive {
        max-height: 400px;
        overflow-y: auto;
    }
</style>
@endsection

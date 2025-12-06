@extends('layouts.app')

@section('title', 'Detail Stok Masuk - Inventory JualBeli')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-arrow-down text-success"></i> Detail Stok Masuk #{{ $stockIn->id }}</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title mb-4">Informasi Stok Masuk</h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Produk</p>
                            <h6>{{ $stockIn->product->name }}</h6>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Kategori</p>
                            <h6><span class="badge bg-info">{{ $stockIn->product->category }}</span></h6>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Jumlah Masuk</p>
                            <h5><span class="badge bg-success">+{{ $stockIn->quantity }} Unit</span></h5>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Admin/Input</p>
                            <h6>{{ $stockIn->user->name }}</h6>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Tanggal</p>
                            <h6>{{ $stockIn->created_at->format('d/m/Y H:i:s') }}</h6>
                        </div>
                    </div>

                    @if($stockIn->notes)
                        <div class="mb-3">
                            <p class="text-muted mb-1">Catatan</p>
                            <p>{{ $stockIn->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <a href="{{ route('stock-in.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>
</div>
@endsection

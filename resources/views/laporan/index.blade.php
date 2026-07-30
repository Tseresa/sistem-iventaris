@extends('layouts.app')

@section('title', 'Laporan')

@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-3 text-center border-0 shadow-sm">
            <i class="bi bi-box-fill text-primary fs-2"></i>
            <h4 class="fw-bold mt-2">{{ $totalBarang }}</h4>
            <p class="text-muted mb-0">Total Jenis Barang</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center border-0 shadow-sm">
            <i class="bi bi-stack text-success fs-2"></i>
            <h4 class="fw-bold mt-2">{{ $totalStok }}</h4>
            <p class="text-muted mb-0">Total Stok</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center border-0 shadow-sm">
            <i class="bi bi-arrow-left-right text-warning fs-2"></i>
            <h4 class="fw-bold mt-2">{{ $totalTransaksi }}</h4>
            <p class="text-muted mb-0">Total Transaksi</p>
        </div>
    </div>
</div>

{{-- Laporan Stok --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">
            <i class="bi bi-box text-primary"></i> Laporan Stok Barang
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.stok.pdf') }}" class="btn btn-danger">
                <i class="bi bi-file-pdf"></i> Export PDF
            </a>
            <a href="{{ route('laporan.stok.excel') }}" class="btn btn-success">
                <i class="bi bi-file-excel"></i> Export Excel
            </a>
        </div>
    </div>
</div>

{{-- Laporan Transaksi --}}
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-3">
            <i class="bi bi-arrow-left-right text-primary"></i> Laporan Transaksi
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.transaksi.pdf') }}" class="btn btn-danger">
                <i class="bi bi-file-pdf"></i> Export PDF
            </a>
            <a href="{{ route('laporan.transaksi.excel') }}" class="btn btn-success">
                <i class="bi bi-file-excel"></i> Export Excel
            </a>
        </div>
    </div>
</div>

@endsection
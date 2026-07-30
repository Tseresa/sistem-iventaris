@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <i class="bi bi-tags-fill text-primary fs-2 mb-2"></i>
            <h3 class="fw-bold">{{ App\Models\kategori::count() }}</h3>
            <p class="text-muted mb-0">Total Kategori</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <i class="bi bi-truck text-success fs-2 mb-2"></i>
            <h3 class="fw-bold">{{ App\Models\supplier::count() }}</h3>
            <p class="text-muted mb-0">Total Supplier</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <i class="bi bi-box-fill text-warning fs-2 mb-2"></i>
            <h3 class="fw-bold">{{ App\Models\Barang::count() }}</h3>
            <p class="text-muted mb-0">Total Barang</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 text-center">
            <i class="bi bi-arrow-left-right text-danger fs-2 mb-2"></i>
            <h3 class="fw-bold">{{ App\Models\transaksi::count() }}</h3>
            <p class="text-muted mb-0">Total Transaksi</p>
        </div>
    </div>
</div>

{{-- Transaksi Terbaru --}}
<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-3">
            <i class="bi bi-clock-history text-primary"></i> Transaksi Terbaru
        </h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(App\Models\transaksi::with('barang')->latest()->take(5)->get() as $t)
                        <tr>
                            <td>{{ $t->tanggal }}</td>
                            <td>{{ $t->barang->nama }}</td>
                            <td>
                                <span class="badge {{ $t->tipe == 'masuk' ? 'badge-masuk' : 'badge-keluar' }} px-3 py-2">
                                    {{ ucfirst($t->tipe) }}
                                </span>
                            </td>
                            <td>{{ $t->jumlah }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
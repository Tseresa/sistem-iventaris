@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Transaksi</h5>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Supplier</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $t)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $t->tanggal }}</td>
                            <td>{{ $t->barang->nama }}</td>
                            <td>{{ $t->supplier->nama ?? '-' }}</td>
                            <td>
                                <span class="badge px-3 py-2
                                    {{ $t->tipe == 'masuk' ? 'badge-masuk' : 'badge-keluar' }}">
                                    <i class="bi bi-arrow-{{ $t->tipe == 'masuk' ? 'down' : 'up' }}-circle"></i>
                                    {{ ucfirst($t->tipe) }}
                                </span>
                            </td>
                            <td class="fw-bold">{{ $t->jumlah }}</td>
                            <td>{{ $t->keterangan ?? '-' }}</td>
                            <td>
                                <form method="POST" action="{{ route('transaksi.destroy', $t->id) }}"
                                      style="display:inline"
                                      onsubmit="return confirm('Yakin hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Belum ada transaksi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
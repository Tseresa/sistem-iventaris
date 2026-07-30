@extends('layouts.app')

@section('title', 'Barang')

@section('content')

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Barang</h5>
            <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($b->foto)
                                    <img src="{{ asset('storage/' . $b->foto) }}"
                                         width="50" height="50"
                                         style="object-fit:cover; border-radius:8px">
                                @else
                                    <div class="bg-light d-flex align-items-center
                                                justify-content-center rounded"
                                         style="width:50px; height:50px">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td><code>{{ $b->kode_barang }}</code></td>
                            <td>{{ $b->nama }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $b->kategori->nama }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold {{ $b->stok <= 5 ? 'text-danger' : 'text-success' }}">
                                    {{ $b->stok }}
                                </span>
                            </td>
                            <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('barang.edit', $b->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('barang.destroy', $b->id) }}"
                                      style="display:inline"
                                      onsubmit="return confirm('Yakin hapus?')">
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
                                Belum ada barang
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
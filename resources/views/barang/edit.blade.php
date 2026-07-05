@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Edit Barang</h5>

        <form method="POST" action="{{ route('barang.update', $barang->id) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Barang</label>
                    <input type="text" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $barang->nama) }}">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kode Barang</label>
                    <input type="text" name="kode_barang"
                           class="form-control @error('kode_barang') is-invalid @enderror"
                           value="{{ old('kode_barang', $barang->kode_barang) }}">
                    @error('kode_barang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori_id" class="form-select">
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}"
                                {{ $barang->kategori_id == $k->id ? 'selected' : '' }}>
                                {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok"
                           class="form-control"
                           value="{{ old('stok', $barang->stok) }}" min="0">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="harga"
                               class="form-control"
                               value="{{ old('harga', $barang->harga) }}" min="0">
                    </div>
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Foto Barang</label>
                    @if($barang->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $barang->foto) }}"
                                 width="100" height="100"
                                 style="object-fit:cover; border-radius:8px">
                            <small class="text-muted ms-2">Foto saat ini</small>
                        </div>
                    @endif
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
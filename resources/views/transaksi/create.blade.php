@extends('layouts.app')
@section('title', 'Tambah Transaksi')
@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Tambah Transaksi</h5>

        <form method="POST" action="{{ route('transaksi.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Barang</label>
                    <select name="barang_id"
                            class="form-select @error('barang_id') is-invalid @enderror">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barang as $b)
                            <option value="{{ $b->id }}"
                                {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->nama }} (Stok: {{ $b->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('barang_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Supplier</label>
                    <select name="supplier_id" class="form-select">
                        <option value="">-- Pilih Supplier (Opsional) --</option>
                        @foreach($supplier as $s)
                            <option value="{{ $s->id }}"
                                {{ old('supplier_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tipe Transaksi</label>
                    <select name="tipe"
                            class="form-select @error('tipe') is-invalid @enderror">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="masuk" {{ old('tipe') == 'masuk' ? 'selected' : '' }}>
                            ↓ Barang Masuk
                        </option>
                        <option value="keluar" {{ old('tipe') == 'keluar' ? 'selected' : '' }}>
                            ↑ Barang Keluar
                        </option>
                    </select>
                    @error('tipe')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Jumlah</label>
                    <input type="number" name="jumlah"
                           class="form-control @error('jumlah') is-invalid @enderror"
                           value="{{ old('jumlah') }}" min="1">
                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal</label>
                    <input type="date" name="tanggal"
                           class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', date('Y-m-d')) }}">
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <textarea name="keterangan" rows="3"
                              class="form-control"
                              placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
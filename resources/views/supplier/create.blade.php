@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Tambah Supplier</h5>

        <form method="POST" action="{{ route('supplier.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Supplier</label>
                <input type="text" name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Telepon</label>
                <input type="text" name="telepon"
                       class="form-control"
                       value="{{ old('telepon') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" rows="3"
                          class="form-control">{{ old('alamat') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
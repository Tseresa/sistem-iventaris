@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')

<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Edit Supplier</h5>

        <form method="POST" action="{{ route('supplier.update', $supplier->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Supplier</label>
                <input type="text" name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $supplier->nama) }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Telepon</label>
                <input type="text" name="telepon"
                       class="form-control"
                       value="{{ old('telepon', $supplier->telepon) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" rows="3"
                          class="form-control">{{ old('alamat', $supplier->alamat) }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
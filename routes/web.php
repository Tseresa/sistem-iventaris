<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\barangController;
use App\Http\Controllers\supplierController;
use App\Http\Controllers\kategoriController;
use App\Http\Controllers\transaksiController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if(auth()->check()){
        return redirect('dashboard');
    }
    return redirect('/login');
    
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // 
    Route::get('/barang',[barangController::class, 'index'])->name('barang.index');
    Route::get('/barang/create',[barangController::class, 'create'])->name('barang.create');
    Route::post('/barang',[barangController::class, 'store'])->name('barang.store');
    Route::get('/barang/{id}/edit',[barangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{id}',[barangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{id}',[barangController::class, 'destroy'])->name('barang.destroy');
    // 
    Route::get('/supplier',[supplierController::class, 'index'])->name('supplier.index');
    Route::get('/supplier/create',[supplierController::class, 'create'])->name('supplier.create');
    Route::post('/supplier',[supplierController::class, 'store'])->name('supplier.store');
    Route::get('/supplier/{id}/edit',[supplierController::class, 'edit'])->name('supplier.edit');
    Route::put('/supplier/{id}',[supplierController::class, 'update'])->name('supplier.update');
    Route::delete('/supplier/{id}',[supplierController::class, 'destroy'])->name('supplier.destroy');
    //
    Route::get('/kategori',[kategoriController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/create',[kategoriController::class, 'create'])->name('kategori.create');
    Route::post('/kategori',[kategoriController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/{id}/edit',[kategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{id}',[kategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}',[kategoriController::class, 'destroy'])->name('kategori.destroy');
    //
    Route::get('/transaksi',[transaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create',[transaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi',[transaksiController::class, 'store'])->name('transaksi.store');
    Route::delete('/transaksi/{id}',[transaksiController::class, 'destroy'])->name('transaksi.destroy');
    //
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/stok/pdf', [LaporanController::class, 'exportStokPdf'])->name('laporan.stok.pdf');
    Route::get('/laporan/stok/excel', [LaporanController::class, 'exportStokExcel'])->name('laporan.stok.excel');
    Route::get('/laporan/transaksi/pdf', [LaporanController::class, 'exportTransaksiPdf'])->name('laporan.transaksi.pdf');
    Route::get('/laporan/transaksi/excel', [LaporanController::class, 'exportTransaksiExcel'])->name('laporan.transaksi.excel');
});

require __DIR__.'/auth.php';

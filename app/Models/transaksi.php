<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    //
    protected $table = 'transaksi';
    //
    protected $fillable = [
        'barang_id',
        'supplier_id',
        'tipe',
        'jumlah',
        'keterangan',
        'tanggal'
    ];
    //
    public function barang(){
        return $this->belongsTo(barang::class, 'barang_id');
    }
    //
    public function supplier(){
        return $this->belongsTo(supplier::class, 'supplier_id');
    }
}

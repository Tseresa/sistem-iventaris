<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    //
    protected $table = 'barang';
    //
    protected $fillable = [
        'kategori_id',
        'nama',
        'kode_barang',
        'stok',
        'harga',
        'foto'
    ];
    // 
    public function kategori(){
        return $this->belongsTo(kategori::class, 'kategori_id');
    }
    //
    public function transaksi(){
        return $this->hasMany(transaksi::class, 'barang_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class supplier extends Model
{
    //
    protected $table = 'supplier';
    //
    protected $fillable = [
        'nama',
        'telepon',
        'alamat'
    ];
    //
    public function transaksi(){
        return $this->hasMany(transaksi::class, 'supplier_id');
    }
}

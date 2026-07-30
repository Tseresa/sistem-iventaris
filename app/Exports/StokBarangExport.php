<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;

class StokBarangExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection():collection
    {
        return Barang::all();
    }
    //
    public function headings():array{
        return [
        'kategori_id',
        'nama',
        'kode_barang',
        'stok',
        'harga',
        ];
    }
    public function styles(Worksheet $sheet):array{
        return [
            // bold header
            1=>['font'=>['bold'=>true]]
        ];
    }
    //
    public function title():string{
        return 'laporan stok barang';
    }
}

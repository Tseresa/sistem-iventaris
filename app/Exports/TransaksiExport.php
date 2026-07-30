<?php

namespace App\Exports;

use App\Models\transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;

class TransaksiExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Transaksi::all();
    }
    //
    public function headings():array{
        return [
            'No'=> $index + 1,
            'Tanggal'    => $t->tanggal,
            'Barang'     => $t->barang->nama ?? '-',
            'Supplier'   => $t->supplier->nama ?? '-',
            'Tipe'       => ucfirst($t->tipe),
            'Jumlah'     => $t->jumlah,
            'Keterangan' => $t->keterangan ?? '-'
        ];
    }
    //
    public function styles(Worksheet $sheet):array{
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
    //
    public function title(): string
    {
        return 'Laporan Transaksi';
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    //
    public function index(){
        $barang = Barang::without('kategori')->get();

        return response()->json([
            'status' => 'succes',
            'message' => 'barang berhasil diambil',
            'data' => $barang
        ]);
    }
    //
    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'kategori_id' => 'required',
            'nama'        => 'required|min:4',
            'kode_barang' => 'required|unique:barang,kode_barang,' . $id,
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
        ]);

        $barang->update([
            'kategori_id' => $request->kategori_id,
            'nama'        => $request->nama,
            'kode_barang' => $request->kode_barang,
            'stok'        => $request->stok,
            'harga'       => $request->harga,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang berhasil diupdate',
            'data'    => $barang
        ]);
    }

    public function destroy($id)
    {
        $barang = Barang::find($id);

        if (!$barang) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        $barang->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Barang berhasil dihapus!'
        ]);
    }
}
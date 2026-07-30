<?php

namespace App\Http\Controllers;
use App\Models\transaksi;
use App\Models\barang;
use App\Models\supplier;
use Illuminate\Http\Request;

class transaksiController extends Controller
{
    //
    public function index(){
        $transaksi = transaksi::with('barang','supplier')->latest()->get();
        return view('transaksi.index', compact('transaksi'));
    }
    //
    public function create(){
        $barang = barang::all();
        $supplier = supplier::all();
        return view('transaksi.create', compact('barang','supplier'));
    }
    public function store(Request $request){
        $request->validate([
            'barang_id'   => 'required',
            'tipe'        => 'required|in:masuk,keluar',
            'jumlah'      => 'required|integer|min:1',
            'tanggal'     => 'required|date',
            'supplier_id' => 'nullable',
            'keterangan'  => 'nullable'
        ]);
        $barang = barang::findOrFail($request->barang_id);
        //
        if($request->tipe == 'masuk'){
            $barang->increment('stok', $request->jumlah);
        }else{
            //
            if($barang->stok < $request->jumlah){
                return back()->withErrors([
                    'jumlah' => 'Stok tidak mencukupi! Stok tersedia: ' . $barang->stok
                ]);
            }
            $barang->decrement('stok',$request->jumlah);
        }
        transaksi::create($request->all());
        return redirect('/transaksi')->with('succes','transaksi berhasil disimpan');
    }
    //
    public function destroy($id){
        transaksi::findOrFail($id)->delete();
        return redirect('/transaksi')->with('succes', 'transaksi berhasil dihapus');
    }
    
}

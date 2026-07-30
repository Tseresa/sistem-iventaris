<?php

namespace App\Http\Controllers;
use App\Models\Barang;
use App\Models\kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class barangController extends Controller
{
    //
    public function index(){
        $barang = Barang::with('kategori')->get();
        return view('barang.index', compact('barang'));
    }
    //
    public function create(){
        $kategori = kategori::all();
        return view('barang.create', compact('kategori'));
    }
    //
    public function store(Request $request){
        $request -> validate([
            'kategori_id'=> 'required',
            'nama'=>'required|min:4',
            'kode_barang'=>'required|unique:barang,kode_barang',
            'stok'=>'required|integer|min:0',
            'harga'=>'required|numeric|min:0',
            'foto'=>'nullable|image|mimes:jpeg,jpg,png'
        ]);

        $fotoPath = null;
        if($request->hasFile('foto')){
            $fotoPath = $request->file('foto')->store('barang','public');
        }
        barang::create([
            'kategori_id' => $request->kategori_id,
            'nama'=> $request->nama,
            'kode_barang'=> $request->kode_barang,
            'stok' => $request->stok,
            'harga'=> $request->harga,
            'foto'=> $fotoPath
        ]);
        return redirect('/barang')->with('succes','barang berhasil ditambahkan');
    }
    //
    public function edit($id){
        $barang = barang::findOrFail($id);
        $kategori = barang::all();
        return view('barang.edit', compact('barang','kategori'));
    }
    public function update(Request $request, $id){
        $barang = barang::findOrfail($id);

        $request ->validate([
            'kategori_id'=> 'required',
            'nama'=>'required|min:4',
            'kode_barang'=>'required|unique:barang,kode_barang',
            'stok'=>'required|integer|min:0',
            'harga'=>'required|numeric|min:0',
            'foto'=>'nullable|image|mimes:jpeg,jpg,png'
        ]);

        $fotoPath = $barang->foto;
        if($request->hasFile('foto')){
            storage::disk('foto')->delete($barang->foto);
        }
        $fotoPath = $request->file('foto')->store('barang', 'public');

        $barang->update([
            'kategori_id' => $request->kategori_id,
            'nama'        => $request->nama,
            'kode_barang' => $request->kode_barang,
            'stok'        => $request->stok,
            'harga'       => $request->harga,
            'foto'        => $fotoPath
        ]);

        return redirect('/barang')->with('succes','barang berhasil diupdate');
    }
    //
    public function destroy($id){
        $barang = barang::findOrFail($id);
        if($barang->foto){
            storage::disk('public')->delete($barang->foto);
        }
        $barang->delete();
        return redirect('/barang')->with('succes',"barang berhasil dihapus");
    }
}

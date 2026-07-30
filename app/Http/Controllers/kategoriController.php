<?php

namespace App\Http\Controllers;
use App\Models\kategori;
use Illuminate\Http\Request;

class kategoriController extends Controller
{
    //
    public function index(){
        $kategori = kategori::withCount('barang')->get();
        return view('kategori.index', compact('kategori'));
    }
    //
    public function create(){
        return view('kategori.create');
    }
    //
    public function store(Request $request){
        $request->validate([
            'nama'=>'required|min:3',
            'keterangan'=>'nullable'
        ]);
        kategori::create($request->all());
        return redirect('/kategori')->with('succes','kategoti berhasil ditambahkan');
    }
    //
    public function edit($id){
        $kategori = kategori::findOrFail($id);
        return view('/kategori.edit', compact('kategori'));
    }
    //
    public function update(Request $request, $id){
        $request->validate([
            'nama'=>'required|min:3',
            'keterangan'=>'nullable'
        ]);
        kategori::findOrFail($id)->update($request->all());
        return redirect('/kategori')->with('succes', 'kategori berhasil diupdate');
    }
    //
    public function destroy($id){
        kategori::finfOrFail($id)->delete($id);
        return redirect('/kategori')->with('succes','kategori berhasil dihapus');
    }
}

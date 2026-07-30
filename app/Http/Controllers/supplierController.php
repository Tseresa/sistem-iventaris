<?php

namespace App\Http\Controllers;
use App\Models\supplier;
use Illuminate\Http\Request;

class supplierController extends Controller
{
    //
    public function index(){
        $supplier = supplier::all();
        return view('supplier.index', compact('supplier'));
    }
    //
    public function create(){
        return view('supplier.create');
    }
    //
    public function store(Request $request){
        $request->validate([
            'nama'     => 'required|min:3',
            'telepon'  => 'nullable',
            'alamat'   => 'nullable'
        ]);
        supplier::create($request->all());
        return redirect('/supplier')->with('succes','supplier berhasil dibuat');
    }
    //
    public function edit($id){
        $supplier = supplier::findOrFail($id);
        return view('supplier.edit', compact('supplier'));
    }
    //
    public function update(Request $request, $id){
        $request->validate([
            'nama'     => 'required|min:3',
            'telepon'  => 'nullable',
            'alamat'   => 'nullable'
        ]);
        supplier::findOrFail($id)->update($request->all());
        return redirect('/supplier')->with('succes', 'supplier berhasil diupdate');
    }
    //
    public function destroy($id){
        supplier::findOrFail($id)->delete();
        return redirect('/supplier')->with('succes','supplier berhasil dihapus');
    }
}

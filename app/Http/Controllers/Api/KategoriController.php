<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\kategori;
use App\Models\barang;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // GET /api/kategori
    public function index()
    {
        $kategori = Kategori::withCount('barang')->get();

        return response()->json([
            'status'  => 'success',
            'message' => 'Data kategori berhasil diambil',
            'data'    => $kategori
        ]);
    }

    // GET /api/kategori/{id}
    public function show($id)
    {
        $kategori = Kategori::withCount('barang')->find($id);

        if (!$kategori) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $kategori
        ]);
    }

    // POST /api/kategori
    public function store(Request $request)
    {
        $request->validate([
            'nama'       => 'required|min:3',
            'keterangan' => 'nullable'
        ]);

        $kategori = Kategori::create($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Kategori berhasil ditambahkan',
            'data'    => $kategori
        ], 201);
    }

    // PUT /api/kategori/{id}
    public function update(Request $request, $id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama'       => 'required|min:3',
            'keterangan' => 'nullable'
        ]);

        $kategori->update($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Kategori berhasil diupdate',
            'data'    => $kategori
        ]);
    }

    // DELETE /api/kategori/{id}
    public function destroy($id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }

        // Cek apakah kategori masih punya barang
        if ($kategori->barang()->count() > 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kategori tidak bisa dihapus karena masih memiliki barang!'
            ], 400);
        }

        $kategori->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Kategori berhasil dihapus'
        ]);
    }
}
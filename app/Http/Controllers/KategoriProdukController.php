<?php

namespace App\Http\Controllers;

use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class KategoriProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategori_produk = KategoriProduk::all();
        return view('admin.kategori_produk.index', compact('kategori_produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kategori_produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori_produk,nama_kategori'
        ]);

        KategoriProduk::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('kategori_produk.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = KategoriProduk::findOrFail($id);
        return view('admin.kategori_produk.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori_produk,nama_kategori,' . $id
        ]);

        $data = KategoriProduk::findOrFail($id);

        $data->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('kategori_produk.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = KategoriProduk::findOrFail($id);
        $data->delete();

        return redirect()->route('kategori_produk.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}


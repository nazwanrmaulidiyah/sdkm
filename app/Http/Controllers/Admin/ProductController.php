<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'nama_produk' => 'required|string|max:255',
        'harga' => 'required|numeric',
        'deskripsi' => 'nullable|string',
        'gambar' => 'nullable|image|max:2048', // validasi file
    ]);

    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('products', 'public');
        $data['gambar'] = $path; // e.g. "products/abc.jpg"
    }

    Product::create($data);

    return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
}

    public function edit(Product $product)
    {
        // menampilkan view edit, kirim data product
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Simpan perubahan product.
     */
    public function update(Request $request, Product $product)
{
    $data = $request->validate([
        'nama_produk' => 'required|string|max:255',
        'harga' => 'required|numeric',
        'deskripsi' => 'nullable|string',
        'gambar' => 'nullable|image|max:2048',
    ]);

    // Tangani gambar baru
    if ($request->hasFile('gambar')) {
        // hapus gambar lama jika ada
        if (!empty($product->gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->gambar)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->gambar);
        }

        $path = $request->file('gambar')->store('products', 'public');
        $data['gambar'] = $path;
    }

    // Jika DB kolom menggunakan nama 'price' bukan 'harga', map sesuai model/fillable
    // contoh jika kamu menyimpan ke kolom 'harga' langsung, pastikan $fillable ada 'harga'
    $product->update($data);

    return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
}


    // optional: destroy method jika diperlukan
    public function destroy(Product $product)
    {
        if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk dihapus.');
    }
}
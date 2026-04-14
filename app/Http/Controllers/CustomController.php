<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CustomOrder;


class CustomController extends Controller
{
    /**
     * Halaman Custom utama (ADA PRODUCT)
     * /custom
     */
    public function index()
    {
        // 🔹 Produk utama (contoh: produk pertama / unggulan)
        $product = Product::first(); // atau ->where('is_featured', 1)->first();

        // 🔹 Produk lain untuk grid
        $products = Product::paginate(8);

        // 🔹 Popular product MANUAL
        $popular = [
            [
                'name' => 'Mug Motif Kayutangan',
                'price' => 'Rp30.000',
                'img' => asset('images/mug.png'),
            ],
            [
                'name' => 'Keripik Tempe',
                'price' => 'Rp30.000',
                'img' => asset('images/tempe.png'),
            ],
        ];

        return view('custom.index', compact(
            'product',
            'products',
            'popular'
        ));
    }

    /**
     * Form Custom
     * /custom/create?product_id=1
     */
    public function create(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        $popular = [
            [
                'name' => 'Mug Motif Kayutangan',
                'price' => 'Rp30.000',
                'img' => asset('images/mug.png'),
            ],
        ];

        return view('custom.create', compact('product', 'popular'));
         return view('custom.create', compact('product'));
    }

    /**
     * Simpan custom order
     */
   public function store(Request $request)
{
    $data = $request->validate([
        'product_id' => 'required',
        'price' => 'required|numeric',
    ]);

    $customOrder = CustomOrder::create([
        'product_id' => $data['product_id'],
        'price' => $data['price'],
        'status' => 'pending',
    ]);

    // 🔥 PINDAH KE HALAMAN PEMBAYARAN
    return redirect()->route('checkout.index')
        ->with('custom_order_id', $customOrder->id);
}
}


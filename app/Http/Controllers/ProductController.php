<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(12);
        return view('user.product', compact('products'));
    }

      public function show($id)
    {
        $product = Product::findOrFail($id);

        // Ambil paling banyak 12 produk lain untuk ditampilkan di bawah (exclude current)
        $products = Product::where('id', '!=', $product->id)
                           ->take(12)
                           ->get();

        // Ambil review terkait produk ini (latest first). 
        // Jika ingin paginate, ubah ->get() menjadi ->paginate(10)
        $reviews = Review::with('user')
                         ->where('product_id', $product->id)
                         ->latest()
                         ->get();

        return view('customproduct', compact('product', 'products', 'reviews'));
    }

    /**
     * Tampilkan satu product acak untuk halaman "story product".
     * Route: Route::get('/story-product', [ProductController::class, 'storyProduct'])->name('story.product');
     */


    public function storyProduct()
{
    // ambil / set product acak (session)
    $sessionId = session('story_product_id');

    if ($sessionId) {
        $product = Product::find($sessionId);
        if (! $product) {
            session()->forget('story_product_id');
            $product = Product::inRandomOrder()->first();
            if ($product) session(['story_product_id' => $product->id]);
        }
    } else {
        $product = Product::inRandomOrder()->first();
        if ($product) session(['story_product_id' => $product->id]);
    }

    // produk populer
    $products = Product::take(4)->get();

    // ambil review untuk product ini (latest first)
    $reviews = [];
    if ($product) {
        $reviews = Review::where('product_id', $product->id)
                    ->with('user') // agar $rev->user->name tersedia
                    ->latest()
                    ->take(5)     // tampilkan 5 terakhir di story product
                    ->get();
    }

    return view('storyproduct', compact('product', 'products', 'reviews'));
}

 public function custom(Request $request)
    {
        // ambil product utama berdasarkan query param product_id, kalau tidak ada pakai Product::first()
        $product = null;
        if ($request->has('product_id')) {
            $product = Product::find($request->input('product_id'));
        }
        $product = $product ?? Product::first();

        // produk untuk grid (ambil 12 terbaru)
        $products = Product::orderBy('created_at', 'desc')->take(12)->get();

        // popular manual (kamu sebut ingin manual)
        $popular = [
            ['name' => 'Mug Motif Kayutangan', 'img' => asset('images/product1.png'), 'price' => 'Rp30.000'],
            ['name' => 'Keripik Tempe Kayutangan', 'img' => asset('images/product2.png'), 'price' => 'Rp30.000'],
            ['name' => 'Gantungan Kunci', 'img' => asset('images/product3.png'), 'price' => 'Rp15.000'],
            ['name' => 'Stiker Buah', 'img' => asset('images/product4.png'), 'price' => 'Rp5.000'],
        ];

        return view('customproduct', compact('product', 'products', 'popular'));
    }
}

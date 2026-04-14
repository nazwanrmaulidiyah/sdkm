<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class AboutController extends Controller
{
    public function index()
    {
        // ambil produk "most popular" (flag popular) atau top 4 by sales
        $products = Product::whereIn('id', [1, 2, 3, 4])->take(4)->get();

        // URL Google Maps (bisa diganti coordinate Malang)
        $mapsUrl = 'https://www.google.com/maps?q=Malang,+Indonesia';

        return view('about', compact('products', 'mapsUrl'));
    }
}

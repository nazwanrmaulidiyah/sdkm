<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // pastikan di-import

class CartController extends Controller
{
    public function index()
    {
        // gunakan Auth::id() supaya Intelephense tidak complain tentang ->user()->id
        $userId = Auth::id();
        $cart = session()->get('cart.' . $userId, []);

        $cartItems = collect($cart)->map(function(array $c) {
            /** @var array $c */
            return (object) [
                'id' => $c['id'] ?? null,
                'product' => (object) [
                    'id' => $c['product_id'] ?? ($c['id'] ?? null),
                    'name' => $c['name'] ?? '-',
                    'image' => $c['image'] ?? 'product-placeholder.png',
                ],
                'quantity' => $c['quantity'] ?? 0,
                'price' => $c['price'] ?? 0,
                'color' => $c['color'] ?? null,
                'size' => $c['size'] ?? null,
            ];
        })->values();

        return view('cart', compact('cartItems'));
    }

    public function add(Request $request)
    {
        Log::info('DEBUG CART - add called', $request->all());
        Log::info('DEBUG CART - auth id', ['id' => Auth::id()]);

        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'nullable|integer|min:1'
        ]);

        /** @var Product|null $product */
        $product = Product::find($request->product_id);

        if (!$product) {
            return back()->with('error', 'Produk tidak ditemukan');
        }

        $userId = Auth::id();
        $sessionKey = 'cart.' . $userId;

        $cart = session()->get($sessionKey, []);

        $id = $product->id;
        $qty = (int) ($request->quantity ?? 1);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $qty;
        } else {
            $cart[$id] = [
                'id' => $id,
                'product_id' => $id,
                'name' => $product->name,
                'image' => $product->image ?? null,
                'price' => $product->price ?? 0,
                'quantity' => $qty,
                'color' => $request->color ?? null,
                'size' => $request->size ?? null,
            ];
        }

        session()->put($sessionKey, $cart);

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $userId = Auth::id();
        $sessionKey = 'cart.' . $userId;
        $cart = session()->get($sessionKey, []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = (int) $request->quantity;
            session()->put($sessionKey, $cart);
        }

        return redirect()->route('cart.index');
    }

    public function remove($id)
    {
        $userId = Auth::id();
        $sessionKey = 'cart.' . $userId;
        $cart = session()->get($sessionKey, []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put($sessionKey, $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Item dihapus');
    }
}

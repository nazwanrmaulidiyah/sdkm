<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index(Request $request, $productId = null)
    {
        $query = Review::query()->orderBy('created_at', 'desc');

        if ($productId) {
            $query->where('product_id', $productId);
        }

        $reviews = $query->paginate(10);

        return view('reviews.index', [
            'reviews' => $reviews,
            'productId' => $productId,
        ]);
    }

   public function store(Request $request)
{
    $user = Auth::user();

    $data = $request->validate([
        'product_id' => 'required|integer|exists:products,id',
        'rating'     => 'required|integer|min:1|max:5',
        // kita pakai 'comment' sebagai nama field di form
        'comment'    => 'required|string|min:3|max:2000',
    ]);

    // isi user info
    $data['user_id'] = $user->id;
    // opsi: simpan nama/email author jika tabel punya kolom (author_name/email)
    // $data['author_name'] = $user->name;
    // $data['author_email'] = $user->email;

    Review::create($data);

    return back()->with('success', 'Terima kasih! Review Anda telah diposting.');
}
    
}

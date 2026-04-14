<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;


class CheckoutController extends Controller
{
    public function index()
    {
        return view('checkout.index');
    }

   public function store(Request $request)
{
    $request->validate([
        'first_name' => 'required',
        'last_name'  => 'required',
        'phone'      => 'required',
        'email'      => 'required',
        'amount'     => 'required|numeric',
    ]);

    \App\Models\Payment::create([
        'custom_order_id' => $request->custom_order_id,
        'user_id' => Auth::id(),
        'name' => $request->first_name.' '.$request->last_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'amount' => $request->amount,
        'payment_method' => 'bank_transfer',
        'status' => 'pending',
    ]);

    // ⛔ JANGAN redirect()->back()
    return redirect()->route('checkout.index')->with('order_success', true);
}



}



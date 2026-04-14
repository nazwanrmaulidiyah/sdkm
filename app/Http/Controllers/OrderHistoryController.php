<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class OrderHistoryController extends Controller
{
    public function index()
    {
        $orders = Payment::with(['customOrder.product'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
        return view('checkout.history', compact('orders'));
    }
}

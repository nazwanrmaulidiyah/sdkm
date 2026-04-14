<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class InvoiceController extends Controller
{
    public function show(Payment $payment)
    {
        $payment->load('customOrder.product');

        return view('checkout.invoice', compact('payment'));
    }
}

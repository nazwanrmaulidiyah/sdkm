@extends('layouts.app')

@section('content')
<div class="bg-white pt-24 pb-24 px-6 md:px-20">

  <div class="max-w-[1100px] mx-auto border border-[#6d2a2a] rounded-2xl p-10">

    {{-- STEP HEADER --}}
    <div class="flex justify-center gap-16 mb-10">
      <div class="flex items-center gap-2 text-[#6d2a2a] font-semibold">
        <div class="w-6 h-6 rounded-full bg-[#6d2a2a] text-white flex items-center justify-center text-xs">✓</div>
        Shopping cart
      </div>
      <div class="flex items-center gap-2 text-[#6d2a2a] font-semibold">
        <div class="w-6 h-6 rounded-full bg-[#6d2a2a] text-white flex items-center justify-center text-xs">✓</div>
        Checkout details
      </div>
      <div class="flex items-center gap-2 text-[#6d2a2a] font-semibold">
        <div class="w-6 h-6 rounded-full bg-[#6d2a2a] text-white flex items-center justify-center text-xs">3</div>
        Order complete
      </div>
    </div>

    {{-- TITLE --}}
    <div class="text-center mb-10">
      <h1 class="text-3xl font-bold text-[#6d2a2a]">Complete!</h1>
      <p class="text-lg mt-3 text-[#6d2a2a]">Thank you! 🎉</p>
      <p class="text-xl font-semibold mt-2 text-[#6d2a2a]">
        Your order has been received
      </p>
    </div>

    {{-- PRODUCT --}}
    <div class="flex justify-center mb-8">
      <div class="bg-[#6d2a2a] p-6 rounded-xl">
        <img src="{{ asset('images/product.png') }}" class="w-40">
      </div>
    </div>

    {{-- DETAIL --}}
    <div class="max-w-md mx-auto text-sm space-y-2">
      <div class="flex justify-between">
        <span class="font-semibold">Order code:</span>
        <span>#INV-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</span>
      </div>
      <div class="flex justify-between">
        <span class="font-semibold">Date:</span>
        <span>{{ $payment->created_at->format('F d, Y') }}</span>
      </div>
      <div class="flex justify-between">
        <span class="font-semibold">Total:</span>
        <span>Rp{{ number_format($payment->amount,0,',','.') }}</span>
      </div>
      <div class="flex justify-between">
        <span class="font-semibold">Payment method:</span>
        <span>{{ strtoupper(str_replace('_',' ', $payment->payment_method)) }}</span>
      </div>
    </div>

    {{-- BUTTON --}}
    <div class="flex justify-center mt-10">
      <a href="{{ route('orders.history') }}"
         class="bg-[#6d2a2a] text-white px-10 py-3 rounded-full">
        Kembali
      </a>
    </div>

  </div>
</div>
@endsection

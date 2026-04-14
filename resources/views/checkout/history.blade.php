@extends('layouts.app')

@section('content')
<div class="max-w-[1200px] mx-auto px-6 pt-24 pb-24">

  @forelse($orders as $payment)
  <div class="border-b border-[#6d2a2a]/40 pb-10 mb-10">

    <div class="flex items-start justify-between gap-8">

      {{-- LEFT --}}
      <div class="flex gap-6">
        <div class="w-28 h-28 bg-[#6d2a2a] rounded-xl flex items-center justify-center">
          <img
            src="{{ asset('images/product.png') }}"
            class="w-20 h-20 object-contain"
          >
        </div>

        <div class="space-y-1 text-sm">
          <p class="font-semibold text-[#6d2a2a]">
            {{ $payment->customOrder->product->name ?? 'Produk Custom' }}
          </p>
          <p>Size : -</p>
          <p>Color : -</p>
          <p>Qty : 1</p>
        </div>
      </div>

      {{-- RIGHT --}}
      <div class="text-right space-y-3">
        <p class="font-semibold text-[#6d2a2a]">
          Rp{{ number_format($payment->amount,0,',','.') }}
        </p>

        <div class="flex gap-2 justify-end">
          <a href="{{ route('orders.invoice', $payment->id) }}"
             class="border border-[#6d2a2a] text-[#6d2a2a] px-5 py-1 rounded-full text-xs">
            View Order
          </a>

          <button class="bg-[#6d2a2a] text-white px-5 py-1 rounded-full text-xs">
            Write A Review
          </button>
        </div>
      </div>
    </div>

    {{-- STATUS --}}
    <div class="flex items-center gap-3 mt-4 text-sm">
      <span class="px-4 py-1 rounded-full bg-[#6d2a2a] text-white text-xs">
        {{ ucfirst($payment->status) }}
      </span>
      <span class="text-gray-600">
        Your product has been delivered
      </span>
    </div>

  </div>
  @empty
    <p class="text-center text-gray-500">
      Belum ada pesanan
    </p>
  @endforelse

  <div class="flex justify-center mt-10">
    <button class="bg-[#6d2a2a] text-white px-10 py-2 rounded-full">
      View All
    </button>
  </div>

</div>
@endsection

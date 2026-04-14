@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-white px-6">
  <div class="max-w-md w-full text-center border border-[#6d2a2a] rounded-2xl p-10">

    <div class="flex justify-center mb-6">
      <div class="w-16 h-16 rounded-full border-2 border-[#6d2a2a] flex items-center justify-center">
        <span class="text-3xl text-[#6d2a2a]">✓</span>
      </div>
    </div>

    <h2 class="text-2xl font-bold text-[#6d2a2a] mb-2">
      Payment Success
    </h2>

    <p class="text-sm text-gray-600 mb-8">
      Terima kasih, pesanan kamu berhasil dibuat.<br>
      Kami akan segera memproses pesananmu.
    </p>

    <div class="flex flex-col gap-4">
      <a href="{{ url('/') }}"
         class="w-full bg-[#6d2a2a] text-white py-3 rounded-full font-semibold">
        Back to Homepage
      </a>

      <a href="{{ route('orders.history') }}"
         class="w-full border border-[#6d2a2a] text-[#6d2a2a] py-3 rounded-full font-semibold">
        View Order History
      </a>
    </div>

  </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="bg-white pt-24 pb-24 px-6 md:px-20">
  <div class="max-w-[1200px] mx-auto grid grid-cols-1 md:grid-cols-3 gap-12">

    {{-- LEFT : BILLING DETAIL --}}
    <form id="checkout-form"
          action="{{ route('checkout.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="md:col-span-2 space-y-6">
      @csrf

      <input type="hidden" name="amount" value="90000">
      <input type="hidden" name="custom_order_id" value="{{ $customOrder->id ?? '' }}">

      <h2 class="text-lg font-semibold">CHECKOUT</h2>
      <p class="text-sm font-semibold">Billing Detail</p>

      <div class="grid grid-cols-2 gap-4">
        <input name="first_name" required placeholder="First Name *" class="input-checkout">
        <input name="last_name" required placeholder="Last Name *" class="input-checkout">
      </div>

      <input name="company" placeholder="Company Name (Optional)" class="input-checkout">

      <select name="country" class="input-checkout">
        <option value="IND">IND</option>
      </select>

      <input name="address" placeholder="House number and street name..." class="input-checkout">
      <input name="apartment" placeholder="Apartment, suite, unit etc (Optional)" class="input-checkout">

      <input name="city" placeholder="Town / City *" class="input-checkout">

      <select name="state" class="input-checkout">
        <option value="Washington">Washington</option>
      </select>

      <input name="phone" required placeholder="Phone Number *" class="input-checkout">
      <input name="email" required placeholder="Email Address *" class="input-checkout">

      <textarea name="notes" rows="3"
        placeholder="Note about your order, eg. special note for delivery"
        class="input-checkout"></textarea>

      <button type="submit"
        class="bg-[#6d2a2a] text-white px-10 py-3 rounded-full">
        Next
      </button>
    </form>

    {{-- RIGHT : ORDER SUMMARY --}}
    <div class="bg-gray-100 rounded-xl p-6 space-y-6">

      <h3 class="font-semibold">Your Order</h3>

      <div class="flex justify-between text-sm font-semibold border-b pb-2">
        <span>PRODUCT</span>
        <span>SUB TOTAL</span>
      </div>

      <div class="flex justify-between text-sm">
        <div class="flex items-center gap-2">
          <img src="{{ asset('images/product.png') }}" class="w-8 h-8">
          <span>Mug Kayutangan × 3</span>
        </div>
        <span>Rp90.000</span>
      </div>

      <div class="flex justify-between font-semibold">
        <span>Order Total</span>
        <span>Rp90.000</span>
      </div>

      <div class="space-y-2">
        <label class="flex items-center gap-2">
          <input type="radio" checked class="accent-[#6d2a2a]">
          BANK BCA - 2431408970
        </label>

        <label class="flex items-center gap-2">
          <input type="radio" class="accent-[#6d2a2a]">
          Cash on Delivery
        </label>
      </div>

      <label class="inline-block bg-[#6d2a2a] text-white text-xs px-4 py-2 rounded-full cursor-pointer">
        UPLOAD BUKTI PEMBAYARAN
        <input type="file" name="payment_proof" hidden>
      </label>

      <div class="flex justify-between font-semibold">
        <span>Total</span>
        <span class="text-[#6d2a2a]">Rp90.000</span>
      </div>

      <button type="submit"
        form="checkout-form"
        class="w-full bg-[#6d2a2a] text-white py-3 rounded-full">
        PLACE ORDER
      </button>

    </div>
  </div>
</div>

{{-- ================= POPUP SUCCESS (FINAL UI) ================= --}}
@if(session('order_success'))
<div class="fixed inset-0 bg-black/60 flex items-center justify-center z-50">

  <div class="bg-[#6d2a2a] w-[520px] rounded-2xl px-10 py-12 text-center shadow-2xl">

    {{-- ICON --}}
    <div class="flex justify-center mb-6">
      <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center">
        <svg class="w-7 h-7 text-[#6d2a2a]" fill="none" stroke="currentColor"
             stroke-width="3" viewBox="0 0 24 24">
          <path d="M5 13l4 4L19 7"/>
        </svg>
      </div>
    </div>

    {{-- TITLE --}}
    <h2 class="text-2xl font-semibold text-white mb-2">
      Thank you!
    </h2>

    {{-- SUBTITLE --}}
    <p class="text-white/80 text-sm mb-8">
      Your order has been confirmed & is on the way.
    </p>

    {{-- BUTTON --}}
    <div class="flex justify-center gap-4">
      <a href="{{ url('/') }}"
         class="px-8 py-3 rounded-full bg-white text-[#6d2a2a] text-sm font-medium">
        Go to Homepage
      </a>

      <a href="{{ route('orders.history') }}"
         class="px-8 py-3 rounded-full bg-[#4e1c1c] text-white text-sm font-medium">
        Check Riwayat Order
      </a>
    </div>

  </div>
</div>
@endif

<style>
.input-checkout{
  width:100%;
  border:1px solid #6d2a2a;
  border-radius:9999px;
  padding:12px 16px;
  font-size:14px;
}
</style>
@endsection

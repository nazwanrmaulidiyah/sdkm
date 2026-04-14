@extends('layouts.app') 
{{-- sesuaikan dengan layout kamu --}}

@section('content')
{{-- Shopping Cart Items --}}
<section class="container mx-auto px-6 md:px-20 py-12">
  <h2 class="text-2xl font-bold text-[#6d2a2a] mb-6">Shopping Cart Items</h2>

  <div class="bg-white rounded-xl shadow p-6">
    {{-- Header (desktop) --}}
    <div class="hidden md:grid grid-cols-12 gap-4 text-sm text-gray-500 border-b pb-4 mb-4">
      <div class="col-span-6">Product</div>
      <div class="col-span-2 text-center">Color</div>
      <div class="col-span-1 text-center">Size</div>
      <div class="col-span-2 text-center">Quantity</div>
      <div class="col-span-1 text-right">Price</div>
    </div>

    {{-- Items --}}
    @if(isset($cartItems) && count($cartItems))
      <div class="space-y-6">
        @foreach($cartItems as $item)
          <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            {{-- Product column --}}
            <div class="md:col-span-6 flex items-center gap-4">
              <img src="{{ asset('images/' . ($item->product->image ?? 'product-placeholder.png')) }}"
                   alt="{{ $item->product->name }}" class="w-16 h-16 rounded-lg object-cover">
              <div>
                <div class="font-medium text-gray-800">{{ $item->product->name }}</div>
                {{-- small remove link for mobile --}}
                <div class="text-xs text-red-600 mt-1 md:hidden">
                  <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="underline">Remove</button>
                  </form>
                </div>
              </div>
            </div>

            {{-- Color --}}
            <div class="md:col-span-2 flex items-center justify-start md:justify-center text-sm text-gray-600">
              <span class="hidden md:inline">{{ $item->color ?? '-' }}</span>
              {{-- optionally show color swatch on mobile --}}
              <div class="md:hidden flex items-center gap-2">
                <div class="w-4 h-4 rounded-full" ></div>
                <span class="text-sm text-gray-600">{{ $item->color ?? '-' }}</span>
              </div>
            </div>

            {{-- Size --}}
            <div class="md:col-span-1 text-center text-sm text-gray-600">
              {{ $item->size ?? '-' }}
            </div>

            {{-- Quantity --}}
            <div class="md:col-span-2 flex items-center justify-center">
              <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-3 qty-form">
                @csrf
                @method('PUT')
                <input type="hidden" name="quantity" value="{{ $item->quantity }}" class="qty-input">
                <button type="button" class="qty-decrease px-3 py-1 rounded-full border text-lg select-none">−</button>
                <div class="px-3 py-1 border rounded text-sm min-w-[36px] text-center">{{ $item->quantity }}</div>
                <button type="button" class="qty-increase px-3 py-1 rounded-full border text-lg select-none">+</button>
              </form>
            </div>

            {{-- Price --}}
            <div class="md:col-span-1 text-right text-sm font-medium text-gray-800">
              Rp {{ number_format($item->price,0,',','.') }}
            </div>

            {{-- Remove (desktop) --}}
            <div class="hidden md:block md:col-span-1 text-right">
              <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm text-red-600 underline">Remove</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>

    @else
      <div class="p-6 text-center text-gray-600">Keranjang belanja kosong.</div>
    @endif
  </div>
</section>

{{-- JS: handle qty +/- and submit update form --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // attach handlers for each qty block
  document.querySelectorAll('.qty-form').forEach(function(form){
    const dec = form.querySelector('.qty-decrease');
    const inc = form.querySelector('.qty-increase');
    const input = form.querySelector('.qty-input');
    const display = form.querySelector('div[role="qty-display"]'); // not used; we update DOM below

    // find the visible quantity div (the sibling)
    const visibleQtyDiv = form.querySelector('div:not(.qty-input)');
    function setQty(v){
      v = Math.max(1, Math.min(999, v));
      input.value = v;
      // update visible text (the small div we used)
      const visible = form.querySelector('div');
      if (visible) visible.textContent = v;
    }

    dec && dec.addEventListener('click', function(){
      let v = parseInt(input.value || '1');
      v = Math.max(1, v - 1);
      setQty(v);
      // submit form automatically
      form.submit();
    });

    inc && inc.addEventListener('click', function(){
      let v = parseInt(input.value || '1');
      v = Math.min(999, v + 1);
      setQty(v);
      form.submit();
    });
  });
});
</script>
@endpush

@extends('layouts.app')

@section('title', $product->name ?? $product->nama_produk ?? 'Custom Product')

@section('content')
<div class="w-full bg-white">

  {{-- Most Popular (manual) --}}
  <section class="pt-8 px-6 md:px-20">
    <div class="max-w-[1200px] mx-auto mb-8">
      <div class="flex justify-between items-center mb-6">
        <div>
          <h2 class="text-2xl font-semibold text-[#6d2a2a]">Most Popular Products</h2>
          <p class="text-sm text-gray-600">Berikut adalah beberapa produk yang populer di toko kami</p>
        </div>
        <a href="{{ route('custom.index') }}" class="bg-[#6d2a2a] text-white px-4 py-2 rounded-full">View All ➜</a>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($popular as $p)
          <div class="bg-white rounded-lg p-4 shadow">
            <div class="bg-[#6d2a2a] rounded-lg p-6 flex items-center justify-center h-44 overflow-hidden">
              <img src="{{ $item['img'] ?? 'images/default.png' }}">
            </div>
            <div class="mt-3">
              <p class="font-medium text-sm">{{ $p['name'] }}</p>
              <div class="flex items-center justify-between mt-2">
                <span class="text-xs text-gray-400 line-through">Rp32.500</span>
                <span class="text-sm font-semibold text-[#6d2a2a]">{{ $p['price'] }}</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Product / Custom area (besar) --}}
  <section class="pt-6 px-6 md:px-20 pb-12">
    <div class="max-w-[1200px] mx-auto">
      <div class="grid grid-cols-1 md:[grid-template-columns:80px_420px_1fr] gap-6 items-start">

        {{-- LEFT thumbnails --}}
        <div class="flex flex-col gap-6">
          @php
            $imgUrl = method_exists($product,'imageUrl') ? $product->imageUrl() : ($product->image_url ?? asset('images/placeholder.png'));
            $thumbs = [$imgUrl, $imgUrl, $imgUrl];
          @endphp

          @foreach($thumbs as $thumb)
            <button type="button" data-img="{{ $thumb }}" class="w-20 h-20 rounded-md overflow-hidden border bg-white shadow-sm">
              <img src="{{ $thumb }}" alt="thumb" class="w-full h-full object-cover">
            </button>
          @endforeach
        </div>

        {{-- CENTER main image frame --}}
        <div class="flex justify-center">
          <div class="bg-[#6d2a2a] rounded-lg shadow-md" style="width: 420px; height: 420px;">
            <div class="bg-white rounded-md m-6 w-[320px] h-[320px] flex items-center justify-center overflow-hidden">
              <img id="main-image" src="{{ $imgUrl }}" alt="product" class="max-w-full max-h-full object-contain">
            </div>
          </div>
        </div>

        {{-- RIGHT product info --}}
        <div class="pt-2">
          <h1 class="text-2xl md:text-3xl font-bold text-[#5a2420] mb-2">
            {{ $product->name ?? $product->nama_produk ?? 'Unnamed Product' }}
          </h1>

          <div class="flex items-center gap-3 mb-3">
            <div class="text-yellow-400">★★★★★</div>
            <div class="text-sm text-gray-500">(32 review)</div>
          </div>

          <div class="mb-4">
            @if(!empty($product->sale_price))
              <span class="text-xs text-gray-400 line-through">Rp{{ number_format($product->price ?? 0,0,',','.') }}</span>
              <span class="text-xl font-bold text-red-500 ml-3">Rp{{ number_format($product->sale_price,0,',','.') }}</span>
            @else
              <span class="text-xl font-bold text-red-500">Rp{{ number_format($product->price ?? $product->harga ?? 0,0,',','.') }}</span>
            @endif
          </div>

          <p class="text-gray-700 text-sm leading-relaxed mb-4">
            {{ \Illuminate\Support\Str::limit($product->deskripsi ?? $product->description ?? '-', 220) }}
          </p>

          <div class="mb-4">
            <p class="font-semibold mb-2">Color</p>
            <div class="flex gap-3">
              <button class="w-6 h-6 rounded-full bg-[#5F1A1A]" aria-label="color1"></button>
              <button class="w-6 h-6 rounded-full bg-black" aria-label="black"></button>
              <button class="w-6 h-6 rounded-full bg-red-500" aria-label="red"></button>
              <button class="w-6 h-6 rounded-full bg-yellow-400" aria-label="yellow"></button>
              <button class="w-6 h-6 rounded-full bg-green-400" aria-label="green"></button>
            </div>
          </div>

          <div class="mb-4">
            <p class="font-semibold mb-2">Size</p>
            <div class="flex gap-2 flex-wrap">
              <button class="bg-[#6d2a2a] text-white px-2 py-1 rounded text-xs">M</button>
              <button class="border px-2 py-1 rounded text-xs">L</button>
              <button class="border px-2 py-1 rounded text-xs">XL</button>
              <button class="border px-2 py-1 rounded text-xs">XXL</button>
              <button class="border px-2 py-1 rounded text-xs">S</button>
            </div>
          </div>

          <div class="flex items-center gap-6 mb-6">
            <div class="flex border rounded-full w-28 justify-between px-3 py-2">
              <button id="qty-decrease" type="button" class="text-lg">−</button>
              <input id="qty" type="number" min="1" step="1" class="w-12 text-center bg-transparent outline-none text-sm" value="1" />
              <button id="qty-increase" type="button" class="text-lg">+</button>
            </div>

            <form action="{{ route('cart.add', $product->id ?? 0) }}" method="POST" class="flex items-center gap-4">
              @csrf
              <input type="hidden" name="qty" id="input-qty" value="1">
              <button type="submit" class="bg-[#6d2a2a] text-white px-5 py-3 rounded-full font-semibold text-sm">Add to Cart</button>
            </form>

           <a href="{{ route('custom.create', ['product_id' => $product->id]) }}"
   class="border border-[#6d2a2a] px-5 py-3 rounded-full text-sm">
   Add to Custom
</a>

          </div>

          <div>
            <button class="w-48 border-2 border-[#6d2a2a] text-[#6d2a2a] py-3 rounded-full">Buy Now</button>
          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- Grid produk koleksi --}}
  <div class="max-w-[1200px] mx-auto px-6 md:px-20 pb-24">
    <h2 class="text-center text-[#6d2a2a] text-xl font-semibold mb-8">Our Collection Of Products</h2>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
      @foreach($products as $p)
        <div class="product-card">
          <a href="{{ route('products.show', $p->id) }}" class="group block">
            <div class="bg-white rounded-lg shadow-sm">
              <div class="bg-[#6d2a2a] rounded-lg p-6 flex items-center justify-center h-44 overflow-hidden">
                <img src="{{ method_exists($p,'imageUrl') ? $p->imageUrl() : ($p->image_url ?? asset('images/placeholder.png')) }}"
                     alt="{{ $p->name ?? $p->nama_produk }}" class="max-h-full object-contain" />
              </div>
              <div class="p-3">
                <h3 class="text-sm font-medium text-[#2a1a1a]">{{ $p->name ?? $p->nama_produk }}</h3>
                <div class="flex items-center justify-between mt-2">
                  <div>
                    @if(!empty($p->sale_price))
                      <div class="text-xs text-gray-400 line-through">Rp{{ number_format($p->price ?? 0,0,',','.') }}</div>
                      <div class="text-sm font-semibold text-[#6d2a2a]">Rp{{ number_format($p->sale_price,0,',','.') }}</div>
                    @else
                      <div class="text-sm font-semibold text-[#6d2a2a]">Rp{{ number_format($p->price ?? 0,0,',','.') }}</div>
                    @endif
                  </div>
                  <div class="flex items-center gap-2 text-gray-500">
                    <button title="Wishlist" type="button" class="text-sm">♡</button>
                    <button title="Add to cart" type="button" class="text-sm">🛒</button>
                    <span class="text-sm">🔍</span>
                  </div>
                </div>
              </div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  </div>

</div>

{{-- JS: thumbnail swap + qty --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-img]').forEach(btn => {
    btn.addEventListener('click', function () {
      const url = this.getAttribute('data-img') || (this.querySelector('img') && this.querySelector('img').src);
      const main = document.getElementById('main-image');
      if (url && main) main.src = url;
    });
  });

  const qtyInput = document.getElementById('qty');
  const qtyHidden = document.getElementById('input-qty');
  if (qtyInput) {
    document.getElementById('qty-decrease').addEventListener('click', () => {
      let v = parseInt(qtyInput.value || '1'); v = Math.max(1, v-1); qtyInput.value = v; if (qtyHidden) qtyHidden.value = v;
    });
    document.getElementById('qty-increase').addEventListener('click', () => {
      let v = parseInt(qtyInput.value || '1'); v = Math.min(999, v+1); qtyInput.value = v; if (qtyHidden) qtyHidden.value = v;
    });
    qtyInput.addEventListener('input', () => {
      let v = parseInt(qtyInput.value || '1'); if (isNaN(v) || v<1) v = 1; qtyInput.value = v; if (qtyHidden) qtyHidden.value = v;
    });
  }
});
</script>
@endpush

@endsection

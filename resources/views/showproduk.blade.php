@extends('layouts.app')

@section('title', $product->name ?? $product->nama_produk ?? 'Product')

@section('content')
{{-- ================= MAIN WRAPPER ================= --}}
<div class="w-full bg-white">

{{-- ===== REPLACE ENTIRE PRODUCT SECTION WITH THIS BLOCK ===== --}}
<section class="pt-24 px-6 md:px-20 pb-12">
  <div class="max-w-[1200px] mx-auto">

    <!-- Use explicit grid-template-columns on md+ so center panel never overflows -->
    <div class="grid grid-cols-1 md:[grid-template-columns:80px_420px_1fr] gap-6 items-start">

      {{-- LEFT: thumbnails (narrow fixed column) --}}
      <div class="flex flex-col gap-6">
        @php
          $imgUrl = method_exists($product,'imageUrl') ? $product->imageUrl() : ($product->image_url ?? asset('images/placeholder.png'));
          $thumbs = [$imgUrl, $imgUrl, $imgUrl];
        @endphp

        @foreach($thumbs as $thumb)
          <button type="button" data-img="{{ $thumb }}"
                  class="w-20 h-20 rounded-md overflow-hidden border bg-white shadow-sm">
            <img src="{{ $thumb }}" alt="thumb" class="w-full h-full object-cover">
          </button>
        @endforeach
      </div>

      {{-- CENTER: fixed-size red frame with inner white square (won't overflow because column fixed 420px) --}}
      <div class="flex justify-center">
        <div class="bg-[#6d2a2a] rounded-lg shadow-md"
             style="width: 420px; height: 420px;">
          <div class="bg-white rounded-md m-6 w-[320px] h-[320px] flex items-center justify-center overflow-hidden">
            <img id="main-image" src="{{ $imgUrl }}" alt="product" class="max-w-full max-h-full object-contain">
          </div>
        </div>
      </div>

      {{-- RIGHT: product info (flexible column) --}}
      <div class="pt-2">
        <h1 class="text-2xl md:text-3xl font-bold text-[#5a2420] mb-2">
          {{ $product->name ?? $product->nama_produk }}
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
            <button class="w-6 h-6 rounded-full bg-red-600" aria-label="red"></button>
            <button class="w-6 h-6 rounded-full bg-yellow-400" aria-label="yellow"></button>
            <button class="w-6 h-6 rounded-full bg-green-400" aria-label="green"></button>
            <button class="w-6 h-6 rounded-full bg-blue-500" aria-label="blue"></button>
          </div>
        </div>

        <div class="mb-4">
          <p class="font-semibold mb-2">Size</p>
          <div class="flex gap-3">
            <button class="border px-3 py-1 rounded text-sm">S</button>
            <button class="border px-3 py-1 rounded text-sm">M</button>
            <button class="border px-3 py-1 rounded text-sm">L</button>
            <button class="border px-3 py-1 rounded text-sm">XL</button>
          </div>
        </div>

        <div class="flex items-center gap-6 mb-6">
          <div class="flex border rounded-full w-28 justify-between px-3 py-2">
            <button id="qty-decrease" class="text-lg">−</button>
            <input id="qty" class="w-8 text-center bg-transparent outline-none text-sm" value="1" />
            <button id="qty-increase" class="text-lg">+</button>
          </div>

          <form action="{{ route('cart.add') }}" method="POST">
    @csrf
    <input type="hidden" name="product_id" value="{{ $product->id }}">
    <input type="hidden" name="quantity" value="1">

    <button type="submit" class="btn-add-cart">
        Add to Cart
    </button>
</form> <form action="{{ route('cart.add') }}" method="POST" class="flex items-center gap-4">
  @csrf
  <input type="hidden" name="product_id" value="{{ $product->id ?? $product->id ?? 0 }}">
  <input type="hidden" name="quantity" id="input-qty" value="1">
  <button type="submit" class="bg-[#6d2a2a] text-white px-5 py-3 rounded-full font-semibold text-sm">
    Add to Cart
  </button>
</form>


          <a class="border border-[#6d2a2a] px-5 py-3 rounded-full text-sm" href="#">Add to Custom</a>
        </div>

        <div>
          <button class="w-48 border-2 border-[#6d2a2a] text-[#6d2a2a] py-3 rounded-full">Buy Now</button>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- ===== JS (thumbnail swap + qty) ===== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
  // thumbnail -> swap main image
  document.querySelectorAll('[data-img]').forEach(btn => {
    btn.addEventListener('click', function () {
      const url = this.getAttribute('data-img') || (this.querySelector('img') && this.querySelector('img').src);
      const main = document.getElementById('main-image');
      if (url && main) main.src = url;
    });
  });

  // qty handlers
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




  {{-- ================= STORY OF PRODUCT ================= --}}
  <section class="px-6 md:px-20 py-12">
    <h2 class="text-2xl font-bold text-[#5a2420] mb-4">Story of Product</h2>
    <p class="text-gray-700 leading-relaxed text-sm">
      {{ $product->deskripsi ?? $product->description ?? '-' }}
    </p>
  </section>

  {{-- ================= REVIEW SECTION ================= --}}
  <section class="px-6 md:px-20 py-12 bg-gradient-to-b from-red-100 to-white">
    <div class="flex gap-6 mb-6">
      <button class="font-bold underline text-[#5a2420]">Review</button>
      <button class="text-gray-500">View Review</button>
    </div>

    <div class="border p-5 rounded-xl bg-white shadow mb-6">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-gray-300 rounded-full"></div>
        <div>
          <p class="font-semibold">Mike Johnson</p>
          <p class="text-xs text-gray-500">5m ago</p>
        </div>
        <span class="ml-auto text-yellow-500">★★★★★</span>
      </div>

      <p class="mt-3 text-sm text-gray-600">
        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent ac massa at ligula fermentum accumsan.
      </p>
    </div>

    <form class="border bg-white p-6 rounded-xl shadow">
      <div class="grid grid-cols-2 gap-6">
        <div>
          <label class="text-sm font-medium">Your Name</label>
          <input class="w-full border p-2 rounded mt-1" placeholder="John Doe" />
        </div>
        <div>
          <label class="text-sm font-medium">Your Email</label>
          <input class="w-full border p-2 rounded mt-1" placeholder="example@gmail.com" />
        </div>
      </div>

      <div class="mt-5">
        <label class="text-sm font-medium">Write your review...</label>
        <textarea class="w-full border p-3 rounded mt-1" rows="4"></textarea>
      </div>

      <div class="mt-4">
        <p class="font-medium">Your Ratings:</p>
        <div class="text-yellow-500 text-xl">★★★★★</div>
      </div>

      <button class="mt-5 bg-[#6d2a2a] text-white px-6 py-2 rounded-md">Post Review</button>
    </form>
  </section>

</div>

{{-- ================= SCRIPTS: thumbnail swap + qty handling ================= --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Thumbnail swap
  document.querySelectorAll('[data-img]').forEach(btn => {
    btn.addEventListener('click', function () {
      const url = this.getAttribute('data-img') || this.querySelector('img')?.src;
      if (url) {
        const main = document.getElementById('main-image');
        if (main) main.src = url;
      }
    });
  });

  // Quantity handler
  const qtyInput = document.getElementById('qty');
  const qtyHidden = document.getElementById('input-qty');
  if (qtyInput) {
    document.getElementById('qty-decrease').addEventListener('click', () => {
      let v = parseInt(qtyInput.value || '1');
      v = Math.max(1, v - 1);
      qtyInput.value = v;
      if (qtyHidden) qtyHidden.value = v;
    });
    document.getElementById('qty-increase').addEventListener('click', () => {
      let v = parseInt(qtyInput.value || '1');
      v = Math.min(999, v + 1);
      qtyInput.value = v;
      if (qtyHidden) qtyHidden.value = v;
    });
    qtyInput.addEventListener('input', () => {
      let v = parseInt(qtyInput.value || '1');
      if (isNaN(v) || v < 1) v = 1;
      qtyInput.value = v;
      if (qtyHidden) qtyHidden.value = v;
    });
  }
});
</script>
@endpush

@endsection

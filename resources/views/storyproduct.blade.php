@extends('layouts.app')

@section('content')
<div class="w-full bg-white">

  <!-- MOST POPULAR PRODUCTS -->
  <section class="container mx-auto px-4 mt-12 mb-20">
    <div class="rounded-2xl p-6 bg-popular-gradient shadow-lg">
      <div class="flex items-center justify-between">
        <div>
          <h4 class="text-2xl font-bold text-[#6d2a2a]">Most Popular Products</h4>
          <p class="mt-2 text-sm text-gray-700">Berikut adalah beberapa produk yang populer di toko kami</p>
        </div>

        <a href="{{ route('products.index') }}" class="text-sm bg-[#8d2f29] text-white px-4 py-2 rounded-full flex items-center gap-2">
          View All
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </a>
      </div>

      <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-6">
        @if(isset($products) && $products->count())
          @foreach($products as $productItem)
            <div class="popular-card border border-gray-100 rounded-lg p-4 bg-white">
              <div class="w-full h-48 flex items-center justify-center overflow-hidden rounded">
                @php
                  $imgPath = $productItem->image ? asset('images/'.$productItem->image) : ($productItem->image_url ?? asset('images/product-placeholder.png'));
                @endphp
                <img src="{{ $imgPath }}" alt="{{ $productItem->name ?? $productItem->nama_produk }}" class="object-contain max-h-full">
              </div>

              <div class="mt-4">
                <h5 class="font-semibold text-gray-800 text-base">{{ $productItem->name ?? $productItem->nama_produk }}</h5>
                <p class="text-sm text-gray-600 mt-1">Rp {{ number_format($productItem->price ?? $productItem->harga ?? 0,0,',','.') }}</p>
              </div>

              <div class="mt-4 flex items-center justify-between">
                <a href="{{ route('products.show', $productItem->id) }}" class="text-sm text-[#8d2f29] font-medium">Lihat</a>

                <form action="{{ route('cart.add') }}" method="POST" class="inline-block">
                  @csrf
                  <input type="hidden" name="product_id" value="{{ $productItem->id }}">
                  <input type="hidden" name="quantity" value="1">
                  <button type="submit" class="bg-[#8d2f29] hover:bg-[#7a2725] text-white font-medium px-3 py-1 rounded">
                    Add
                  </button>
                </form>
              </div>
            </div>
          @endforeach
        @else
          <div class="col-span-2 md:col-span-4 p-6 text-center text-gray-600">
            Belum ada produk untuk ditampilkan.
          </div>
        @endif
      </div>
    </div>
  </section>

  {{-- PRODUCT DETAIL --}}
  <section class="pt-24 px-6 md:px-20 pb-12">
    <div class="max-w-[1200px] mx-auto">
      <div class="grid grid-cols-1 md:[grid-template-columns:80px_420px_1fr] gap-6 items-start">

        {{-- LEFT: thumbnails --}}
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

        {{-- CENTER: image frame --}}
        <div class="flex justify-center">
          <div class="bg-[#6d2a2a] rounded-lg shadow-md" style="width: 420px; height: 420px;">
            <div class="bg-white rounded-md m-6 w-[320px] h-[320px] flex items-center justify-center overflow-hidden">
              <img id="main-image" src="{{ $imgUrl }}" alt="product" class="max-w-full max-h-full object-contain">
            </div>
          </div>
        </div>

        {{-- RIGHT: product info --}}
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
              <button id="qty-decrease" class="text-lg" type="button">−</button>
              <input id="qty" type="number" min="1" step="1" class="w-12 text-center bg-transparent outline-none text-sm" value="1" />
              <button id="qty-increase" class="text-lg" type="button">+</button>
            </div>

            <!-- Add to Cart -->
            <form action="{{ route('cart.add') }}" method="POST" class="flex items-center gap-4">
              @csrf
              <input type="hidden" name="product_id" value="{{ $product->id ?? 0 }}">
              <input type="hidden" name="quantity" id="input-qty" value="1">
              <button type="submit" class="bg-[#6d2a2a] text-white px-5 py-3 rounded-full font-semibold text-sm">Add to Cart</button>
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

  {{-- STORY OF PRODUCT --}}
  <section class="px-6 md:px-20 py-12">
    <h2 class="text-2xl font-bold text-[#5a2420] mb-4">Story of Product</h2>
    <p class="text-gray-700 leading-relaxed text-sm">
      {{ $product->deskripsi ?? $product->description ?? '-' }}
    </p>
  </section>

  {{-- REVIEW SECTION --}}
  <section class="px-6 md:px-20 py-12 bg-gradient-to-b from-red-100 to-white">
    <div class="flex gap-6 mb-6">
      <button class="font-bold underline text-[#5a2420]">Review</button>
      <a href="{{ route('reviews.index', $product->id) }}" class="text-gray-500 hover:text-[#5a2420]">View Review</a>
    </div>

    {{-- REVIEW LIST --}}
    <div class="space-y-6 mb-10">
      @forelse($reviews as $rev)
        <div class="border p-6 rounded-xl bg-white shadow">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-full flex-shrink-0" style="background:#5a2420;"></div>
            <div class="flex-1">
              <div class="flex items-center">
                <div class="font-semibold text-[#5a2420]">{{ $rev->user->name ?? ($rev->author_name ?? 'User') }}</div>
                <div class="text-xs text-gray-400 ml-3">{{ optional($rev->created_at)->diffForHumans() }}</div>
                <div class="ml-auto text-yellow-500 text-sm tracking-wider">
                  @for($i=1;$i<=5;$i++)
                    @if($i <= intval($rev->rating)) <span>★</span> @else <span class="text-gray-300">★</span> @endif
                  @endfor
                </div>
              </div>

              <p class="mt-3 text-sm text-gray-700 leading-relaxed">
                {{ $rev->comment ?? $rev->body ?? '-' }}
              </p>
            </div>
          </div>
        </div>
      @empty
        <p class="text-gray-500 text-sm">Belum ada review</p>
      @endforelse
    </div>

    {{-- FORM: only for logged-in users --}}
    @auth
    <form action="{{ route('reviews.store') }}" method="POST" class="border bg-white p-6 rounded-xl shadow">
      @csrf
      <input type="hidden" name="product_id" value="{{ $product->id }}">

      <div class="grid grid-cols-2 gap-6">
        <div>
          <label class="text-sm font-medium">Your Name</label>
          <input name="author_name" class="w-full border p-2 rounded mt-1" value="{{ old('author_name', auth()->user()->name) }}" readonly />
        </div>
        <div>
          <label class="text-sm font-medium">Your Email</label>
          <input name="author_email" class="w-full border p-2 rounded mt-1" value="{{ old('author_email', auth()->user()->email) }}" readonly />
        </div>
      </div>

      <div class="mt-5">
        <label class="text-sm font-medium">Write your review...</label>
        <textarea name="comment" class="w-full border p-3 rounded mt-1" rows="4" required>{{ old('comment') }}</textarea>
      </div>

      <div class="mt-4">
        <p class="font-medium">Your Ratings:</p>
        <select name="rating" class="border p-2 rounded mt-1">
          <option value="5">★★★★★</option>
          <option value="4">★★★★☆</option>
          <option value="3">★★★☆☆</option>
          <option value="2">★★☆☆☆</option>
          <option value="1">★☆☆☆☆</option>
        </select>
      </div>

      <button type="submit" class="mt-5 bg-[#6d2a2a] text-white px-6 py-2 rounded-md">Post Review</button>
    </form>
    @else
      <p class="text-sm text-gray-500 mt-5">
        Untuk memberi review, silakan <a href="{{ route('login') }}" class="text-[#6d2a2a] underline">login</a>.
      </p>
    @endauth
  </section>

</div>

{{-- JS: thumbnail swap + qty --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-img]').forEach(btn => {
    btn.addEventListener('click', function () {
      const url = this.getAttribute('data-img') || this.querySelector('img')?.src;
      if (url) document.getElementById('main-image').src = url;
    });
  });

  const qtyInput = document.getElementById('qty');
  const qtyHidden = document.getElementById('input-qty');
  if (qtyInput) {
    document.getElementById('qty-decrease').addEventListener('click', () => {
      let v = parseInt(qtyInput.value || '1'); v = Math.max(1, v - 1); qtyInput.value = v; if (qtyHidden) qtyHidden.value = v;
    });
    document.getElementById('qty-increase').addEventListener('click', () => {
      let v = parseInt(qtyInput.value || '1'); v = Math.min(999, v + 1); qtyInput.value = v; if (qtyHidden) qtyHidden.value = v;
    });
    qtyInput.addEventListener('input', () => {
      let v = parseInt(qtyInput.value || '1'); if (isNaN(v) || v < 1) v = 1; qtyInput.value = v; if (qtyHidden) qtyHidden.value = v;
    });
  }
});
</script>
@endpush

@endsection

@extends('layouts.app')

@section('title','Products')

@section('content')

<section class="flex flex-col-reverse lg:flex-row items-center justify-between 
                min-h-[calc(100vh-80px)] px-6 lg:px-8">

    <!-- LEFT -->
    <div class="hero-left flex flex-col justify-center gap-6 max-w-[620px] w-full">

        <!-- Judul besar -->
        <img src="{{ asset('images/judul.png') }}" 
             alt="Judul" 
             class="w-full max-w-[600px] object-contain">

        <!-- Tombol dinaikkan sedikit -->
        <div class="flex gap-5 -mt-2"> 
            <a href="{{ route('register') }}"
               class="bg-[#6d2a2a] text-white px-8 py-3 rounded-full text-lg font-semibold 
                      shadow-md hover:opacity-90 transition">
               Register
            </a>

            <a href="{{ route('login') }}"
               class="border-2 border-[#6d2a2a] text-[#6d2a2a] px-8 py-3 rounded-full text-lg font-semibold 
                      shadow-md hover:bg-[#6d2a2a] hover:text-white transition">
               Login
            </a>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="hero-right flex items-center justify-center w-full lg:w-[500px] mb-8 lg:mb-0">
        <img src="{{ asset('images/maskot.png') }}" 
             alt="Maskot" 
             class="w-full max-w-[500px] object-contain">
    </div>

</section>

<div class="py-10">
  <div class="container mx-auto px-6">
    <h2 class="text-center text-2xl font-semibold text-[#6d2a2a] mb-8">Our Collection Of Products</h2>

  {{-- PRODUCT GRID --}}
<style>
  /* pastikan anchor bisa menangkap klik dan berada di atas konten yang mungkin overlap */
  .product-link { display:block; position:relative; z-index:5; }
  /* jika header overlay menutupi, naikkan z-index */
  .product-card-inner { position:relative; z-index:1; }
  /* jika ada elemen yang menutup link, ini memastikan link menerima klik */
  .product-link, .product-card-inner { -webkit-tap-highlight-color: transparent; }
</style>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
  @foreach($products as $product)
    <div class="product-card" data-url="{{ route('products.show', $product->id) }}">
      {{-- Anchor membungkus card; juga sediakan data-url untuk fallback JS --}}
      <a href="{{ route('products.show', $product->id) }}" class="product-link group">
        <div class="bg-white product-card-inner">
          <div class="p-4 rounded-lg shadow-sm transition-transform group-hover:-translate-y-1">
            {{-- IMAGE --}}
            <div class="bg-[#5F1A1A] rounded-lg p-6 flex items-center justify-center h-48 overflow-hidden">
              {{-- debug: tampilkan URL sementara jika perlu --}}
              {{-- {{ method_exists($product, 'imageUrl') ? $product->imageUrl() : ($product->image_url ?? '') }} --}}
              <img src="{{ method_exists($product, 'imageUrl') ? $product->imageUrl() : ($product->image_url ?? asset('images/placeholder.png')) }}"
                   alt="{{ $product->name }}" class="max-h-full object-contain" />
            </div>

            {{-- INFO --}}
            <div class="mt-3 text-sm">
              <h3 class="text-sm font-medium text-[#2a1a1a]">{{ $product->name }}</h3>

              <div class="flex items-center justify-between mt-2">
                <div>
                  @if(!empty($product->sale_price))
                    <div class="text-xs text-gray-400 line-through">
                      Rp{{ number_format($product->price ?? 0,0,',','.') }}
                    </div>
                    <div class="text-sm font-semibold text-[#6d2a2a]">
                      Rp{{ number_format($product->sale_price,0,',','.') }}
                    </div>
                  @else
                    <div class="text-sm font-semibold text-[#6d2a2a]">
                      Rp{{ number_format($product->price ?? 0,0,',','.') }}
                    </div>
                  @endif
                </div>

                {{-- tombol bukan <a> supaya tidak nested anchor --}}
                <div class="flex items-center gap-2 text-gray-500">
                  <button title="Wishlist" type="button" class="text-sm">♡</button>
                  <button title="Add to cart" type="button" class="text-sm">🛒</button>
                  <span class="text-sm">🔍</span>
                </div>
              </div>
            </div>

          </div>
        </div>
      </a>
    </div>
  @endforeach
</div>

<script>
  // Fallback JS: jika anchor tidak bekerja karena overlay, kita redirect saat klik .product-card
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.product-card').forEach(function(card){
      card.addEventListener('click', function(e){
        // jika klik terjadi pada <a> atau <button> atau element yang memiliki href, abaikan (biarkan default)
        if (e.target.closest('a') || e.target.closest('button') || e.target.closest('input')) {
          return;
        }
        const url = card.dataset.url;
        if (url) window.location.href = url;
      });

      // juga pastikan keyboard accessibility: Enter pada card akan redirect
      card.addEventListener('keypress', function(e){
        if (e.key === 'Enter') {
          const url = card.dataset.url;
          if (url) window.location.href = url;
        }
      });
    });
  });
</script>


    {{-- PAGINATION + SHOWING --}}
    <div class="mt-8">
      {{ $products->links('pagination::simple-default') }}

      {{-- Showing X-Y of Z --}}
      <div class="text-center mt-4 text-lg font-medium text-[#5A2420]">
        Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} item(s)
      </div>

      {{-- Horizontal Line --}}
      <div class="my-5 w-3/4 mx-auto border-b border-black"></div>

      {{-- VIEW ALL BUTTON --}}
      <div class="text-center mt-6 mb-10">
        <a href="{{ route('products.index') }}" 
           class="text-[#5A2420] text-xl font-semibold inline-flex items-center gap-2 hover:underline">
            View All
            <span class="text-2xl">›</span>
        </a>
      </div>

    </div>

  </div>
</div>

<!-- Most Popular Products (Tailwind version, gunakan asset() untuk gambar) -->
<section class="py-12 bg-gray-50">
  <div class="container mx-auto px-6">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-semibold text-[#5A2420]">Most Popular Products</h2>
        <p class="text-sm text-gray-600">Berikut adalah beberapa produk yang populer di toko kami</p>
      </div>
      <a href="{{ route('products.index') }}" class="text-sm font-medium text-[#6d2a2a] hover:underline">View ALL ➜</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
      <!-- contoh kartu -->
      <div class="bg-white p-4 rounded-lg shadow">
        <img src="{{ asset('images/product1.png') }}" alt="Mug Motif Kayutangan" class="w-full h-36 object-contain mb-3">
        <p class="font-medium">Mug Motif Kayutangan</p>
        <div class="flex items-center gap-2 mt-2">
          <span class="text-xs line-through text-gray-400">Rp32.500</span>
          <span class="text-sm font-semibold text-[#6d2a2a]">Rp30.000</span>
        </div>
        <div class="flex items-center gap-3 mt-3 text-gray-500">
          <button>♡</button>
          <button>🛒</button>
          <button>⤴</button>
        </div>
      </div>

      <!-- duplikat untuk demo; ganti src dan teks sesuai kebutuhan -->
      <div class="bg-white p-4 rounded-lg shadow">
        <img src="{{ asset('images/product2.png') }}" alt="Keripik Tempe" class="w-full h-36 object-contain mb-3">
        <p class="font-medium">Keripik Tempe Kayutangan</p>
        <div class="flex items-center gap-2 mt-2">
          <span class="text-xs line-through text-gray-400">Rp32.500</span>
          <span class="text-sm font-semibold text-[#6d2a2a]">Rp30.000</span>
        </div>
        <div class="flex items-center gap-3 mt-3 text-gray-500">
          <button>♡</button>
          <button>🛒</button>
          <button>⤴</button>
        </div>
      </div>

      <!-- tambahkan produk lain sesuai kebutuhan -->
    </div>
  </div>
</section>

@endsection

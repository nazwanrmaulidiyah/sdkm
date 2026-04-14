@extends('layouts.app')

@section('title','About Store')

@section('content')
<!-- HERO / FULL-WIDTH TAILWIND SLIDER -->
<section id="hero-slider" class="w-full relative">
  <!-- optional subtle overlay gradient under images -->
  <div class="absolute inset-0 pointer-events-none bg-gradient-to-b from-[#f3d4d9]/40 to-transparent"></div>

  <div class="relative w-full h-[60vh] md:h-[70vh] lg:h-[80vh] overflow-hidden">
    <!-- slides container -->
    <div class="carousel-track relative w-full h-full">
      <!-- Slide 1 -->
      <div class="carousel-slide absolute inset-0 transition-opacity duration-700 ease-in-out opacity-100">
        <img src="{{ asset('images/banner1.png') }}" alt="banner1" class="w-full h-full object-cover">
      </div>

      <!-- Slide 2 -->
      <div class="carousel-slide absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0">
        <img src="{{ asset('images/banner2.png') }}" alt="banner 2" class="w-full h-full object-cover">
      </div>

      <!-- Tambah slide lain sesuai kebutuhan -->
    </div>

    <!-- Prev / Next controls -->
    <button id="hero-prev" class="absolute left-4 md:left-8 top-1/2 -translate-y-1/2 z-30 bg-white/90 text-[#6d2a2a] hover:bg-white p-2 md:p-3 rounded-full shadow-lg focus:outline-none" aria-label="Previous">
      <span class="text-2xl md:text-3xl leading-none">‹</span>
    </button>

    <button id="hero-next" class="absolute right-4 md:right-8 top-1/2 -translate-y-1/2 z-30 bg-white/90 text-[#6d2a2a] hover:bg-white p-2 md:p-3 rounded-full shadow-lg focus:outline-none" aria-label="Next">
      <span class="text-2xl md:text-3xl leading-none">›</span>
    </button>

    <!-- Dots (indicators) -->
    <div class="absolute left-1/2 -translate-x-1/2 bottom-6 z-30 flex gap-2">
      <button class="hero-dot w-3 h-3 rounded-full bg-white/60 ring-0" data-index="0" aria-label="Slide 1"></button>
      <button class="hero-dot w-3 h-3 rounded-full bg-white/40 ring-0" data-index="1" aria-label="Slide 2"></button>
      <!-- tambahkan dot sesuai jumlah slide -->
    </div>
  </div>
</section>


<!-- ABOUT US -->
<section class="container mx-auto px-4 mt-10">
  <div class="bg-about-gradient rounded-2xl p-6 md:p-12 shadow-inner">
    <div class="md:flex md:items-center md:space-x-8">
      <!-- mascot kiri -->
      <div class="md:w-1/3 flex justify-center md:justify-start">
        <img src="{{ asset('images/maskot.png') }}" alt="Mascot" class="w-48 h-48 object-contain">
      </div>

      <!-- konten kanan -->
      <div class="md:w-2/3 mt-6 md:mt-0">
        <h2 class="text-3xl font-extrabold text-red-700">ABOUT US</h2>
        <p class="mt-4 text-gray-700 leading-relaxed">
          Setiap produk menyimpan cerita. Sesuatu dari Malang hadir untuk mengkurasi dan membawa kisah serta
          kehangatan Kota Malang langsung ke tangan Anda. Ini bukan hanya oleh-oleh, ini adalah kenangan manis
          yang bisa Anda nikmati lagi.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- MAP / Location -->
<section class="container mx-auto px-4 mt-12">
  <div class="rounded-xl overflow-hidden shadow-lg bg-white">
    <div class="p-6">
      <h3 class="text-xl font-bold text-red-700 mb-4">Lokasi</h3>
      <a href="{{ $mapsUrl ?? 'https://www.google.com/maps?q=Malang,+Indonesia' }}" target="_blank" rel="noopener noreferrer" class="block rounded-lg overflow-hidden">
        <img src="{{ asset('images/maps.png') }}" alt="Map lokasi" class="w-full h-48 object-cover">
      </a>
      <div class="mt-4">
        <a href="{{ $mapsUrl ?? 'https://www.google.com/maps?q=Malang,+Indonesia' }}" target="_blank" rel="noopener noreferrer" class="inline-block px-4 py-2 bg-red-700 text-white rounded-full">Buka di Google Maps</a>
      </div>
    </div>
  </div>
</section>

<!-- MOST POPULAR PRODUCTS -->
<section class="container mx-auto px-4 mt-12 mb-20">
  <div class="rounded-2xl p-6 bg-popular-gradient shadow-lg">
    <div class="flex items-center justify-between">
      <div>
        <h4 class="text-2xl font-bold text-[#6d2a2a]">Most Popular Products</h4>
        <p class="mt-2 text-sm text-gray-700">Berikut adalah beberapa produk yang populer di toko kami</p>
      </div>

      <a href="#" class="text-sm bg-[#8d2f29] text-white px-4 py-2 rounded-full flex items-center gap-2">View All <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></a>
    </div>

    <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-6">
      @if(isset($products) && $products->count())
        @foreach($products as $product)
          <div class="popular-card border border-gray-100 rounded-lg p-4">
            <div class="w-full h-48 flex items-center justify-center overflow-hidden rounded">
              @php
                $imgPath = $product->image ? asset('images/'.$product->image) : asset('images/product-placeholder.png');
              @endphp
              <img src="{{ $imgPath }}" alt="{{ $product->name }}" class="object-contain max-h-full">
            </div>

            <div class="mt-4">
              <h5 class="font-semibold text-gray-800 text-base">{{ $product->name }}</h5>
              <p class="text-sm text-gray-600 mt-1">Rp {{ number_format($product->price,0,',','.') }}</p>
            </div>

            <div class="mt-4 flex items-center justify-between">
              <a href="{{ route('products.show', $product->id) ?? '#' }}" class="text-sm text-[#8d2f29] font-medium">Lihat</a>
              <button class="btn-add bg-[#8d2f29] text-white font-medium btn-add">Add</button>
            </div>
          </div>
        @endforeach
      @else
        <!-- fallback ketika tidak ada produk -->
        <div class="col-span-2 md:col-span-4 p-6 text-center text-gray-600">
          Belum ada produk untuk ditampilkan.
        </div>
      @endif
    </div>
  </div>
</section>

@endsection

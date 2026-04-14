@extends('layouts.app')

@section('content')

<div class="w-full bg-[#f8f6f2]">

    {{-- Banner --}}
    <div class="w-full">
        <img src="/banner.png" class="w-full">
    </div>

    {{-- Title --}}
    <div class="text-center mt-10">
        <h2 class="text-[#5e1c1c] text-xl font-semibold">Our Collection Of Products</h2>
    </div>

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


    {{-- Pagination --}}
    <div class="text-center mt-10 mb-10 text-sm text-gray-700">
        {{ $products->links() }}
    </div>

</div>

@endsection

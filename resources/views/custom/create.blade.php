@extends('layouts.app')

@section('content')
<div class="w-full bg-white">
  <section class="pt-24 px-6 md:px-20 pb-24">
    <div class="max-w-[1200px] mx-auto">
      <div class="grid grid-cols-1 md:[grid-template-columns:80px_420px_1fr] gap-8 items-start">

        {{-- THUMBNAILS --}}
        <div class="flex flex-col gap-6">
          @php
            $imgUrl = $product->image_url ?? asset('images/placeholder.png');
          @endphp

          @foreach([1,2,3] as $i)
          <button data-img="{{ $imgUrl }}" class="w-20 h-20 rounded-md overflow-hidden bg-[#6d2a2a]">
            <img src="{{ $imgUrl }}" class="w-full h-full object-contain">
          </button>
          @endforeach
        </div>

        {{-- MAIN IMAGE --}}
        <div class="flex justify-center">
          <div class="bg-[#6d2a2a] w-[420px] h-[420px] rounded-lg flex items-center justify-center">
            <img id="main-image" src="{{ $imgUrl }}" class="max-w-[300px] object-contain">
          </div>
        </div>

        {{-- RIGHT PANEL --}}
        <div class="pt-2">

          <h1 class="text-3xl font-bold text-[#6d2a2a] mb-2">
            {{ $product->name }}
          </h1>

          <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
            ★★★★★ <span>(32 review)</span>
          </div>

          <div class="mb-4">
            <span class="line-through text-gray-400 text-sm">Rp32.500</span>
            <span class="ml-3 text-xl font-bold text-[#6d2a2a]">Rp30.000</span>
          </div>

          <p class="text-sm text-gray-700 mb-6 leading-relaxed">
            Perkembangan bisnis e-commerce dan perdagangan global menuntut layanan logistik yang cepat, akurat, dan efisien.
          </p>

          {{-- ACTION BUTTON --}}
          <div class="flex gap-4 mb-6">
            <button id="toggle-artist"
              class="bg-[#6d2a2a] text-white px-6 py-2 rounded-full text-sm">
              Pilih Seniman
            </button>

            <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}"
               target="_blank"
               class="bg-[#6d2a2a] text-white px-8 py-2 rounded-full text-sm">
              Message
            </a>
          </div>

          {{-- ARTIST DROPDOWN --}}
          <div id="artist-box"
               class="hidden border border-[#6d2a2a] rounded-lg p-4 mb-6 w-[280px]">

            <p class="text-sm font-semibold mb-2">Pilihan Seniman</p>

            @php
              $artists = [
                'S. Adam Malik',
                'S. Soeharto Djajaryo',
                'S. Ninik Soetarjo',
                'S. Joko Gusdur',
                'S. Wati Iskandar',
              ];
            @endphp

            @foreach($artists as $artist)
            <label class="flex items-center gap-2 text-sm mb-2 cursor-pointer">
              <input type="radio" name="artist" class="accent-[#6d2a2a]">
              {{ $artist }}
            </label>
            @endforeach
          </div>

          {{-- PAYMENT --}}
          <div class="mb-6">
            <p class="text-xs font-semibold mb-2">PAYMENT</p>

            <label class="flex items-center gap-2 text-sm mb-2">
              <input type="radio" checked class="accent-[#6d2a2a]">
              BANK BCA - 2431408970
            </label>

            <label class="flex items-center gap-2 text-sm">
              <input type="radio" class="accent-[#6d2a2a]">
              Cash on Delivery
            </label>
          </div>

          {{-- UPLOAD --}}
          <div class="mb-6">
            <label class="inline-block bg-[#6d2a2a] text-white px-5 py-2 rounded-full text-sm cursor-pointer">
              Upload Bukti Pembayaran
              <input type="file" hidden>
            </label>
          </div>

          {{-- TOTAL --}}
          <div class="flex justify-between items-center mb-6">
            <span class="font-semibold">Total</span>
            <span class="font-bold text-[#6d2a2a]">Rp90.000</span>
          </div>

          {{-- ORDER --}}
         <form action="{{ route('custom.store') }}" method="POST">
    @csrf
    <input type="hidden" name="product_id" value="{{ $product->id }}">
    <input type="hidden" name="price" value="90000">

    <button type="submit"
        class="w-full border border-[#6d2a2a] text-[#6d2a2a] py-3 rounded-full font-semibold">
        Order Now
    </button>
</form>

        </div>
      </div>
    </div>
  </section>
</div>

{{-- JS --}}
<script>
document.getElementById('toggle-artist').addEventListener('click', () => {
  document.getElementById('artist-box').classList.toggle('hidden')
})

document.querySelectorAll('[data-img]').forEach(btn => {
  btn.onclick = () => {
    document.getElementById('main-image').src = btn.dataset.img
  }
})
</script>
@endsection

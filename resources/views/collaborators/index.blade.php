{{-- resources/views/collaborators/index.blade.php --}}
@extends('layouts.app') {{-- ganti jika layoutmu beda --}}

@section('content')
<div class="pt-28 pb-20 bg-white min-h-screen">
  <div class="max-w-[1100px] mx-auto px-6">

    {{-- Judul --}}
    <h2 class="text-center text-4xl lg:text-5xl font-extrabold tracking-wider text-[#6d2a2a] mb-12" style="font-family: 'Fredoka One', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;">
      COLLABORATION
    </h2>

    {{-- wrapper relative untuk tombol panah --}}
    <div class="relative">

      {{-- Tombol panah kiri --}}
      <button aria-label="Prev" id="prevBtn" class="hidden lg:flex items-center justify-center absolute left-0 top-1/2 -translate-y-1/2 w-10 h-10 bg-[#6d2a2a] text-white rounded-sm shadow-md transform -translate-x-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
      </button>

      {{-- Tombol panah kanan --}}
      <button aria-label="Next" id="nextBtn" class="hidden lg:flex items-center justify-center absolute right-0 top-1/2 -translate-y-1/2 w-10 h-10 bg-[#6d2a2a] text-white rounded-sm shadow-md transform translate-x-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
      </button>

      {{-- Grid cards --}}
      <div id="collabGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-12">
        @forelse ($collaborators as $col)
          <div class="bg-white rounded-2xl border border-transparent shadow-lg hover:shadow-xl p-6 relative transition transform hover:-translate-y-1">
            {{-- foto --}}
            <div class="flex justify-center -mt-16 mb-4">
              <div class="bg-white rounded-2xl p-4 shadow-inner">
                <img src="{{ $col->photo ? asset($col->photo) : asset('images/default-avatar.jpg') }}" alt="{{ $col->name }}" class="w-28 h-28 object-cover rounded-xl border border-gray-100">
              </div>
            </div>

            {{-- isi kartu --}}
            <div class="text-center mt-1">
              <h3 class="text-xl text-[#6d2a2a] font-semibold mb-1">{{ $col->name }}</h3>
              <p class="text-sm text-gray-500 leading-relaxed">{{ $col->role ?? 'Seniman Lokal' }}</p>
              @if($col->city)
                <p class="text-sm text-gray-400">{{ $col->city }}</p>
              @endif
            </div>

            {{-- stats & tombol --}}
            <div class="mt-6 flex items-center justify-between">
              <div class="flex items-center gap-4 text-gray-400 text-sm">
                <div class="flex items-center gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="#9b9b9b" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11c1.657 0 3-1.343 3-3S17.657 5 16 5s-3 1.343-3 3 1.343 3 3 3zM2 20c0-4 4-7 8-7s8 3 8 7" />
                  </svg>
                  <span class="text-xs">{{ $col->followers ?? 0 }}</span>
                </div>

                <div class="flex items-center gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="#9b9b9b" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
                  </svg>
                  <span class="text-xs">{{ $col->products ?? 0 }}</span>
                </div>
              </div>

              <a href="{{ route('products.index', ['collaborator' => $col->id]) }}" class="inline-block bg-[#6d2a2a] text-white text-sm px-4 py-2 rounded-full shadow-sm hover:opacity-95">
                View Produk
              </a>
            </div>
          </div>
        @empty
          <div class="col-span-3 text-center text-gray-500 py-16">
            Tidak ada collaborators.
          </div>
        @endforelse
      </div>
    </div>
  </div>
</div>

{{-- Optional: simple JS untuk tombol panah scroll ke bagian atas/bawah grid pages --}}
@push('scripts')
<script>
  // tombol panah akan scroll ke atas/bawah "page" (grid tinggi)
  (function () {
    const prev = document.getElementById('prevBtn');
    const next = document.getElementById('nextBtn');
    const grid = document.getElementById('collabGrid');

    if (!prev || !next || !grid) return;

    // Hitung tinggi "page" yang kira-kira 2 baris kartu pada layar besar
    const pageHeight = grid.clientHeight / Math.ceil(grid.children.length / 3) * 2;

    prev.addEventListener('click', () => {
      grid.scrollBy({ left: -800, behavior: 'smooth' });
    });

    next.addEventListener('click', () => {
      grid.scrollBy({ left: 800, behavior: 'smooth' });
    });
  })();
</script>
@endpush

@endsection

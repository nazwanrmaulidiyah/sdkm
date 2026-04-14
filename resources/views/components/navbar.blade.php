<!-- resources/views/layouts/navbar.blade.php -->
<nav class="fixed top-0 left-0 w-full z-50 h-20">
  <div class="max-w-[1100px] mx-auto px-6 h-full flex items-center justify-between">
    <!-- LEFT: logo + links -->
    <div class="flex items-center gap-6">
      <a href="{{ url('/') }}" class="block">
        <!-- logo diperbesar & sedikit ke kanan -->
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-16 ml-3">
      </a>

      <!-- nav links: tampil di layar lg ke atas -->
      <nav class="hidden lg:flex gap-6 items-center text-[#6d2a2a] font-medium">
        <a href="{{ route('products.index') }}" class="text-lg hover:opacity-90">Shop</a>
        <a href="{{ route('story.product') }}" class="text-lg hover:opacity-90">Story Product</a>
        <a href="{{ route('collaborators.index') }}" class="text-lg hover:opacity-90">Collab</a>
        <a href="{{ route('custom.index') }}" class="text-lg hover:opacity-90">Custom</a>
        <a href="{{ route('about') }}" class="text-lg hover:opacity-90">About Store</a>
        <a href="#" class="text-lg hover:opacity-90">Games</a>
      </nav>
    </div>

    <!-- RIGHT: icons -->
    <div class="flex items-center gap-4">
      <!-- Search -->
      <button aria-label="Search" class="w-14 h-14 rounded-full border-2 border-[#6d2a2a] flex items-center justify-center bg-transparent">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="#6d2a2a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
      </button>

      <!-- Cart -->
      <button aria-label="Cart" class="w-14 h-14 rounded-full border-2 border-[#6d2a2a] flex items-center justify-center bg-transparent">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="#6d2a2a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="9" cy="20.5" r="1"></circle>
          <circle cx="20" cy="20.5" r="1"></circle>
          <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
      </button>

      <!-- Profile (link to login) -->
      <a href="{{ route('login') }}" aria-label="Profile" class="w-14 h-14 rounded-full border-2 border-[#6d2a2a] flex items-center justify-center bg-transparent">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="#6d2a2a" stroke="none">
          <circle cx="12" cy="8" r="4"></circle>
          <path d="M4 22c0-4 4-7 8-7s8 3 8 7"></path>
        </svg>
      </a>
    </div>
  </div>
</nav>

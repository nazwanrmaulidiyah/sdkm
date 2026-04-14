<!-- resources/views/components/footer.blade.php -->
<footer class="bg-white text-[#5A2420] font-serif">

  <!-- TOP FOOTER CONTENT (contained) -->
  <div class="container mx-auto px-6 py-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

      <!-- LOGO -->
      <div class="flex items-center justify-center lg:justify-start">
        <img src="{{ asset('images/judul.png') }}" alt="Logo" class="w-64" />
      </div>

      <!-- SERVICES -->
      <div>
        <h4 class="text-xl font-semibold mb-4">Services</h4>
        <ul class="space-y-2 text-base">
          <li><a href="#" class="hover:underline">Kategori</a></li>
          <li><a href="#" class="hover:underline">Product</a></li>
          <li><a href="#" class="hover:underline">Custom</a></li>
          <li><a href="#" class="hover:underline">Colaborasi</a></li>
        </ul>
      </div>

      <!-- CONTACT -->
      <div>
        <h4 class="text-xl font-semibold mb-4">Contact us</h4>

        <p class="font-medium mb-1">Call</p>
        <p class="mb-3">+62 24572688819</p>

        <p class="font-medium mb-1">Email</p>
        <a href="mailto:Inaz@gmail.com" class="text-[#5A2420] hover:underline">Inaz@gmail.com</a>
      </div>

      <!-- FOLLOW US -->
      <div>
        <h4 class="text-xl font-semibold mb-4">Follow Us</h4>

        <div class="flex items-center gap-3">
          <a href="#" aria-label="Twitter"
             class="w-10 h-10 flex items-center justify-center rounded-full border border-[#5A2420] hover:bg-[#5A2420] hover:text-white transition">
            <!-- SVG Twitter -->
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M22 5.92c-.66.3-1.37.5-2.11.59a3.7 3.7 0 0 0 1.62-2.04 7.4 7.4 0 0 1-2.35.9 3.69 3.69 0 0 0-6.29 3.36A10.47 10.47 0 0 1 3.11 4.9a3.69 3.69 0 0 0 1.14 4.92 3.66 3.66 0 0 1-1.67-.46v.05a3.69 3.69 0 0 0 2.96 3.62c-.46.12-.95.18-1.45.07a3.7 3.7 0 0 0 3.45 2.56A7.41 7.41 0 0 1 2 18.57a10.44 10.44 0 0 0 5.66 1.66c6.79 0 10.51-5.63 10.51-10.51v-.48A7.52 7.52 0 0 0 22 5.92z"/>
            </svg>
          </a>

          <a href="#" aria-label="Facebook"
             class="w-10 h-10 flex items-center justify-center rounded-full border border-[#5A2420] hover:bg-[#5A2420] hover:text-white transition">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M22 12a10 10 0 1 0-11.5 9.9v-7h-2.3v-2.9h2.3V9.3c0-2.3 1.4-3.6 3.4-3.6.98 0 2 .18 2 .18v2.2h-1.13c-1.12 0-1.47.7-1.47 1.42v1.7h2.5l-.4 2.9h-2.1v7A10 10 0 0 0 22 12z"/></svg>
          </a>

          <a href="#" aria-label="Instagram"
             class="w-10 h-10 flex items-center justify-center rounded-full border border-[#5A2420] hover:bg-[#5A2420] hover:text-white transition">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm5 6.5A3.5 3.5 0 1 0 15.5 12 3.5 3.5 0 0 0 12 8.5zM17.8 6.2a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4z"/></svg>
          </a>

          <a href="#" aria-label="YouTube"
             class="w-10 h-10 flex items-center justify-center rounded-full border border-[#5A2420] hover:bg-[#5A2420] hover:text-white transition">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M10 15l5.2-3L10 9v6zM23 7s-.2-1.6-.8-2.3c-.7-.9-1.5-.9-1.9-1C17.6 3 12 3 12 3s-5.6 0-8.3.7c-.4.1-1.2 0-1.9 1C1.2 5.4 1 7 1 7S.8 8.6.8 10.3C.8 12 .8 13.6.8 13.6S1 15.2 1.9 16c.7.9 1.6.8 2 .9 1.5.2 6.3.7 8.2.7 1.9 0 6.7-.4 8.2-.7.4-.1 1.3 0 2-.9.9-.8 1.1-1.6 1.1-1.6S24 12 24 10.3C24 8.6 23 7 23 7z"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- BOTTOM FULL-WIDTH BAR -->
  <div class="w-full bg-[#5F1A1A]">
    <div class="container mx-auto px-6">
      <div class="py-4 text-center text-white text-sm">
        © {{ date('Y') }} Create By Intana - Nazwa
      </div>
    </div>
  </div>

</footer>

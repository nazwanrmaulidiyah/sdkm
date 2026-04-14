@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/homepage.css') }}">
<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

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



<!-- ABOUT SECTION -->
<section class="about-section">
    <div class="about-container">

        <!-- LEFT IMAGE -->
        <div class="about-left">
            <img src="{{ asset('images/about1.png') }}" class="about-image" alt="About Product">
        </div>

        <!-- RIGHT TEXT -->
        <div class="about-right">
            <img src="{{ asset('images/aboutus1.png') }}" class="about-title" alt="About Us Title">

            <p class="about-desc">
                Setiap produk menyimpan cerita. Sesuatu dari Malang hadir untuk mengkurasi dan membawa kisah serta
                kehangatan Kota Malang langsung ke tangan Anda. Ini bukan hanya oleh-oleh, ini adalah kenangan manis
                yang bisa Anda nikmati lagi.
            </p>
        </div>

    </div>
</section>

<!-- CATEGORIES SECTION -->
<section class="categories-section">
    <div class="categories-container">

        <!-- TITLE PNG -->
        <img src="{{ asset('images/categories.png') }}" class="categories-title" alt="Categories">

        <!-- CATEGORY ICONS -->
        <div class="categories-list">

            <div class="category-item">
                <img src="{{ asset('images/snack.png') }}" class="category-icon" alt="Snack">
                <p>Snack</p>
            </div>

            <div class="category-item">
                <img src="{{ asset('images/fashion.png') }}" class="category-icon" alt="Fashion">
                <p>Fashion</p>
            </div>

            <div class="category-item">
                <img src="{{ asset('images/lukisan.png') }}" class="category-icon" alt="Lukisan">
                <p>Lukisan</p>
            </div>

            <div class="category-item">
                <img src="{{ asset('images/keychain.png') }}" class="category-icon" alt="Keychain">
                <p>Keychain</p>
            </div>

            <div class="category-item">
                <img src="{{ asset('images/parfum.png') }}" class="category-icon" alt="Parfum">
                <p>Parfum</p>
            </div>

            <div class="category-item">
                <img src="{{ asset('images/rajut.png') }}" class="category-icon" alt="Rajut">
                <p>Rajut</p>
            </div>

        </div>

        <!-- VIEW ALL BUTTON -->
        <div class="categories-btn-wrapper">
            <a href="#" class="categories-btn">View All <span>›</span></a>
        </div>

    </div>
</section>

<!-- Most Popular Productions -->
 <section class="popular-section">
    <div class="popular-header">
        <div>
            <h2 class="popular-title">Most Popular Products</h2>
            <p class="popular-subtitle">
                Berikut adalah beberapa produk yang populer di toko kami
            </p>
        </div>

        <button class="view-all-btn">
            View ALL <span>➜</span>
        </button>
    </div>

    <div class="popular-products">
        <!-- PRODUCT CARD 1 -->
        <div class="product-card">
            <img src="img/product1.png" class="product-img">
            <p class="product-name">Mug Motif Kayutangan</p>

            <div class="product-prices">
                <span class="price-old">Rp32.500</span>
                <span class="price-new">Rp30.000</span>
            </div>

            <div class="product-icons">
                <img src="img/heart.png">
                <img src="img/cart.png">
                <img src="img/share.png">
            </div>
        </div>

        <!-- PRODUCT CARD 2 -->
        <div class="product-card">
            <img src="img/product2.png" class="product-img">
            <p class="product-name">Keripik Tempe Kayutangan</p>

            <div class="product-prices">
                <span class="price-old">Rp32.500</span>
                <span class="price-new">Rp30.000</span>
            </div>

            <div class="product-icons">
                <img src="img/heart.png">
                <img src="img/cart.png">
                <img src="img/share.png">
            </div>
        </div>

        <!-- PRODUCT CARD 3 -->
        <div class="product-card">
            <img src="img/product3.png" class="product-img">
            <p class="product-name">Mug Motif Kayutangan</p>

            <div class="product-prices">
                <span class="price-old">Rp32.500</span>
                <span class="price-new">Rp30.000</span>
            </div>

            <div class="product-icons">
                <img src="img/heart.png">
                <img src="img/cart.png">
                <img src="img/share.png">
            </div>
        </div>

        <!-- PRODUCT CARD 4 -->
        <div class="product-card">
            <img src="img/product4.png" class="product-img">
            <p class="product-name">Keripik Tempe Kayutangan</p>

            <div class="product-prices">
                <span class="price-old">Rp32.500</span>
                <span class="price-new">Rp30.000</span>
            </div>

            <div class="product-icons">
                <img src="img/heart.png">
                <img src="img/cart.png">
                <img src="img/share.png">
            </div>
        </div>
    </div>
</section>

@endsection

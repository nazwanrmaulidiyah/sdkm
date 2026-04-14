<!DOCTYPE html>
<html>
<head>
    <title>Admin – @yield('title')</title>

    {{-- Import CSS --}}
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body>

<div class="admin-wrapper">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <h2 class="sidebar-title">Admin Panel</h2>

    <ul class="sidebar-menu">
        <li><a href="/admin">Dashboard</a></li>
        <li><a href="{{ route('admin.products.index') }}">Produk</a></li>
        <li><a href="/admin/kategori_produk">Kategori Produk</a></li>
        <li><a href="{{ route('admin.collaborators.index') }}">Collaborators</a></li> <!-- tambah ini -->
    </ul>

    </aside>

    {{-- CONTENT --}}
    <main class="content">
        <h1 class="page-title">@yield('title')</h1>

        @yield('content')
    </main>

</div>

</body>
</html>

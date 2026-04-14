<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Auth' }}</title>

    {{-- CSS untuk halaman login/register --}}
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    {{-- CSS khusus navbar --}}
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
</head>

<body>

    {{-- Navbar --}}
    <x-navbar />

    <div class="container">
        @yield('content')
    </div>

</body>
</html>

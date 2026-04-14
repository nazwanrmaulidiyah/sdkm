<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>@yield('title', 'Store')</title>
    @vite(['resources/js/app.js'])
</head>

<body class="min-h-screen bg-[linear-gradient(90deg,#caa8a9_0%,#f3eaea_100%)]">

    {{-- NAVBAR --}}
    <x-navbar />

    {{-- MAIN CONTENT --}}
    <main class="container mx-auto px-6">
        @yield('content')
    </main>

    {{-- FOOTER DIPANGGIL DI SINI --}}
    <x-footer />

</body>
</html>

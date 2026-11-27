<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'BookHub — Temukan Buku Favorit Berikutnya')</title>
    <meta name="description" content="@yield('meta_description', 'BookHub adalah toko buku online yang menampilkan buku terlaris, kedatangan baru, dan berbagai kategori.')" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>
    @include('partials.header')

    @if (session('success'))
        <div class="container" style="padding-top:16px">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="container" style="padding-top:16px">
            <div class="alert alert-error">{{ session('error') }}</div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @yield('scripts')
</body>
</html>

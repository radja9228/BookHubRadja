<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="brand" aria-label="Beranda BookHub">
            <span class="brand-mark">BH</span>
            <span class="brand-name">BookHub</span>
        </a>
        <button class="nav-toggle" id="nav-toggle" aria-label="Buka menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <nav class="main-nav" id="main-nav">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('books.index') }}">Jelajahi Buku</a>
            <a href="{{ route('books.index') }}#categories">Kategori</a>
            <a href="{{ route('orders.index') }}">Pesanan Saya</a>
            <a href="{{ route('cart.index') }}" class="nav-cart" aria-label="Keranjang belanja">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                <span class="cart-badge" data-cart-count>{{ \App\Services\CartService::count(request()) }}</span>
            </a>
            <div class="auth-area">
                @auth
                    <a href="{{ route('orders.index') }}" class="nav-user">Halo, {{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-ghost">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login.select') }}" class="btn btn-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-outline">Daftar</a>
                @endauth
            </div>
        </nav>
    </div>
</header>

<script>
    (function () {
        var toggle = document.getElementById('nav-toggle');
        var nav = document.getElementById('main-nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                var open = nav.classList.toggle('open');
                toggle.classList.toggle('is-open', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
    })();
</script>

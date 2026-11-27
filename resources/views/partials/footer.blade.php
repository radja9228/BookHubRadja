<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col footer-brand">
            <div class="brand">
                <span class="brand-mark">BH</span>
                <span class="brand-name">BookHub</span>
            </div>
            <p class="footer-tagline">Temukan buku favorit berikutnya, dari nusantara dan mancanegara.</p>
        </div>
        <div class="footer-col">
            <h4>Tentang Kami</h4>
            <ul>
                <li><a href="{{ route('home') }}">Cerita Kami</a></li>
                <li><a href="{{ route('books.index') }}">Jelajahi Buku</a></li>
                <li><a href="{{ route('orders.index') }}">Lacak Pesanan</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Kontak</h4>
            <ul>
                <li>Jl. Membaca No. 17, Jakarta</li>
                <li>+62 21 555 0170</li>
                <li>hello@bookhub.id</li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Tautan Berguna</h4>
            <ul>
                <li><a href="{{ route('books.index') }}">Baru Tiba</a></li>
                <li><a href="{{ route('books.index') }}">Paling Laris</a></li>
                <li><a href="{{ route('cart.index') }}">Keranjang Anda</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; {{ date('Y') }} BookHub. Etalase prototipe.</p>
        </div>
    </div>
</footer>

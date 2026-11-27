@extends('layouts.store')

@section('title', 'BookHub — Temukan Buku Favorit Berikutnya')

@section('content')
  <!-- Hero -->
  <section class="hero">
    <div class="container hero-inner">
      <div class="hero-text">
        <h1>Temukan <span class="accent">Buku Favorit</span> Berikutnya</h1>
        <p>Dari novel terlaris hingga permata tersembunyi, BookHub menghadirkan koleksi pilihan dari nusantara dan mancanegara — diantar ke pintu Anda.</p>
        <div class="hero-cta">
          <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg">Jelajahi Buku</a>
          <a href="#categories" class="btn btn-outline btn-lg" style="color:#fff;border-color:rgba(255,255,255,0.5)">Lihat Kategori</a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat"><div class="num">1.200+</div><div class="label">Judul tersedia</div></div>
          <div class="hero-stat"><div class="num">{{ $categories->count() }}</div><div class="label">Kategori</div></div>
          <div class="hero-stat"><div class="num">Gratis</div><div class="label">Ongkir di atas Rp 200rb</div></div>
        </div>
      </div>
      <div class="hero-img">
        <img src="https://images.pexels.com/photos/37447589/pexels-photo-37447589.jpeg?auto=compress&cs=tinysrgb&h=650&w=940" alt="Koridor rak buku yang hangat dan nyaman di toko buku" />
      </div>
    </div>
  </section>

  <!-- Featured books -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div>
          <h2>Buku Pilihan</h2>
          <div class="sub">Bacaan pilihan yang kami rasa akan Anda sukai</div>
        </div>
        <a href="{{ route('books.index') }}">Lihat semua &rarr;</a>
      </div>
      <div class="book-grid">
        @forelse ($featured as $book)
          @include('partials.book-card', ['book' => $book])
        @empty
          <p>Belum ada buku pilihan.</p>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Categories -->
  <section class="section" id="categories" style="background:var(--white);border-top:1px solid var(--line);border-bottom:1px solid var(--line)">
    <div class="container">
      <div class="section-head">
        <div>
          <h2>Kategori Populer</h2>
          <div class="sub">Temukan bacaan berikutnya berdasarkan genre</div>
        </div>
        <a href="{{ route('books.index') }}">Semua buku &rarr;</a>
      </div>
      <div class="category-row">
        @foreach ($categories as $category)
          <a class="category-chip" href="{{ route('books.index', ['category' => $category->slug]) }}">
            {{ $category->name }}
            <span class="count">{{ $category->books_count }}</span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Best sellers -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div>
          <h2>Paling Laris</h2>
          <div class="sub">Yang sedang dibaca pembaca kami sekarang</div>
        </div>
        <a href="{{ route('books.index') }}">Lihat semua &rarr;</a>
      </div>
      <div class="book-grid">
        @forelse ($bestsellers as $book)
          @include('partials.book-card', ['book' => $book])
        @empty
          <p>Belum ada buku terlaris.</p>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Promo banner -->
  <section class="section">
    <div class="container">
      <div class="promo">
        <h2>Gratis ongkir untuk pesanan di atas Rp 200.000</h2>
        <p>Penuhi rak favorit Anda — setiap pesanan di atas Rp 200.000 dikirim gratis, ke mana saja di Indonesia.</p>
        <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg">Mulai Belanja</a>
      </div>
    </div>
  </section>
@endsection

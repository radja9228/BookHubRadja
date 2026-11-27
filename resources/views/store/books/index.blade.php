@extends('layouts.store')

@section('title', 'Jelajahi Buku — BookHub')

@section('content')
  <div class="page-head">
    <div class="container">
      <h1>Jelajahi Buku</h1>
      <p>Jelajahi seluruh koleksi kami. Cari berdasarkan judul atau penulis, saring berdasarkan kategori, dan urutkan untuk menemukan persis yang Anda cari.</p>
    </div>
  </div>

  <div class="container">
    <div class="breadcrumbs"><a href="{{ route('home') }}">Beranda</a><span class="sep">/</span>Jelajahi Buku</div>

    <div class="catalog-layout">
      <aside class="filters" id="filters">
        <div class="filter-group">
          <div class="label">Kategori</div>
          <ul class="filter-list">
            <li>
              <a class="filter-chip {{ $activeCategory === '' ? 'active' : '' }}" href="{{ route('books.index', array_filter(['q' => $search, 'sort' => $sort !== 'default' ? $sort : null])) }}">
                Semua buku <span class="count">{{ $categories->sum('books_count') }}</span>
              </a>
            </li>
            @foreach ($categories as $category)
              <li>
                <a class="filter-chip {{ $activeCategory === $category->slug ? 'active' : '' }}" href="{{ route('books.index', array_filter(['category' => $category->slug, 'q' => $search, 'sort' => $sort !== 'default' ? $sort : null])) }}">
                  {{ $category->name }} <span class="count">{{ $category->books_count }}</span>
                </a>
              </li>
            @endforeach
          </ul>
        </div>
        <a href="{{ route('books.index') }}" class="btn btn-ghost btn-sm btn-block">Hapus semua filter</a>
      </aside>

      <div class="catalog-main">
        <form method="GET" action="{{ route('books.index') }}" class="toolbar">
          @if ($activeCategory)
            <input type="hidden" name="category" value="{{ $activeCategory }}" />
          @endif
          <div class="search-box">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari berdasarkan judul atau penulis…" aria-label="Cari buku" />
          </div>
          <select class="sort-select" name="sort" aria-label="Urutkan buku" onchange="this.form.submit()">
            <option value="default" {{ $sort === 'default' ? 'selected' : '' }}>Urutan: Bawaan</option>
            <option value="price-asc" {{ $sort === 'price-asc' ? 'selected' : '' }}>Harga: Terendah ke Tertinggi</option>
            <option value="price-desc" {{ $sort === 'price-desc' ? 'selected' : '' }}>Harga: Tertinggi ke Terendah</option>
            <option value="title-asc" {{ $sort === 'title-asc' ? 'selected' : '' }}>Judul: A ke Z</option>
            <option value="title-desc" {{ $sort === 'title-desc' ? 'selected' : '' }}>Judul: Z ke A</option>
          </select>
        </form>

        <div class="catalog-results-head">
          <span class="count">{{ $books->total() }} buku ditemukan</span>
        </div>

        @if ($books->count())
          <div class="book-grid">
            @foreach ($books as $book)
              @include('partials.book-card', ['book' => $book])
            @endforeach
          </div>
          <div style="margin-top:32px">{{ $books->links() }}</div>
        @else
          <div class="empty-state">
            <div class="emoji">&#128218;</div>
            <h3>Buku tidak ditemukan</h3>
            <p>Coba kata kunci lain, ganti kategori, atau hapus filter Anda.</p>
            <a href="{{ route('books.index') }}" class="btn btn-outline btn-sm" style="margin-top:14px">Hapus filter</a>
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection

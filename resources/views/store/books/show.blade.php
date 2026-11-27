@extends('layouts.store')

@section('title', $book->title.' — BookHub')

@section('content')
  <div class="container">
    <div class="breadcrumbs">
      <a href="{{ route('home') }}">Beranda</a><span class="sep">/</span>
      <a href="{{ route('books.index') }}">Jelajahi Buku</a><span class="sep">/</span>
      <span>{{ $book->title }}</span>
    </div>

    <div class="detail-layout">
      <div class="detail-cover">
        <img src="{{ $book->cover }}" alt="Sampul {{ $book->title }}" />
      </div>
      <div class="detail-info">
        <p class="book-category">{{ $book->category->name }}</p>
        <h1>{{ $book->title }}</h1>
        <p class="book-author">oleh {{ $book->author }}</p>
        <p class="detail-meta">{{ $book->publisher }} &middot; ISBN {{ $book->isbn }}</p>

        <div class="detail-price">{{ format_idr($book->price) }}</div>

        <div style="margin:8px 0 18px">
          @if ($book->isOutOfStock())
            <span class="badge badge-out">Stok habis</span>
          @elseif($book->isLowStock())
            <span class="badge badge-low">Sisa {{ $book->stock }} eksemplar</span>
          @else
            <span class="badge badge-in">Tersedia ({{ $book->stock }} eksemplar)</span>
          @endif
        </div>

        <form method="POST" action="{{ route('cart.add') }}" class="detail-actions">
          @csrf
          <input type="hidden" name="book_id" value="{{ $book->id }}" />
          <label class="qty-label" for="quantity">Jumlah</label>
          <input class="form-control qty-input" type="number" id="quantity" name="quantity" value="1" min="1" max="{{ max($book->stock, 1) }}" {{ $book->isOutOfStock() ? 'disabled' : '' }} />
          <button type="submit" class="btn btn-primary btn-lg" {{ $book->isOutOfStock() ? 'disabled' : '' }}>
            {{ $book->isOutOfStock() ? 'Tidak Tersedia' : 'Tambah ke Keranjang' }}
          </button>
        </form>

        <h3 style="margin-top:32px">Deskripsi</h3>
        <p class="detail-desc">{{ $book->description }}</p>
      </div>
    </div>

    @if ($related->count())
      <section class="section">
        <div class="section-head">
          <div>
            <h2>Buku Serupa</h2>
            <div class="sub">Kategori {{ $book->category->name }}</div>
          </div>
        </div>
        <div class="book-grid">
          @foreach ($related as $relatedBook)
            @include('partials.book-card', ['book' => $relatedBook])
          @endforeach
        </div>
      </section>
    @endif
  </div>
@endsection

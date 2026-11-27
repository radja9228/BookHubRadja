@extends('layouts.store')

@section('title', 'Keranjang Belanja — BookHub')

@section('content')
  <div class="page-head">
    <div class="container">
      <h1>Keranjang Belanja</h1>
      <p>Tinjau item Anda, sesuaikan jumlah, dan bersiap untuk membayar.</p>
    </div>
  </div>

  <div class="container">
    <div class="breadcrumbs"><a href="{{ route('home') }}">Beranda</a><span class="sep">/</span>Keranjang Belanja</div>

    @if ($items->isEmpty())
      <div class="empty-state" style="margin:48px 0 80px">
        <div class="emoji">&#128722;</div>
        <h3>Keranjang Anda kosong</h3>
        <p>Tambahkan beberapa buku ke keranjang sebelum membayar.</p>
        <a href="{{ route('books.index') }}" class="btn btn-primary" style="margin-top:16px">Jelajahi Buku</a>
      </div>
    @else
      <div class="cart-layout">
        <div class="cart-items">
          @foreach ($items as $item)
            <div class="cart-item">
              <img class="cart-cover" src="{{ $item->book->cover }}" alt="Sampul {{ $item->book->title }}" />
              <div class="cart-info">
                <a class="cart-title" href="{{ route('books.show', $item->book) }}">{{ $item->book->title }}</a>
                <p class="cart-meta">oleh {{ $item->book->author }} &middot; {{ format_idr($item->book->price) }}</p>
                <form method="POST" action="{{ route('cart.remove', $item->book) }}">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="link-danger">Hapus</button>
                </form>
              </div>
              <form method="POST" action="{{ route('cart.update', $item->book) }}" class="cart-qty">
                @csrf
                @method('PATCH')
                <input class="form-control" type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->book->stock }}" />
                <button type="submit" class="btn btn-ghost btn-sm">Perbarui</button>
              </form>
              <div class="cart-line-total">{{ format_idr($item->book->price * $item->quantity) }}</div>
            </div>
          @endforeach
        </div>

        <aside class="summary-card">
          <h3>Ringkasan</h3>
          <div class="summary-line"><span>Subtotal</span><span>{{ format_idr($subtotal) }}</span></div>
          <div class="summary-line"><span>Ongkir</span><span>{{ $shipping === 0 ? 'Gratis' : format_idr($shipping) }}</span></div>
          <div class="summary-line total"><span>Total</span><span>{{ format_idr($total) }}</span></div>
          <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg btn-block" style="margin-top:18px">Lanjut ke Pembayaran</a>
        </aside>
      </div>
    @endif
  </div>
@endsection

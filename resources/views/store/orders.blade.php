@extends('layouts.store')

@section('title', 'Pesanan Saya — BookHub')

@section('content')
  <div class="page-head">
    <div class="container">
      <h1>Pesanan Saya</h1>
      <p>Lacak status pesanan buku Anda di sini.</p>
    </div>
  </div>

  <div class="container">
    @if ($orders->isEmpty())
      <div class="empty-state" style="margin:48px 0 80px">
        <div class="emoji">&#128230;</div>
        <h3>Belum ada pesanan</h3>
        <p>Saat Anda membuat pesanan, pesanan akan muncul di sini agar Anda dapat melacak statusnya.</p>
        <a href="{{ route('books.index') }}" class="btn btn-primary" style="margin-top:16px">Jelajahi Buku</a>
      </div>
    @else
      <div class="order-list">
        @foreach ($orders as $order)
          <div class="order-card">
            <div class="order-card-head">
              <div>
                <div class="oid">Pesanan {{ $order->id }}</div>
                <div class="odate">Dibuat {{ $order->created_at->translatedFormat('d M Y') }} pukul {{ $order->created_at->format('H:i') }}</div>
              </div>
              <span class="status-pill {{ $order->status }}">{{ status_label($order->status) }}</span>
            </div>
            <div class="order-card-body">
              <div class="order-items-mini">
                @foreach ($order->items as $item)
                  <div class="order-item-mini">
                    <span class="title">{{ $item->book_title }} <span class="qty">× {{ $item->quantity }}</span></span>
                    <span>{{ format_idr($item->price * $item->quantity) }}</span>
                  </div>
                @endforeach
              </div>
              <div class="order-total-row">
                <span>Total ({{ $order->items->sum('quantity') }} item)</span>
                <span>{{ format_idr($order->total) }}</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
@endsection

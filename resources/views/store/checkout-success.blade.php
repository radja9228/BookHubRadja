@extends('layouts.store')

@section('title', 'Pesanan Dikonfirmasi — BookHub')

@section('content')
  <div class="container" style="padding-top:32px">
    @if (! $order)
      <div class="empty-state" style="margin:48px 0 80px">
        <div class="emoji">&#128269;</div>
        <h3>Pesanan tidak ditemukan</h3>
        <p>Kami tidak menemukan pesanan terbaru untuk dikonfirmasi. Jelajahi katalog untuk membuat pesanan.</p>
        <a href="{{ route('books.index') }}" class="btn btn-primary" style="margin-top:16px">Jelajahi Buku</a>
      </div>
    @else
      <div class="confirm-hero">
        <div class="confirm-icon">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h1>Terima kasih atas pesanan Anda!</h1>
        <p>Pesanan <strong>{{ $order->id }}</strong> telah dibuat dan tersimpan di database kami.</p>
      </div>
      <div class="confirm-card form-card">
        <h3>Detail Pesanan</h3>
        <div class="order-items-mini">
          @foreach ($order->items as $item)
            <div class="order-item-mini">
              <span class="title">{{ $item->book_title }} <span class="qty">× {{ $item->quantity }}</span></span>
              <span>{{ format_idr($item->price * $item->quantity) }}</span>
            </div>
          @endforeach
        </div>
        <div class="summary-line"><span>Subtotal</span><span>{{ format_idr($order->subtotal) }}</span></div>
        <div class="summary-line"><span>Ongkir</span><span>{{ $order->shipping_cost === 0 ? 'Gratis' : format_idr($order->shipping_cost) }}</span></div>
        <div class="summary-line total"><span>Total</span><span>{{ format_idr($order->total) }}</span></div>
        <div class="summary-line" style="margin-top:14px"><span>Pembayaran</span><span>{{ payment_label($order->payment_method) }}</span></div>
        <div class="summary-line"><span>Dikirim ke</span><span>{{ $order->customer_name }}, {{ $order->shipping_city }}</span></div>
        <div style="display:flex;gap:12px;margin-top:22px;flex-wrap:wrap">
          <a href="{{ route('orders.index') }}" class="btn btn-primary">Lihat Pesanan Saya</a>
          <a href="{{ route('books.index') }}" class="btn btn-ghost">Lanjutkan Belanja</a>
        </div>
      </div>
    @endif
  </div>
@endsection

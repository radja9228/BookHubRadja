@extends('layouts.store')

@section('title', 'Pembayaran — BookHub')

@section('content')
  <div class="container" style="padding-top:32px">
    @if ($empty)
      <div class="empty-state" style="margin:48px 0 80px">
        <div class="emoji">&#128722;</div>
        <h3>Keranjang Anda kosong</h3>
        <p>Tambahkan beberapa buku ke keranjang sebelum membayar.</p>
        <a href="{{ route('books.index') }}" class="btn btn-primary" style="margin-top:16px">Jelajahi Buku</a>
      </div>
    @else
      <div class="checkout-layout">
        <div class="form-card">
          <h3 style="margin-bottom:18px">Informasi Pengiriman</h3>

          <form method="POST" action="{{ route('checkout.store') }}" novalidate>
            @csrf
            <div class="form-grid-2">
              <div class="form-group">
                <label for="full_name">Nama lengkap *</label>
                <input class="form-control @error('full_name') error @enderror" id="full_name" name="full_name" type="text" value="{{ old('full_name', auth()->user()->name ?? '') }}" required />
                @error('full_name')<div class="field-error show">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label for="email">Email *</label>
                <input class="form-control @error('email') error @enderror" id="email" name="email" type="email" value="{{ old('email', auth()->user()->email ?? '') }}" required />
                @error('email')<div class="field-error show">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label for="phone">Nomor telepon *</label>
                <input class="form-control @error('phone') error @enderror" id="phone" name="phone" type="tel" value="{{ old('phone') }}" required />
                @error('phone')<div class="field-error show">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label for="postal_code">Kode pos *</label>
                <input class="form-control @error('postal_code') error @enderror" id="postal_code" name="postal_code" type="text" value="{{ old('postal_code') }}" required />
                @error('postal_code')<div class="field-error show">{{ $message }}</div>@enderror
              </div>
            </div>
            <div class="form-group">
              <label for="address1">Alamat jalan *</label>
              <input class="form-control @error('address1') error @enderror" id="address1" name="address1" type="text" value="{{ old('address1') }}" required />
              @error('address1')<div class="field-error show">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
              <label for="address2">Apartemen, unit, dll. (opsional)</label>
              <input class="form-control" id="address2" name="address2" type="text" value="{{ old('address2') }}" />
            </div>
            <div class="form-grid-2">
              <div class="form-group">
                <label for="city">Kota *</label>
                <input class="form-control @error('city') error @enderror" id="city" name="city" type="text" value="{{ old('city') }}" required />
                @error('city')<div class="field-error show">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label for="state">Provinsi *</label>
                <input class="form-control @error('state') error @enderror" id="state" name="state" type="text" value="{{ old('state') }}" required />
                @error('state')<div class="field-error show">{{ $message }}</div>@enderror
              </div>
            </div>

            <h3 style="margin:26px 0 16px">Metode Pembayaran</h3>
            <div class="payment-options">
              @foreach (['card_test' => ['Kartu Tes', 'Kartu simulasi — tanpa tagihan sungguhan'], 'cod' => ['Bayar di Tempat', 'Bayar tunai saat pesanan tiba'], 'bank' => ['Transfer Bank', 'Transfer manual dengan konfirmasi pesanan']] as $value => [$label, $desc])
                <label class="payment-option {{ old('payment', 'card_test') === $value ? 'selected' : '' }}">
                  <input type="radio" name="payment" value="{{ $value }}" {{ old('payment', 'card_test') === $value ? 'checked' : '' }} />
                  <span class="pm-info"><span class="pm-name">{{ $label }}</span><span class="pm-desc">{{ $desc }}</span></span>
                </label>
              @endforeach
            </div>
            @error('payment')<div class="field-error show">{{ $message }}</div>@enderror

            <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top:24px">Buat Pesanan</button>
          </form>
        </div>

        <aside class="summary-card">
          <h3>Ringkasan Pesanan</h3>
          <div class="order-summary-items">
            @foreach ($items as $item)
              <div class="summary-item">
                <img src="{{ $item->book->cover }}" alt="Sampul {{ $item->book->title }}" />
                <div>
                  <div class="si-title">{{ $item->book->title }}</div>
                  <div class="si-meta">{{ format_idr($item->book->price) }} × {{ $item->quantity }}</div>
                </div>
                <div class="si-price">{{ format_idr($item->book->price * $item->quantity) }}</div>
              </div>
            @endforeach
          </div>
          <div class="summary-line"><span>Subtotal</span><span>{{ format_idr($subtotal) }}</span></div>
          <div class="summary-line"><span>Ongkir</span><span>{{ $shipping === 0 ? 'Gratis' : format_idr($shipping) }}</span></div>
          <div class="summary-line total"><span>Total</span><span>{{ format_idr($total) }}</span></div>
        </aside>
      </div>
    @endif
  </div>
@endsection

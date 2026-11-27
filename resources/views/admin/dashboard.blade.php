@extends('layouts.admin')

@section('title', 'Dashboard Admin — BookHub')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan performa toko BookHub hari ini')

@section('content')
  <div class="admin-stat-grid">
    <div class="admin-stat-card" style="--stat-color:#2563eb;--stat-soft:#dbeafe">
      <div class="admin-stat-top"><span class="admin-stat-label">Total Penjualan</span></div>
      <div class="admin-stat-value">{{ format_idr($totalSales) }}</div>
      <div class="admin-stat-trend">{{ $activeOrders }} pesanan aktif</div>
    </div>
    <div class="admin-stat-card" style="--stat-color:#0ea5a4;--stat-soft:#ccfbf1">
      <div class="admin-stat-top"><span class="admin-stat-label">Total Buku</span></div>
      <div class="admin-stat-value">{{ $totalBooks }}</div>
      <div class="admin-stat-trend">{{ $availableBooks }} tersedia</div>
    </div>
    <div class="admin-stat-card" style="--stat-color:#7c3aed;--stat-soft:#ede9fe">
      <div class="admin-stat-top"><span class="admin-stat-label">Total Pelanggan</span></div>
      <div class="admin-stat-value">{{ $totalCustomers }}</div>
      <div class="admin-stat-trend">pelanggan terdaftar</div>
    </div>
    <div class="admin-stat-card" style="--stat-color:#f59e0b;--stat-soft:#fef3c7">
      <div class="admin-stat-top"><span class="admin-stat-label">Total Pesanan</span></div>
      <div class="admin-stat-value">{{ $totalOrders }}</div>
      <div class="admin-stat-trend">{{ $pendingOrders }} menunggu</div>
    </div>
  </div>

  <div class="admin-grid-2">
    <section class="admin-card">
      <div class="admin-card-head"><h3>Pesanan Terbaru</h3><a href="{{ route('admin.orders.index') }}">Lihat semua</a></div>
      <div class="admin-card-body">
        <div class="admin-order-list">
          @forelse ($recentOrders as $order)
            <div class="admin-order-item">
              <div class="admin-order-info">
                <strong>{{ $order->id }}</strong>
                <span>{{ $order->customer_name }} · {{ $order->created_at->translatedFormat('d M Y') }}</span>
              </div>
              <span class="admin-order-total">{{ format_idr($order->total) }}</span>
            </div>
          @empty
            <p style="color:var(--admin-muted);font-size:12px;padding:16px 0">Belum ada pesanan.</p>
          @endforelse
        </div>
      </div>
    </section>

    <section class="admin-card">
      <div class="admin-card-head"><h3>Buku Terlaris</h3><a href="{{ route('admin.books.index') }}">Kelola buku</a></div>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead><tr><th>Buku</th><th>Kategori</th><th>Stok</th><th>Harga</th></tr></thead>
          <tbody>
            @forelse ($topBooks as $book)
              <tr>
                <td><strong>{{ $book->title }}</strong></td>
                <td>{{ $book->category->name }}</td>
                <td>{{ $book->stock }} eksemplar</td>
                <td><strong>{{ format_idr($book->price) }}</strong></td>
              </tr>
            @empty
              <tr><td colspan="4">Belum ada buku.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
@endsection

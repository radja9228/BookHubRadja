@extends('layouts.admin')

@section('title', 'Laporan — BookHub Admin')
@section('page_title', 'Laporan')
@section('page_subtitle', 'Analisis performa penjualan dan pertumbuhan toko')

@section('content')
  <div class="admin-stat-grid">
    <div class="admin-report-stat"><p>Total Penjualan</p><strong>{{ format_idr($totalSales) }}</strong></div>
    <div class="admin-report-stat"><p>Total Pesanan</p><strong>{{ $totalOrders }}</strong></div>
    <div class="admin-report-stat"><p>Total Pelanggan</p><strong>{{ $totalCustomers }}</strong></div>
    <div class="admin-report-stat"><p>Total Buku Terjual</p><strong>{{ $totalItemsSold }}</strong></div>
  </div>

  <section class="admin-card">
    <div class="admin-card-head"><h3>Kategori Terlaris</h3><span>Berdasarkan penjualan</span></div>
    <div class="admin-card-body">
      <div class="admin-order-list">
        @forelse ($topCategories as $category)
          <div class="admin-order-item">
            <div class="admin-order-info">
              <strong>{{ $category['name'] }}</strong>
              <span>{{ $category['qty'] }} buku terjual</span>
            </div>
          </div>
        @empty
          <p style="color:var(--admin-muted);font-size:12px;padding:16px 0">Belum ada data penjualan.</p>
        @endforelse
      </div>
    </div>
  </section>
@endsection

@extends('layouts.admin')

@section('title', 'Manajemen Pesanan — BookHub Admin')
@section('page_title', 'Manajemen Pesanan')
@section('page_subtitle', 'Pantau dan proses seluruh pesanan pelanggan')

@section('content')
  <section class="admin-card admin-table-card">
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>No. Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
          @forelse ($orders as $order)
            <tr>
              <td><strong>{{ $order->id }}</strong></td>
              <td>
                <strong>{{ $order->customer_name }}</strong>
                <span class="admin-cell-sub">{{ $order->customer_email }}</span>
              </td>
              <td>{{ $order->created_at->translatedFormat('d M Y') }}</td>
              <td><strong>{{ format_idr($order->total) }}</strong></td>
              <td><span class="admin-badge {{ $order->status }}">{{ status_label($order->status) }}</span></td>
              <td>
                <div class="admin-actions">
                  <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                    @csrf
                    @method('PATCH')
                    <select class="admin-select" name="status" onchange="this.form.submit()">
                      @foreach (['pending' => 'Menunggu', 'processing' => 'Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                        <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                      @endforeach
                    </select>
                  </form>
                  <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="admin-action delete">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6">Belum ada pesanan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="admin-table-foot">
      <span>{{ $orders->firstItem() ? 'Menampilkan '.$orders->firstItem().'–'.$orders->lastItem().' dari '.$orders->total() : 'Tidak ada data' }}</span>
      {{ $orders->links() }}
    </div>
  </section>
@endsection

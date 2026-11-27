@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan — BookHub Admin')
@section('page_title', 'Manajemen Pelanggan')
@section('page_subtitle', 'Lihat dan kelola informasi pelanggan BookHub')

@section('content')
  <section class="admin-card admin-table-card">
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Pelanggan</th><th>Kontak</th><th>Bergabung</th><th>Total Pesanan</th><th>Aksi</th></tr></thead>
        <tbody>
          @forelse ($customers as $customer)
            <tr>
              <td>
                <strong>{{ $customer->name }}</strong>
                <span class="admin-cell-sub">Pelanggan aktif</span>
              </td>
              <td>
                <strong>{{ $customer->email }}</strong>
                <span class="admin-cell-sub">{{ $customer->phone ?? '-' }}</span>
              </td>
              <td>{{ $customer->created_at->translatedFormat('d M Y') }}</td>
              <td><strong>{{ $customer->orders_count }}</strong> pesanan</td>
              <td>
                <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('Hapus pelanggan ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="admin-action delete">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5">Belum ada pelanggan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="admin-table-foot">
      <span>{{ $customers->firstItem() ? 'Menampilkan '.$customers->firstItem().'–'.$customers->lastItem().' dari '.$customers->total() : 'Tidak ada data' }}</span>
      {{ $customers->links() }}
    </div>
  </section>
@endsection

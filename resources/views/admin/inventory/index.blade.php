@extends('layouts.admin')

@section('title', 'Manajemen Inventaris — BookHub Admin')
@section('page_title', 'Manajemen Inventaris')
@section('page_subtitle', 'Pantau tingkat stok dan ketersediaan buku')

@section('content')
  <div class="admin-stat-grid">
    <div class="admin-stat-card" style="--stat-color:#2563eb;--stat-soft:#dbeafe">
      <div class="admin-stat-top"><span class="admin-stat-label">Total SKU</span></div>
      <div class="admin-stat-value">{{ $books->total() }}</div>
      <div class="admin-stat-trend">semua judul aktif</div>
    </div>
    <div class="admin-stat-card" style="--stat-color:#16a34a;--stat-soft:#dcfce7">
      <div class="admin-stat-top"><span class="admin-stat-label">Stok Tersedia</span></div>
      <div class="admin-stat-value">{{ $totalStock }}</div>
      <div class="admin-stat-trend">total eksemplar</div>
    </div>
    <div class="admin-stat-card" style="--stat-color:#f59e0b;--stat-soft:#fef3c7">
      <div class="admin-stat-top"><span class="admin-stat-label">Stok Menipis</span></div>
      <div class="admin-stat-value">{{ $lowStock }}</div>
      <div class="admin-stat-trend">perlu segera diisi</div>
    </div>
    <div class="admin-stat-card" style="--stat-color:#dc2626;--stat-soft:#fee2e2">
      <div class="admin-stat-top"><span class="admin-stat-label">Stok Habis</span></div>
      <div class="admin-stat-value">{{ $outStock }}</div>
      <div class="admin-stat-trend">tidak tersedia</div>
    </div>
  </div>

  <section class="admin-card admin-table-card">
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Buku</th><th>Kategori</th><th>Stok Saat Ini</th><th>Status</th><th>Atur Stok</th></tr></thead>
        <tbody>
          @forelse ($books as $book)
            @php($stockStatus = $book->stock === 0 ? 'out' : ($book->stock <= 5 ? 'low' : 'available'))
            @php($label = ['out' => 'Stok Habis', 'low' => 'Stok Menipis', 'available' => 'Tersedia'][$stockStatus])
            <tr>
              <td><strong>{{ $book->title }}</strong></td>
              <td>{{ $book->category->name }}</td>
              <td>{{ $book->stock }} eksemplar</td>
              <td><span class="admin-badge {{ $stockStatus }}">{{ $label }}</span></td>
              <td>
                <form method="POST" action="{{ route('admin.inventory.stock', $book) }}" style="display:flex;gap:8px;align-items:center">
                  @csrf
                  @method('PATCH')
                  <input class="form-control" style="max-width:90px" type="number" name="stock" value="{{ $book->stock }}" min="0" required />
                  <button type="submit" class="admin-btn admin-btn-secondary">Simpan</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5">Belum ada buku.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="admin-table-foot">
      <span>{{ $books->firstItem() ? 'Menampilkan '.$books->firstItem().'–'.$books->lastItem().' dari '.$books->total() : 'Tidak ada data' }}</span>
      {{ $books->links() }}
    </div>
  </section>
@endsection

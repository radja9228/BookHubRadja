@extends('layouts.admin')

@section('title', 'Manajemen Buku — BookHub Admin')
@section('page_title', 'Manajemen Buku')
@section('page_subtitle', 'Kelola katalog, harga, dan ketersediaan buku')

@section('content')
  <div class="admin-page-heading">
    <div><h2>Buku</h2><p>{{ $books->total() }} judul terdaftar</p></div>
    <div class="admin-heading-actions">
      <a class="admin-btn admin-btn-primary" href="{{ route('admin.books.create') }}">+ Tambah Buku</a>
    </div>
  </div>

  <section class="admin-card admin-table-card">
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr><th>Buku</th><th>Penulis</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @forelse ($books as $book)
            <tr>
              <td><strong>{{ $book->title }}</strong></td>
              <td>{{ $book->author }}</td>
              <td><span class="admin-badge processing">{{ $book->category->name }}</span></td>
              <td><strong>{{ format_idr($book->price) }}</strong></td>
              <td>{{ $book->stock }} eksemplar</td>
              <td>
                <div class="admin-actions">
                  <a class="admin-action" href="{{ route('admin.books.edit', $book) }}">Edit</a>
                  <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="admin-action delete">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6">Belum ada buku.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="admin-table-foot">
      <span>{{ $books->firstItem() ? 'Menampilkan '.$books->firstItem().'–'.$books->lastItem().' dari '.$books->total() : 'Tidak ada data' }}</span>
      {{ $books->links('pagination.bookhub') }}
    </div>
  </section>
@endsection

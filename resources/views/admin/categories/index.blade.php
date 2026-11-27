@extends('layouts.admin')

@section('title', 'Manajemen Kategori — BookHub Admin')
@section('page_title', 'Manajemen Kategori')
@section('page_subtitle', 'Atur kategori untuk memudahkan pelanggan menemukan buku')

@section('content')
  <div class="admin-page-heading">
    <div><h2>Kategori</h2><p>{{ $categories->count() }} kategori aktif</p></div>
  </div>

  <section class="admin-card" style="max-width:560px;margin-bottom:20px">
    <form method="POST" action="{{ route('admin.categories.store') }}" style="display:flex;gap:10px">
      @csrf
      <input class="form-control" type="text" name="name" placeholder="Nama kategori baru" required />
      <button type="submit" class="admin-btn admin-btn-primary">Tambah</button>
    </form>
    @error('name')<div class="field-error show" style="margin-top:8px">{{ $message }}</div>@enderror
  </section>

  <section class="admin-card admin-table-card">
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>No</th><th>Nama Kategori</th><th>Slug</th><th>Jumlah Buku</th><th>Aksi</th></tr></thead>
        <tbody>
          @forelse ($categories as $index => $category)
            <tr>
              <td>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
              <td>
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" style="display:flex;gap:8px;align-items:center">
                  @csrf
                  @method('PUT')
                  <input class="form-control" style="max-width:220px" name="name" value="{{ $category->name }}" required />
                  <button type="submit" class="admin-action">Simpan</button>
                </form>
              </td>
              <td class="admin-cell-sub">{{ $category->slug }}</td>
              <td>{{ $category->books_count }} buku</td>
              <td>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="admin-action delete">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5">Belum ada kategori.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection

@extends('layouts.admin')

@section('title', $book->exists ? 'Edit Buku — BookHub Admin' : 'Tambah Buku — BookHub Admin')
@section('page_title', $book->exists ? 'Edit Buku' : 'Tambah Buku')
@section('page_subtitle', 'Isi detail buku dengan lengkap')

@section('content')
  <div class="admin-page-heading">
    <div><h2>{{ $book->exists ? 'Edit: '.$book->title : 'Buku Baru' }}</h2><p>Semua kolom bertanda * wajib diisi</p></div>
  </div>

  <section class="admin-card" style="max-width:720px">
    <form method="POST" action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}">
      @csrf
      @if ($book->exists)
        @method('PUT')
      @endif

      <div class="form-grid-2">
        <div class="form-group">
          <label for="title">Judul *</label>
          <input class="form-control" id="title" name="title" value="{{ old('title', $book->title) }}" required />
          @error('title')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="author">Penulis *</label>
          <input class="form-control" id="author" name="author" value="{{ old('author', $book->author) }}" required />
          @error('author')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="isbn">ISBN *</label>
          <input class="form-control" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required />
          @error('isbn')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="publisher">Penerbit *</label>
          <input class="form-control" id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}" required />
          @error('publisher')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="category_id">Kategori *</label>
          <select class="form-control" id="category_id" name="category_id" required>
            @foreach ($categories as $category)
              <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
          </select>
          @error('category_id')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="price">Harga (Rp) *</label>
          <input class="form-control" id="price" name="price" type="number" min="0" value="{{ old('price', $book->price) }}" required />
          @error('price')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="stock">Stok *</label>
          <input class="form-control" id="stock" name="stock" type="number" min="0" value="{{ old('stock', $book->stock ?? 0) }}" required />
          @error('stock')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="cover">URL Sampul *</label>
          <input class="form-control" id="cover" name="cover" type="url" value="{{ old('cover', $book->cover) }}" required />
          @error('cover')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="form-group">
        <label for="description">Deskripsi *</label>
        <textarea class="form-control" id="description" name="description" rows="5" required>{{ old('description', $book->description) }}</textarea>
        @error('description')<div class="field-error show">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label style="display:flex;gap:8px;align-items:center">
          <input type="checkbox" name="featured" value="1" {{ old('featured', $book->featured) ? 'checked' : '' }} /> Buku pilihan (featured)
        </label>
        <label style="display:flex;gap:8px;align-items:center;margin-top:6px">
          <input type="checkbox" name="bestseller" value="1" {{ old('bestseller', $book->bestseller) ? 'checked' : '' }} /> Paling laris (bestseller)
        </label>
      </div>

      <div style="display:flex;gap:12px;margin-top:20px">
        <button type="submit" class="admin-btn admin-btn-primary">Simpan</button>
        <a href="{{ route('admin.books.index') }}" class="admin-btn admin-btn-secondary">Batal</a>
      </div>
    </form>
  </section>
@endsection

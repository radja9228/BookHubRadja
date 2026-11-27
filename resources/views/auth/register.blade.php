@extends('layouts.auth')

@section('title', 'Daftar — BookHub')

@section('content')
  <div class="center-page">
    <div class="form-card narrow">
      <h1 style="text-align:center">Buat akun Anda</h1>
      <p style="text-align:center;color:var(--ink-500);margin-bottom:22px">Bergabung dengan BookHub untuk membayar lebih cepat dan melacak pesanan</p>

      <div class="alert alert-error" {{ $errors->any() ? '' : 'hidden' }}>{{ $errors->first() ?? '' }}</div>

      <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="form-group">
          <label for="name">Nama lengkap</label>
          <input class="form-control @error('name') error @enderror" id="name" name="name" type="text" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required />
          @error('name')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input class="form-control @error('email') error @enderror" id="email" name="email" type="email" placeholder="anda@contoh.com" value="{{ old('email') }}" required />
          @error('email')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="password">Kata sandi</label>
          <input class="form-control @error('password') error @enderror" id="password" name="password" type="password" placeholder="Minimal 6 karakter" required />
          @error('password')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="confirm">Konfirmasi kata sandi</label>
          <input class="form-control @error('confirm') error @enderror" id="confirm" name="confirm" type="password" placeholder="Masukkan ulang kata sandi" required />
          @error('confirm')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">Buat Akun</button>
      </form>
      <p class="form-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
  </div>
@endsection

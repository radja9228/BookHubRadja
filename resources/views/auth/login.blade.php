@extends('layouts.auth')

@section('title', 'Customer Login — BookHub')

@section('content')
  <div class="center-page">
    <div class="form-card narrow customer-login-card">
      <div class="customer-login-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" /><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
        </svg>
        <span>Customer</span>
      </div>
      <h1 style="text-align:center">Selamat datang kembali</h1>
      <p style="text-align:center;color:var(--ink-500);margin-bottom:22px">Masuk ke akun BookHub Anda</p>

      <div class="alert alert-error" {{ $errors->any() ? '' : 'hidden' }}>{{ $errors->first() ?? '' }}</div>

      <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="form-group">
          <label for="email">Email</label>
          <input class="form-control @error('email') error @enderror" id="email" name="email" type="email" placeholder="anda@contoh.com" value="{{ old('email') }}" required />
          @error('email')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="password">Kata sandi</label>
          <input class="form-control @error('password') error @enderror" id="password" name="password" type="password" placeholder="Kata sandi Anda" required />
          @error('password')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk</button>
      </form>
      <a href="{{ route('login.select') }}" class="back-to-select">&larr; Kembali ke pilihan login</a>
      <p class="form-foot">Belum punya akun? <a href="{{ route('register') }}">Buat akun</a></p>
    </div>
  </div>
@endsection

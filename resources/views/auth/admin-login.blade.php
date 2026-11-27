@extends('layouts.auth')

@section('title', 'Admin Login — BookHub')

@section('content')
  <div class="center-page">
    <div class="form-card narrow admin-login-card">
      <div class="admin-login-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="7" rx="1" />
          <rect x="3" y="14" width="7" height="7" rx="1" /><rect x="14" y="14" width="7" height="7" rx="1" />
        </svg>
        <span>Admin Portal</span>
      </div>
      <h1 style="text-align:center">Admin Login</h1>
      <p style="text-align:center;color:var(--ink-500);margin-bottom:22px">Masuk ke Dashboard Admin BookHub</p>

      <div class="alert alert-error" {{ $errors->any() ? '' : 'hidden' }}>{{ $errors->first() ?? '' }}</div>

      <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf
        <div class="form-group">
          <label for="email">Email</label>
          <input class="form-control @error('email') error @enderror" id="email" name="email" type="email" placeholder="admin@bookhub.com" value="{{ old('email') }}" />
          @error('email')<div class="field-error show">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label for="password">Kata sandi</label>
          <input class="form-control" id="password" name="password" type="password" placeholder="Kata sandi Anda" />
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk</button>
      </form>
      <a href="{{ route('login.select') }}" class="back-to-select">&larr; Kembali ke pilihan login</a>
    </div>
  </div>
@endsection

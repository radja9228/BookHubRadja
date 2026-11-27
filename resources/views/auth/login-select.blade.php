@extends('layouts.auth')

@section('title', 'Pilih Login — BookHub')

@section('content')
  <div class="center-page">
    <div class="select-card">
      <div class="select-brand">
        <span class="brand-mark">BH</span>
        <span class="brand-name">BookHub</span>
      </div>
      <h1 class="select-title">Selamat datang di BookHub</h1>
      <p class="select-subtitle">Silakan pilih jalur masuk Anda untuk melanjutkan</p>

      <div class="select-grid">
        <a href="{{ route('admin.login') }}" class="select-option admin-option">
          <div class="select-icon admin-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="3" width="7" height="7" rx="1" />
              <rect x="3" y="14" width="7" height="7" rx="1" />
              <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>
          </div>
          <div class="select-option-body">
            <strong>Login sebagai Admin</strong>
            <span>Kelola toko, buku, pesanan, dan laporan</span>
          </div>
          <span class="select-arrow">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7" /></svg>
          </span>
        </a>

        <a href="{{ route('login') }}" class="select-option customer-option">
          <div class="select-icon customer-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
              <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
            </svg>
          </div>
          <div class="select-option-body">
            <strong>Login sebagai Customer</strong>
            <span>Jelajahi katalog dan beli buku favorit Anda</span>
          </div>
          <span class="select-arrow">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7" /></svg>
          </span>
        </a>
      </div>

      <p class="select-foot">Belum punya akun Customer? <a href="{{ route('register') }}">Daftar di sini</a></p>
    </div>
  </div>
@endsection

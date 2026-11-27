<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin — BookHub')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span class="admin-brand-mark">BH</span>
                <span><strong>BookHub</strong><small>Admin Portal</small></span>
            </a>
            <nav class="admin-nav">
                <div class="admin-nav-label">Menu Utama</div>
                @php($navItems = [
                    ['dashboard', 'Dashboard', route('admin.dashboard')],
                    ['books', 'Manajemen Buku', route('admin.books.index')],
                    ['categories', 'Manajemen Kategori', route('admin.categories.index')],
                    ['orders', 'Manajemen Pesanan', route('admin.orders.index')],
                    ['customers', 'Manajemen Pelanggan', route('admin.customers.index')],
                    ['inventory', 'Manajemen Inventaris', route('admin.inventory.index')],
                    ['reports', 'Laporan', route('admin.reports.index')],
                ])
                @foreach ($navItems as [$key, $label, $url])
                    <a class="admin-nav-link {{ request()->routeIs('admin.'.$key.'*') || (request()->routeIs('admin.dashboard') && $key === 'dashboard') ? 'active' : '' }}" href="{{ $url }}">
                        <span class="admin-nav-label-text">{{ $label }}</span>
                    </a>
                @endforeach
            </nav>
            <div class="admin-sidebar-foot">
                <div class="admin-profile">
                    <span class="admin-avatar">AR</span>
                    <div><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->email }}</span></div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin-top:8px">
                    @csrf
                    <button type="submit" class="admin-nav-link" style="width:100%;border:0;background:none;cursor:pointer;text-align:left">Keluar</button>
                </form>
            </div>
        </aside>

        <section class="admin-main">
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <div class="admin-topbar-title">
                        <h1>@yield('page_title', 'Dashboard')</h1>
                        <p>@yield('page_subtitle', 'Kelola toko buku Anda dengan mudah')</p>
                    </div>
                </div>
                <div class="admin-topbar-actions">
                    <a class="admin-view-store" href="{{ route('home') }}">Lihat Toko</a>
                    <div class="admin-user-menu">
                        <span class="admin-user-copy"><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></span>
                    </div>
                </div>
            </header>

            <main class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success" style="margin-bottom:16px">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-error" style="margin-bottom:16px">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </section>
    </div>
</body>
</html>

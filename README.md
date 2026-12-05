📚 BookHub — Platform Toko Buku Online

BookHub adalah aplikasi web e-commerce berbasis Laravel untuk penjualan buku secara daring. Proyek ini dilengkapi dengan fitur manajemen katalog, keranjang belanja, sistem administrasi toko (Admin Panel), serta integrasi gerbang pembayaran Midtrans Snap secara real-time.

✨ Fitur Utama

🛍️ Fitur Pelanggan (Storefront)

Katalog & Detail Buku: Menjelajahi daftar buku berdasarkan kategori serta melihat detail buku, harga (IDR), dan ketersediaan stok.

Keranjang Belanja: Menambah, memperbarui jumlah kuantitas, dan menghapus buku dari keranjang dengan perhitungan subtotal dan ongkos kirim otomatis.

Checkout & Validasi Stok: Pemeriksaan stok buku secara langsung saat proses pembuatan pesanan dengan transaksi database yang aman (DB::transaction).

Pembayaran Online (Midtrans Snap): Mendukung pembayaran melalui berbagai kanal (Virtual Account Bank, E-Wallet/QRIS, Minimarket, dll.) menggunakan pop-up Midtrans Snap.

Riwayat & Pelacakan Pesanan: Pelanggan dapat melihat status pesanan dan detail transaksi mereka.

🛠️ Fitur Admin (Dashboard)

Manajemen Buku & Kategori: Tambah, ubah, dan hapus data buku beserta kategorinya.

Manajemen Inventaris: Pembaruan stok buku secara cepat.

Manajemen Pesanan & Pelanggan: Memantau pesanan masuk, mengubah status pengiriman, dan mengelola data pelanggan.

Laporan Penjualan: Ringkasan laporan transaksi dan pendapatan toko.

💻 Teknologi yang Digunakan

Backend: PHP 8.2+, Laravel Framework

Frontend: Laravel Blade, CSS, JavaScript

Database: MySQL / MariaDB / SQLite

Payment Gateway: Midtrans PHP SDK (midtrans/midtrans-php)

Local Environment: Laravel Herd & Cloudflared (untuk pengujian webhook lokal)

🚀 Panduan Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer lokal Anda:

1. Clone Repositori

git clone https://github.com/radja9228/BookHubRadja.git
cd BookHubRadja


2. Instal Dependensi

Instal seluruh paket Composer dan Node.js yang dibutuhkan:

composer install
npm install && npm run build


3. Konfigurasi File .env

Salin file .env.example menjadi .env:

cp .env.example .env


Buka file .env dan sesuaikan konfigurasi database serta kredensial Midtrans Anda:

APP_NAME="BookHub"
APP_URL=http://bookhub-radja.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookhub
DB_USERNAME=root
DB_PASSWORD=

MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxx
MIDTRANS_IS_PRODUCTION=false


4. Generate Key & Migrasi Database

php artisan key:generate
php artisan migrate --seed


5. Jalankan Aplikasi

Menggunakan Laravel Herd (macOS): Pastikan proyek berada di dalam folder ~/Herd dan akses melalui browser di http://bookhub-radja.test.

Menggunakan Artisan Server:

php artisan serve


Akses aplikasi di http://127.0.0.1:8000.

🔔 Konfigurasi Webhook Midtrans (Pengujian Lokal)

Agar status pembayaran dan metode pembayaran terbarui secara otomatis setelah transaksi berhasil:

Jalankan tunneling publik menggunakan Cloudflared:

cloudflared tunnel --url http://bookhub-radja.test


Salin URL HTTPS yang muncul di terminal (contoh: https://contoh-tunnel.trycloudflare.com).

Buka Dashboard Midtrans Sandbox ➔ Settings ➔ Configuration.

Masukkan URL berikut pada bagian Payment Notification URL:

https://contoh-tunnel.trycloudflare.com/api/midtrans/notification


Simpan pengaturan (Update).

📁 Struktur Direktori Utama

├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/                 # Controller panel admin (Buku, Kategori, Pesanan, Laporan)
│   │   ├── Auth/                  # Autentikasi Login & Register (Customer & Admin)
│   │   └── Store/
│   │       ├── BookController.php
│   │       ├── CartController.php
│   │       ├── CheckoutController.php  # Proses checkout, Snap Token, & Webhook Midtrans
│   │       ├── HomeController.php
│   │       └── OrderController.php
│   ├── Models/                    # Model Eloquent (Book, Category, Order, OrderItem, User)
│   └── Services/
│       └── CartService.php        # Logika pengelolaan keranjang belanja
├── resources/
│   └── views/
│       ├── admin/                 # Tampilan halaman dashboard admin
│       ├── auth/                  # Tampilan halaman login & pendaftaran
│       └── store/
│           ├── checkout.blade.php         # Halaman formulir checkout
│           ├── checkout-success.blade.php # Halaman ringkasan pesanan berhasil
│           └── payment.blade.php          # Halaman pembayaran pop-up Midtrans Snap
└── routes/
    └── web.php                    # Definisi seluruh rute aplikasi


📄 Lisensi

Proyek ini dibuat untuk tujuan pengembangan dan pembelajaran serta dilisensikan di bawah Lisensi MIT.

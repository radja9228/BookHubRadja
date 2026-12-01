<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\BookController;
use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\CheckoutController;
use App\Http\Controllers\Store\OrderController;
use App\Http\Controllers\Auth\LoginSelectController;
use App\Http\Controllers\Auth\CustomerLoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminBookController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminInventoryController;
use App\Http\Controllers\Admin\AdminReportController;

/*
|--------------------------------------------------------------------------
| Toko (public)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/buku', [BookController::class, 'index'])->name('books.index');
Route::get('/buku/{book}', [BookController::class, 'show'])->name('books.show');

Route::prefix('keranjang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/', [CartController::class, 'add'])->name('add');
    Route::patch('/{book}', [CartController::class, 'update'])->name('update');
    Route::delete('/{book}', [CartController::class, 'remove'])->name('remove');
});

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/sukses', [CheckoutController::class, 'success'])->name('checkout.success');

Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{order}/payment', [CheckoutController::class, 'payment'])->name('orders.payment');
/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::get('/masuk', LoginSelectController::class)->name('login.select');
Route::get('/masuk/customer', [CustomerLoginController::class, 'create'])->name('login');
Route::post('/masuk/customer', [CustomerLoginController::class, 'store'])->name('login.store');
Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
Route::post('/daftar', [RegisterController::class, 'store'])->name('register.store');
Route::post('/keluar', [CustomerLoginController::class, 'destroy'])->name('logout');

Route::get('/masuk/admin', [AdminLoginController::class, 'create'])->name('admin.login');
Route::post('/masuk/admin', [AdminLoginController::class, 'store'])->name('admin.login.store');

/*
|--------------------------------------------------------------------------
| Admin (dilindungi middleware "admin")
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/buku', [AdminBookController::class, 'index'])->name('books.index');
    Route::get('/buku/tambah', [AdminBookController::class, 'create'])->name('books.create');
    Route::post('/buku', [AdminBookController::class, 'store'])->name('books.store');
    Route::get('/buku/{book}/edit', [AdminBookController::class, 'edit'])->name('books.edit');
    Route::put('/buku/{book}', [AdminBookController::class, 'update'])->name('books.update');
    Route::delete('/buku/{book}', [AdminBookController::class, 'destroy'])->name('books.destroy');

    Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/pesanan/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

    Route::get('/pelanggan', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::delete('/pelanggan/{user}', [AdminCustomerController::class, 'destroy'])->name('customers.destroy');

    Route::get('/inventaris', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::patch('/inventaris/{book}/stok', [AdminInventoryController::class, 'updateStock'])->name('inventory.stock');

    Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
});

<?php
use App\Http\Controllers\Store\CheckoutController as StoreCheckoutController;
use Illuminate\Support\Facades\Route;


// Route untuk menerima webhook dari Midtrans
Route::post('/midtrans/notification', [StoreCheckoutController::class, 'notificationHandler']);
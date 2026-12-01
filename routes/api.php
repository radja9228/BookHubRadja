<?php
use App\Http\Controllers\CheckoutController;

// Route untuk menerima webhook dari Midtrans
Route::post('/api/midtrans/notification', [CheckoutController::class, 'notificationHandler']);
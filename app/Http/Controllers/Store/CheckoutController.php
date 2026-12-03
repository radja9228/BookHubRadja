<?php

namespace App\Http\Controllers\Store;

use App\Models\OrderItem; // Jika ada tabel relasi item pesanan
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View
    {
        $items = CartService::items($request);

        if ($items->isEmpty()) {
            return view('store.checkout', ['empty' => true]);
        }

        $subtotal = CartService::subtotal($items);
        $shipping = shipping_cost($subtotal);

        return view('store.checkout', [
            'empty' => false,
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // dd($request);
        $items = CartService::items($request);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address1' => ['required', 'string', 'max:255'],
            'address2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'max:10'],
            // Menyesuaikan metode pembayaran agar menerima midtrans jika diperlukan, 
            // atau tetap menggunakan aturan Anda sebelumnya:
            // 'payment' => ['required', 'string'],
        ]);

        foreach ($items as $item) {
            if ($item->quantity > $item->book->stock) {
                return back()->with('error', "\"{$item->book->title}\" hanya tersisa {$item->book->stock} di stok. Silakan sesuaikan keranjang Anda.");
            }
        }

        // Variabel untuk menampung snapToken agar bisa dipakai di luar closure transaction
        $snapToken = null;

        $order = DB::transaction(function () use ($request, $items, $data, &$snapToken) {
            $subtotal = CartService::subtotal($items);
            $shipping = shipping_cost($subtotal);
            $total = $subtotal + $shipping;

            $order = Order::create([
                'id' => Order::generateId(),
                'user_id' => auth()->id(),
                'customer_name' => $data['full_name'],
                'customer_email' => $data['email'],
                'customer_phone' => $data['phone'],
                'shipping_address1' => $data['address1'],
                'shipping_address2' => $data['address2'] ?? null,
                'shipping_city' => $data['city'],
                'shipping_state' => $data['state'],
                'shipping_postal_code' => $data['postal_code'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'total' => $total,
                // 'payment_method' => $data['payment'],
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'book_id' => $item->book->id,
                    'book_title' => $item->book->title,
                    'price' => $item->book->price,
                    'quantity' => $item->quantity,
                ]);

                $item->book->decrement('stock', $item->quantity);
            }

            // --- INTEGRASI MIDTRANS ---
            Config::$serverKey = config('services.midtrans.server_key');
            Config::$isProduction = config('services.midtrans.is_production');
            Config::$isSanitized = config('services.midtrans.isSanitized');
            Config::$is3ds = config('services.midtrans.is3ds');

            $params = [
                'transaction_details' => [
                    'order_id' => $order->id,
                    'gross_amount' => (int) $total,
                ],
                'customer_details' => [
                    'first_name' => $data['full_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'shipping_address' => [
                        'first_name' => $data['full_name'],
                        'address' => $data['address1'],
                        'city' => $data['city'],
                        'postal_code' => $data['postal_code'],
                        'country_code' => 'IDN',
                    ],
                ],
            ];

            // Ambil Snap Token dari Midtrans
            $snapToken = Snap::getSnapToken($params);
            // --------------------------

            // Kosongkan keranjang setelah pesanan dan token berhasil dibuat
            CartService::cart($request)->items()->delete();

            return $order;
        });

        // Arahkan ke halaman pembayaran kustom yang memuat pop-up Snap Midtrans,
        // dengan membawa objek order dan $snapToken
        session(['snapToken' => $snapToken]);

        // Redirect ke route orders.payment dengan membawa ID order
        return redirect()->route('orders.payment', ['order' => $order->id]);
    }
    public function payment(Order $order)
    {
        // Ambil snapToken dari session, atau buat ulang jika session habis/kosong
        $snapToken = session('snapToken');

        if (!$snapToken) {
            // Jika token hilang (misal user refresh setelah lama), generate ulang token Midtrans
            Config::$serverKey = config('services.midtrans.server_key');
            Config::$isProduction = config('services.midtrans.is_production');
            Config::$isSanitized = config('services.midtrans.isSanitized');
            Config::$is3ds = config('services.midtrans.is3ds');

            $params = [
                'transaction_details' => [
                    'order_id' => $order->id,
                    'gross_amount' => (int) $order->total,
                ],
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'email' => $order->customer_email,
                    'phone' => $order->customer_phone,
                ],
            ];

            $snapToken = Snap::getSnapToken($params);
        }

        return view('store.payment', compact('order', 'snapToken'));
    }

    public function notificationHandler(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Midtrans Notification:', $request->all());

    // 1. Konfigurasi kredensial Midtrans
    Config::$serverKey = config('services.midtrans.server_key');
    Config::$isProduction = config('services.midtrans.is_production');
    Config::$isSanitized = config('services.midtrans.isSanitized');
    Config::$is3ds = config('services.midtrans.is3ds');

    try {
        // 2. Ambil instance notifikasi dari Midtrans SDK
        $notif = new Notification();

        $transactionStatus = $notif->transaction_status;
        $fraudStatus = $notif->fraud_status;
        $orderId = $notif->order_id;
        
        // --- AMBIL INFORMASI METODE PEMBAYARAN DARI MIDTRANS ---
        $paymentType = $notif->payment_type; // contoh: 'bank_transfer', 'gopay', 'qris', dll.
        $specificChannel = $paymentType;

        // Jika menggunakan bank transfer, biasanya Midtrans memberikan info banknya (misal: bca, bni, mandiri)
        if (isset($notif->bank)) {
            $specificChannel = $paymentType . ' - ' . strtoupper($notif->bank); // contoh: bank_transfer - BCA
        } elseif (isset($notif->store)) {
            // Jika lewat minimarket (indomaret/alfamart)
            $specificChannel = $paymentType . ' - ' . strtoupper($notif->store);
        }
        // ----------------------------------------------------

        // 3. Cari data pesanan berdasarkan Order ID
        $order = Order::find($orderId);
        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan'], 404);
        }

        // 4. Perbarui status pesanan berdasarkan respons Midtrans
        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'challenge') {
                $order->status = 'pending';
            } else {
                $order->status = 'processing';
            }
        } elseif ($transactionStatus == 'settlement') {
            $order->status = 'processing'; 
        } elseif ($transactionStatus == 'pending') {
            $order->status = 'pending';
        } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
            $order->status = 'cancelled';

            foreach ($order->items as $item) {
                $item->book->increment('stock', $item->quantity);
            }
        }

        // --- SIMPAN METODE PEMBAYARAN KE DATABASE ---
        $order->payment_method = $specificChannel;
        // ------------------------------------------

        $order->save();

        return response()->json(['message' => 'Notifikasi berhasil diproses']);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Gagal memproses notifikasi: ' . $e->getMessage()], 500);
    }
    }   

    public function success(Request $request): View
    {
        $order = Order::with('items.book')->find($request->query('order'));

        return view('store.checkout-success', ['order' => $order]);
    }
}

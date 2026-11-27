<?php

namespace App\Http\Controllers\Store;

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
            'payment' => ['required', 'in:card_test,cod,bank'],
        ]);

        foreach ($items as $item) {
            if ($item->quantity > $item->book->stock) {
                return back()->with('error', "\"{$item->book->title}\" hanya tersisa {$item->book->stock} di stok. Silakan sesuaikan keranjang Anda.");
            }
        }

        $order = DB::transaction(function () use ($request, $items, $data) {
            $subtotal = CartService::subtotal($items);
            $shipping = shipping_cost($subtotal);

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
                'total' => $subtotal + $shipping,
                'payment_method' => $data['payment'],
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

            CartService::cart($request)->items()->delete();

            return $order;
        });

        return redirect()
            ->route('checkout.success', ['order' => $order->id])
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function success(Request $request): View
    {
        $order = Order::with('items.book')->find($request->query('order'));

        return view('store.checkout-success', ['order' => $order]);
    }
}

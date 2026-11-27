<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Cart;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $userId = auth()->id();
        $test = Cart::with('items')
            ->where('user_id', $userId)
            // ->whereHas('items', function ($q) {
            //     $q->where('fullname');
            // })
            ->get();
        // dd($test);

        $items = CartService::items($request);
        $subtotal = CartService::subtotal($items);

        return view('store.cart', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => shipping_cost($subtotal),
            'total' => $subtotal + shipping_cost($subtotal),
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $book = Book::findOrFail($data['book_id']);
        $quantity = (int) ($data['quantity'] ?? 1);

        $cart = CartService::cart($request);
        $item = $cart->items()->where('book_id', $book->id)->first();
        $newQty = ($item?->quantity ?? 0) + $quantity;

        if ($newQty > $book->stock) {
            return back()
                ->with('error', "Hanya tersisa {$book->stock} eksemplar \"{$book->title}\" di stok.")
                ->withCookie(CartService::cookie($cart->token));
        }

        $cart->items()->updateOrCreate(
            ['book_id' => $book->id],
            ['quantity' => $newQty]
        );

        return back()
            ->with('success', "\"{$book->title}\" ditambahkan ke keranjang Anda.")
            ->withCookie(CartService::cookie($cart->token));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);

        $cart = CartService::cart($request);
        $item = $cart->items()->where('book_id', $book->id)->first();

        if ($item) {
            if ($data['quantity'] > $book->stock) {
                return back()->with('error', "Hanya tersisa {$book->stock} eksemplar di stok.");
            }
            $item->update(['quantity' => $data['quantity']]);
        }

        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function remove(Request $request, Book $book): RedirectResponse
    {
        CartService::cart($request)->items()->where('book_id', $book->id)->delete();

        return back()->with('success', 'Buku dihapus dari keranjang.');
    }
}

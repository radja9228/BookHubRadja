<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with('items');

        if (auth()->check()) {
            $query->where(fn ($q) => $q
                ->where('user_id', auth()->id())
                ->orWhere('customer_email', auth()->user()->email));
        } else {
            $query->where('customer_email', $request->session()->get('guest_email'));
        }

        return view('store.orders', [
            'orders' => $query->latest()->limit(20)->get(),
        ]);
    }
}

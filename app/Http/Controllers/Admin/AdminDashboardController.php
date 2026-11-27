<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $orders = Order::query();
        $totalSales = (clone $orders)->whereNot('status', 'cancelled')->sum('total');
        $activeOrders = (clone $orders)->whereNot('status', 'cancelled')->count();

        return view('admin.dashboard', [
            'totalSales' => (int) $totalSales,
            'activeOrders' => $activeOrders,
            'totalOrders' => (int) (clone $orders)->count(),
            'pendingOrders' => (int) (clone $orders)->where('status', 'pending')->count(),
            'totalBooks' => Book::count(),
            'availableBooks' => Book::where('stock', '>', 0)->count(),
            'totalCustomers' => User::where('role', 'customer')->count(),
            'recentOrders' => Order::latest()->limit(4)->get(),
            'topBooks' => Book::with('category')->orderByDesc('stock')->limit(5)->get(),
        ]);
    }
}

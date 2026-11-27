<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    public function index(): View
    {
        $activeOrders = Order::whereNot('status', 'cancelled')->with('items')->get();
        $totalSales = (int) $activeOrders->sum('total');
        $totalItemsSold = (int) $activeOrders->sum(fn ($order) => $order->items->sum('quantity'));

        $bookCategoryIds = Book::pluck('category_id', 'id');

        $categorySales = collect();
        foreach ($activeOrders as $order) {
            foreach ($order->items as $item) {
                $categoryId = $bookCategoryIds[$item->book_id] ?? null;
                $key = $categoryId ?? 0;
                $categorySales[$key] = ($categorySales[$key] ?? 0) + $item->quantity;
            }
        }

        $categoryNames = Category::pluck('name', 'id');
        $topCategories = $categorySales
            ->map(fn ($qty, $id) => ['name' => $categoryNames[$id] ?? 'Lainnya', 'qty' => $qty])
            ->sortByDesc('qty')
            ->take(4)
            ->values();

        return view('admin.reports', [
            'totalSales' => $totalSales,
            'totalOrders' => Order::count(),
            'totalCustomers' => User::where('role', 'customer')->count(),
            'totalItemsSold' => $totalItemsSold,
            'topCategories' => $topCategories,
        ]);
    }
}

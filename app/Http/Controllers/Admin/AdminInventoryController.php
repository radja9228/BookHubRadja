<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminInventoryController extends Controller
{
    public function index(): View
    {
        return view('admin.inventory.index', [
            'books' => Book::with('category')->orderBy('title')->paginate(10),
            'totalStock' => (int) Book::sum('stock'),
            'lowStock' => (int) Book::whereBetween('stock', [1, 5])->count(),
            'outStock' => (int) Book::where('stock', 0)->count(),
        ]);
    }

    public function updateStock(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $book->update(['stock' => $data['stock']]);

        return back()->with('success', 'Stok diperbarui.');
    }
}

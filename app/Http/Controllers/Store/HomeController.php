<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('store.home', [
            'featured' => Book::with('category')->where('featured', true)->get(),
            'bestsellers' => Book::with('category')->where('bestseller', true)->get(),
            'categories' => Category::withCount('books')->orderBy('name')->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $query = Book::with('category');

        $category = $request->string('category')->trim();
        if ($category->isNotEmpty() && $category->toString() !== 'Semua') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $category));
        }

        $search = $request->string('q')->trim();
        if ($search->isNotEmpty()) {
            $term = '%'.$search.'%';
            $query->where(fn ($q) => $q
                ->where('title', 'like', $term)
                ->orWhere('author', 'like', $term));
        }

        match ($request->input('sort')) {
            'price-asc' => $query->orderBy('price'),
            'price-desc' => $query->orderByDesc('price'),
            'title-asc' => $query->orderBy('title'),
            'title-desc' => $query->orderByDesc('title'),
            default => $query->orderBy('id'),
        };

        return view('store.books.index', [
            'books' => $query->paginate(12)->withQueryString(),
            'categories' => Category::withCount('books')->orderBy('name')->get(),
            'activeCategory' => $category->toString(),
            'search' => $search->toString(),
            'sort' => (string) $request->input('sort', 'default'),
        ]);
    }

    public function show(Book $book): View
    {
        $related = Book::with('category')
            ->where('category_id', $book->category_id)
            ->whereKeyNot($book->id)
            ->limit(4)
            ->get();

        return view('store.books.show', ['book' => $book, 'related' => $related]);
    }
}

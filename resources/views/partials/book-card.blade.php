@php($book = $book ?? null)
<article class="book-card" data-book-id="{{ $book->id }}">
    <a href="{{ route('books.show', $book) }}" class="book-cover" aria-label="{{ $book->title }}">
        <img src="{{ $book->cover }}" alt="Sampul {{ $book->title }}" loading="lazy" />
    </a>
    <div class="book-card-body">
        <a href="{{ route('books.show', $book) }}" class="book-title">{{ $book->title }}</a>
        <p class="book-author">oleh {{ $book->author }}</p>
        <p class="book-category">{{ $book->category->name }}</p>
        <div class="book-card-foot">
            <span class="book-price">{{ format_idr($book->price) }}</span>
            @if ($book->isOutOfStock())
                <span class="badge badge-out">Stok habis</span>
            @elseif($book->isLowStock())
                <span class="badge badge-low">Sisa {{ $book->stock }}</span>
            @else
                <span class="badge badge-in">Tersedia</span>
            @endif
        </div>
        <div class="book-card-actions">
            <a href="{{ route('books.show', $book) }}" class="btn btn-ghost btn-sm">Detail</a>
            <form method="POST" action="{{ route('cart.add') }}" style="display:inline">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}" />
                <input type="hidden" name="quantity" value="1" />
                <button type="submit" class="btn btn-primary btn-sm" {{ $book->isOutOfStock() ? 'disabled' : '' }}>
                    {{ $book->isOutOfStock() ? 'Tidak Tersedia' : 'Keranjang' }}
                </button>
            </form>
        </div>
    </div>
</article>

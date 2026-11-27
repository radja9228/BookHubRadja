@if ($paginator->hasPages())
    <nav class="admin-pagination" aria-label="Paginasi">
        <a class="admin-page-btn {{ $paginator->onFirstPage() ? 'disabled' : '' }}"
           href="{{ $paginator->previousPageUrl() }}" aria-label="Halaman sebelumnya">&lsaquo;</a>

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="admin-page-btn disabled">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    <a class="admin-page-btn {{ $paginator->currentPage() === $page ? 'active' : '' }}" href="{{ $url }}">{{ $page }}</a>
                @endforeach
            @endif
        @endforeach

        <a class="admin-page-btn {{ $paginator->hasMorePages() ? '' : 'disabled' }}"
           href="{{ $paginator->nextPageUrl() }}" aria-label="Halaman berikutnya">&rsaquo;</a>
    </nav>
@endif

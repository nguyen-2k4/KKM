@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Phân trang sản phẩm">
        @if ($paginator->onFirstPage())
            <span class="pagination-link pagination-disabled">&laquo; Trước</span>
        @else
            <a class="pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Trước</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pagination-ellipsis">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pagination-link pagination-current">{{ $page }}</span>
                    @else
                        <a class="pagination-link" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Sau &raquo;</a>
        @else
            <span class="pagination-link pagination-disabled">Sau &raquo;</span>
        @endif
    </nav>
@endif
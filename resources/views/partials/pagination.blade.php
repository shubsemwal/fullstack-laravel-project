@if ($paginator->hasPages())
    <div class="col-lg-12">
        <div class="page-pagination">
            <ul class="pagination">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="disabled"><span><i class="fa-solid fa-arrow-left-long"></i></span></li>
                @else
                    <li><a href="{{ $paginator->previousPageUrl() }}"><i class="fa-solid fa-arrow-left-long"></i></a></li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- Dots --}}
                    @if (is_string($element))
                        <li class="disabled"><span>{{ $element }}</span></li>
                    @endif

                    {{-- Page Numbers --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="active"><a href="#">{{ $page }}</a></li>
                            @else
                                <li><a href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li><a href="{{ $paginator->nextPageUrl() }}"><i class="fa-solid fa-arrow-right-long"></i></a></li>
                @else
                    <li class="disabled"><span><i class="fa-solid fa-arrow-right-long"></i></span></li>
                @endif
            </ul>
        </div>
    </div>
@endif

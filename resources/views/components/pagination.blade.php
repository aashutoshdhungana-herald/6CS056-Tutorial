@props(['paginator'])

@if($paginator->hasPages())
<div>

    @if($paginator->onFirstPage())
    <span>Prev</span>
    @else
    <a href="{{ $paginator->previousPageUrl() }}" data-page="{{ $paginator->currentPage() - 1 }}">Prev</a>
    @endif

    @foreach($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
    @if($page == $paginator->currentPage())
    <span>{{ $page }}</span>
    @else
    <a href="{{ $url }}" data-page="{{ $page }}">{{ $page }}</a>
    @endif
    @endforeach

    @if($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" data-page="{{ $paginator->currentPage() + 1 }}">Next</a>
    @else
    <span>Next</span>
    @endif

</div>
@endif
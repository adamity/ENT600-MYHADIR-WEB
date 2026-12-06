@props(['paginator'])

@if ($paginator->hasPages())
    <div class="join">
        <a href="{{ $paginator->previousPageUrl() }}" @class(['join-item btn btn-sm', 'btn-disabled' => $paginator->onFirstPage()])>Previous</a>
        <span class="join-item btn btn-sm pointer-events-none">Page {{ $paginator->currentPage() }}</span>
        <a href="{{ $paginator->nextPageUrl() }}" @class(['join-item btn btn-sm', 'btn-disabled' => ! $paginator->hasMorePages()])>Next</a>
    </div>
@endif

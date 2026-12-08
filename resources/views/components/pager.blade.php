@props(['paginator'])

@if ($paginator->hasPages())
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-base-content/10 px-4 py-3">
        <p class="text-sm text-base-content/60 tabular-nums">{{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }}</p>
        <div class="join">
            <a href="{{ $paginator->previousPageUrl() }}" @class(['join-item btn btn-sm', 'btn-disabled' => $paginator->onFirstPage()])>Previous</a>
            <a href="{{ $paginator->nextPageUrl() }}" @class(['join-item btn btn-sm', 'btn-disabled' => ! $paginator->hasMorePages()])>Next</a>
        </div>
    </div>
@endif

@props([
    'paginator',
])

@if($paginator->hasPages())
    <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between text-xs text-slate-500 shrink-0">
        <span>
            Affichage {{ $paginator->firstItem() }} a {{ $paginator->lastItem() }} sur {{ $paginator->total() }}
        </span>
        <div class="flex items-center gap-2">
            @if($paginator->onFirstPage())
                <span class="px-2 py-1 rounded border border-slate-200 bg-white opacity-50 cursor-not-allowed">Prec</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-2 py-1 rounded border border-slate-200 bg-white hover:bg-slate-100 transition-colors">Prec</a>
            @endif

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-2 py-1 rounded border border-slate-200 bg-white hover:bg-slate-100 transition-colors">Suiv</a>
            @else
                <span class="px-2 py-1 rounded border border-slate-200 bg-white opacity-50 cursor-not-allowed">Suiv</span>
            @endif
        </div>
    </div>
@endif

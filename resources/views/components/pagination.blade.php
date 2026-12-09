@if($paginator->hasPages())
    <div {{ $attributes->merge(['class' => 'pagination-wrap border-t border-slate-100 px-4 py-3 sm:px-5']) }}>
        {{ $paginator->links() }}
    </div>
@elseif($paginator->total() > 0)
    <div class="border-t border-slate-100 px-5 py-3 text-[11px] text-slate-400">
        Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
    </div>
@endif

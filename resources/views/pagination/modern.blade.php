@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination" class="flex items-center justify-center gap-1 text-sm">
	@if ($paginator->onFirstPage())
		<span class="rounded-full px-3 py-2 text-slate-300">←</span>
	@else
		<a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-full px-3 py-2 text-slate-600 hover:bg-slate-100" aria-label="Previous">←</a>
	@endif
	@foreach ($elements as $element)
		@if (is_string($element))
			<span class="px-2 text-slate-400">{{ $element }}</span>
		@endif
		@if (is_array($element))
			@foreach ($element as $page => $url)
				@if ($page == $paginator->currentPage())
					<span aria-current="page" class="flex h-9 min-w-9 items-center justify-center rounded-full bg-brand-600 px-3 font-semibold text-white">{{ $page }}</span>
				@else
					<a href="{{ $url }}" class="flex h-9 min-w-9 items-center justify-center rounded-full px-3 text-slate-600 hover:bg-slate-100">{{ $page }}</a>
				@endif
			@endforeach
		@endif
	@endforeach
	@if ($paginator->hasMorePages())
		<a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-full px-3 py-2 text-slate-600 hover:bg-slate-100" aria-label="Next">→</a>
	@else
		<span class="rounded-full px-3 py-2 text-slate-300">→</span>
	@endif
</nav>
@endif

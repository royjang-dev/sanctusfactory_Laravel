{{-- Gnuboard-style pager (classes styled by the old theme CSS). --}}
@if ($paginator->hasPages())
<nav class="pg_wrap"><span class="pg">
	@if ($paginator->currentPage() > 1)
		<a href="{{ $paginator->url(1) }}" class="pg_page pg_start">처음</a>
		<a href="{{ $paginator->previousPageUrl() }}" class="pg_page pg_prev">이전</a>
	@endif
	@foreach ($elements as $element)
		@if (is_array($element))
			@foreach ($element as $page => $url)
				@if ($page == $paginator->currentPage())
					<span class="sound_only">열린</span><strong class="pg_current">{{ $page }}</strong><span class="sound_only">페이지</span>
				@else
					<a href="{{ $url }}" class="pg_page">{{ $page }}<span class="sound_only">페이지</span></a>
				@endif
			@endforeach
		@endif
	@endforeach
	@if ($paginator->hasMorePages())
		<a href="{{ $paginator->nextPageUrl() }}" class="pg_page pg_next">다음</a>
		<a href="{{ $paginator->url($paginator->lastPage()) }}" class="pg_page pg_end">맨끝</a>
	@endif
</span></nav>
@endif

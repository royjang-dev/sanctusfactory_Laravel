@extends('layouts.modern-subpage', ['subTitle' => $heading])

@section('body')
@if ($skin === 'uaim_basic' || $skin === 'publications1')
	<ul class="space-y-4">
		@forelse ($posts as $post)
		<li class="card p-6">
			<div class="flex flex-wrap items-start justify-between gap-3">
				<h2 class="text-lg font-semibold leading-snug">{{ $post->title }}</h2>
				@if (($post->extra['wr_1'] ?? null) || ($post->extra['wr_2'] ?? null))
				<span class="chip shrink-0 bg-mist py-1 text-slate-600">{{ $post->extra['wr_1'] ?? '' }} – {{ $post->extra['wr_2'] ?? '' }}</span>
				@endif
			</div>
			@if (trim(strip_tags((string) $post->content)) !== '')
			<div class="rich mt-2 text-sm">{!! $post->content !!}</div>
			@endif
		</li>
		@empty
		<li class="rounded-xl bg-mist p-6 text-slate-600">No posts yet.</li>
		@endforelse
	</ul>
@else
	<ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
		@forelse ($posts as $post)
		<li>
			<a href="{{ route('boards.post', [$board, $post]) }}" class="card group flex h-full flex-col overflow-hidden">
				<div class="relative aspect-[16/10] overflow-hidden">
					@include('partials.modern.thumb', ['url' => $post->thumbnailUrl(false)])
					@if ($skin === 'uaim_youtube')
					<span class="absolute inset-0 flex items-center justify-center"><span class="flex h-14 w-14 items-center justify-center rounded-full bg-white/90 text-brand-600 shadow-lg transition group-hover:scale-110"><svg class="ml-1 h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></span></span>
					@endif
					@if ($post->is_notice)<span class="chip absolute left-3 top-3 bg-brand-600 text-white">Notice</span>@endif
				</div>
				<div class="flex flex-1 flex-col p-5">
					@if ($skin !== 'uaim_youtube' && $post->published_at)
					<time class="text-xs text-slate-500" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('M j, Y') }}</time>
					@endif
					<h2 class="mt-1.5 line-clamp-3 font-semibold leading-snug text-slate-900 group-hover:text-brand-600">{{ $post->title }}</h2>
				</div>
			</a>
		</li>
		@empty
		<li class="rounded-xl bg-mist p-6 text-slate-600 sm:col-span-2 lg:col-span-3 xl:col-span-4">No posts yet.</li>
		@endforelse
	</ul>
@endif

@if (auth()->user()?->isAdmin())
<p class="mt-8"><a href="/admin/posts?tableFilters[board_id][value]={{ $board->id }}" class="more-btn">Manage posts</a></p>
@endif

<div class="mt-10">{{ $posts->links('pagination.modern') }}</div>
@endsection

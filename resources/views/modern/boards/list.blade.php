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
			<a href="{{ route('boards.post', [$board, $post]) }}" class="card group flex h-full flex-col overflow-hidden" @if ($skin === 'uaim_youtube' && ($videoId = $post->youtubeId())) data-video="{{ $videoId }}" data-video-title="{{ $post->title }}" @endif>
				<div class="relative aspect-[16/10] overflow-hidden">
					@include('partials.modern.thumb', ['url' => $post->thumbnailUrl(false), 'alt' => $post->title, 'fit' => $skin === 'uaim_youtube' ? 'cover' : 'contain'])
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

@if ($skin === 'uaim_youtube')
{{-- In-page player: clicking a video card plays it here (falls back to the post page without JS). --}}
<dialog data-video-dialog class="w-[min(1100px,94vw)] max-w-none overflow-visible bg-transparent p-0 backdrop:bg-black/80">
	<div class="relative">
		<button type="button" data-video-close class="absolute -top-11 right-0 flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-2xl leading-none text-white hover:bg-white/30" aria-label="Close video">&times;</button>
		<div class="aspect-video overflow-hidden rounded-xl bg-black shadow-2xl" data-video-frame></div>
		<p class="mt-3 text-center font-medium text-white" data-video-caption></p>
	</div>
</dialog>
@endif

@if (auth()->user()?->isAdmin())
<p class="mt-8"><a href="/admin/posts?tableFilters[board_id][value]={{ $board->id }}" class="more-btn">Manage posts</a></p>
@endif

<div class="mt-10">{{ $posts->links('pagination.modern') }}</div>
@endsection

@extends('layouts.modern-subpage', ['subTitle' => $subTitle, 'sideMenu' => false])

@section('body')
<article class="mx-auto max-w-3xl">
	<a href="{{ route('boards.show', $board) }}" class="link-arrow"><span aria-hidden="true">←</span> {{ $subTitle }}</a>
	<header class="mt-6 border-b border-slate-200 pb-6">
		@if ($post->category)<span class="chip bg-brand-50 text-brand-700">{{ $post->category }}</span>@endif
		<h2 class="mt-3 text-3xl font-bold leading-tight tracking-tight">{{ $post->title }}</h2>
		<p class="mt-4 flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-500">
			@if ($author = $post->author_name ?: $post->user?->name)<span>{{ $author }}</span>@endif
			@if ($post->published_at)<time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('F j, Y') }}</time>@endif
			<span>{{ number_format($post->views) }} views</span>
		</p>
	</header>

	@if ($images->isNotEmpty())
	<div class="mt-8 space-y-4">
		@foreach ($images as $img)
		<a href="{{ $img->url() }}" target="_blank"><img src="{{ $img->url() }}" alt="{{ $img->original_name }}" class="w-full rounded-xl" loading="lazy"></a>
		@endforeach
	</div>
	@endif

	@if ($videoId = $post->youtubeId())
	<div class="mt-8 aspect-video overflow-hidden rounded-xl bg-black shadow-lg">
		<iframe src="https://www.youtube-nocookie.com/embed/{{ $videoId }}?rel=0" title="{{ $post->title }}" class="h-full w-full" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
	</div>
	<p class="mt-3 text-sm"><a href="https://www.youtube.com/watch?v={{ $videoId }}" target="_blank" rel="noopener" class="link-arrow">Watch on YouTube <span aria-hidden="true">↗</span></a></p>
	@endif
	@unless ($videoId && trim(strip_tags((string) $post->content)) === $videoId)
	<div class="rich mt-8">{!! $post->content !!}</div>
	@endunless

	@if ($post->link1 || $post->link2 || $files->count() > $images->count())
	<aside class="mt-10 space-y-2 rounded-xl bg-mist p-5 text-sm">
		@foreach (array_filter([$post->link1, $post->link2]) as $link)
		<p><span class="font-semibold text-slate-900">Link · </span><a href="{{ $link }}" target="_blank" rel="noopener" class="break-all text-brand-600 hover:underline">{{ \Illuminate\Support\Str::limit($link, 80) }}</a></p>
		@endforeach
		@foreach ($files as $file)
		@continue($images->contains($file))
		<p><span class="font-semibold text-slate-900">File · </span><a href="{{ route('boards.download', [$board, $post, $file]) }}" class="text-brand-600 hover:underline">{{ $file->original_name }}</a></p>
		@endforeach
	</aside>
	@endif

	<nav class="mt-12 grid gap-4 border-t border-slate-200 pt-6 sm:grid-cols-2" aria-label="More posts">
		<div>@if ($prev)<p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Newer</p><a href="{{ route('boards.post', [$board, $prev]) }}" class="mt-1 line-clamp-2 font-medium hover:text-brand-600">{{ $prev->title }}</a>@endif</div>
		<div class="sm:text-right">@if ($next)<p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Older</p><a href="{{ route('boards.post', [$board, $next]) }}" class="mt-1 line-clamp-2 font-medium hover:text-brand-600">{{ $next->title }}</a>@endif</div>
	</nav>
	@if (auth()->user()?->isAdmin())
	<p class="mt-8"><a href="/admin/posts?tableFilters[board_id][value]={{ $board->id }}&tableSearch={{ urlencode($post->title) }}" class="more-btn">Edit in admin</a></p>
	@endif
</article>
@endsection

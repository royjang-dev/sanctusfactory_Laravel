{{-- Home: same sections as the original U-AIM home (banner, about, focus, news, centers, publications), refined. --}}
@extends('layouts.modern', ['nav' => 'home'])

@php
	use Illuminate\Support\Str;
	use App\Support\LegacyUrl;
	$excerpt = fn ($html, $n = 120) => Str::limit(Str::squish(html_entity_decode(strip_tags((string) $html))), $n);
	$newsItems = $news->concat($papers);
	if ($newsItems->isEmpty()) { $newsItems = $latestNews; }
@endphp

@section('content')
{{-- Banner slider --}}
@if ($banners->isNotEmpty())
<section data-slider data-holo-section class="holo relative h-[62vh] min-h-[420px] max-h-[720px] overflow-hidden bg-navy-900" aria-roledescription="carousel">
	{{-- 3D hologram of the banner photos (resources/js/hologram.js); hidden until WebGL starts. --}}
	<div class="holo-bg pointer-events-none absolute inset-0" aria-hidden="true"></div>
	<canvas data-holo class="holo-canvas pointer-events-none absolute inset-0 h-full w-full" aria-hidden="true"></canvas>
	@foreach ($banners as $banner)
	<div data-slide class="absolute inset-0 transition-opacity duration-1000 {{ $loop->first ? 'opacity-100' : 'opacity-0' }}">
		<img src="{{ upload_url($banner->image) }}" alt="{{ $banner->alt }}" class="holo-photo h-full w-full object-cover" @unless ($loop->first) loading="lazy" @endunless>
		<div class="holo-shade absolute inset-0 bg-gradient-to-t from-navy-900/75 via-navy-900/30 to-navy-900/20"></div>
		@if ($banner->caption1 || $banner->caption2 || $banner->caption3)
		<div class="holo-caption container-x absolute inset-x-0 bottom-0 pb-20 text-center sm:pb-24">
			@if ($banner->caption1)<p class="mx-auto max-w-4xl text-3xl font-bold leading-tight tracking-tight text-white drop-shadow sm:text-5xl">{{ $banner->caption1 }}</p>@endif
			@if ($banner->caption2)<p class="mt-3 text-lg font-semibold text-white/90 sm:text-2xl">{{ $banner->caption2 }}</p>@endif
			@php($lines = array_filter([$banner->caption3, $banner->caption4, $banner->caption5]))
			@if ($lines)<p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">{!! implode('<br>', array_map('e', $lines)) !!}</p>@endif
		</div>
		@endif
	</div>
	@endforeach
	@if ($banners->count() > 1)
	<button type="button" data-prev class="absolute left-4 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur transition hover:bg-white/30 sm:left-8" aria-label="Previous slide">
		<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
	</button>
	<button type="button" data-next class="absolute right-4 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur transition hover:bg-white/30 sm:right-8" aria-label="Next slide">
		<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
	</button>
	<div data-dots class="absolute inset-x-0 bottom-8 flex justify-center gap-2"></div>
	@endif
	<button type="button" data-holo-toggle aria-pressed="true" class="hidden absolute right-4 top-4 z-10 items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/90 backdrop-blur transition hover:bg-white/25 sm:right-8 sm:top-6 [&:not(.hidden)]:inline-flex">
		<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.16-5.16a2.25 2.25 0 013.18 0l5.16 5.16m-1.5-1.5l1.41-1.41a2.25 2.25 0 013.18 0l2.91 2.91M3.75 21h16.5A1.5 1.5 0 0021.75 19.5V4.5A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21z"/></svg>
		<span data-holo-label>Photo view</span>
	</button>
</section>
@endif

{{-- About --}}
@if ($intro)
<section class="bg-mist py-20 lg:py-28">
	<div class="container-x reveal grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
		<div class="overflow-hidden rounded-3xl bg-white p-3 shadow-[0_30px_60px_-30px_rgba(0,36,64,0.35)]">
			<img src="{{ upload_url($intro->image) }}" alt="" class="w-full rounded-2xl">
		</div>
		<div>
			<p class="eyebrow">{{ $intro->title ?: 'About U-AIM' }}</p>
			<h2 class="section-title mt-4">
				@foreach (array_filter([$intro->subtitle1, $intro->subtitle2, $intro->subtitle3]) as $line){{ $line }}@unless ($loop->last)<br>@endunless @endforeach
			</h2>
			<p class="mt-6 leading-[1.85] text-slate-500">{!! nl2br(e($intro->content)) !!}</p>
			<a href="{{ LegacyUrl::link($intro->link) }}" class="more-btn mt-8" @if (str_starts_with((string) $intro->link, 'http')) target="_blank" rel="noopener" @endif>VIEW MORE <span aria-hidden="true">→</span></a>
		</div>
	</div>
</section>
@endif

{{-- Research focus --}}
@if ($features->isNotEmpty())
<section class="py-20 lg:py-28">
	<div class="container-x">
		<div class="reveal text-center">
			<p class="eyebrow">Research Focus</p>
			<h2 class="section-title mt-4">What we're working on</h2>
		</div>
		<ul class="mt-12 grid gap-6 md:grid-cols-3">
			@foreach ($features as $f)
			<li class="reveal" style="transition-delay: {{ $loop->index * 90 }}ms">
				<a href="{{ $f->link && ! str_contains($f->link, '/u-aim') ? LegacyUrl::link($f->link) : route('research.index') }}" class="card group flex h-full flex-col overflow-hidden">
					<div class="aspect-[16/10] overflow-hidden bg-mist">
						<img src="{{ upload_url($f->image) }}" alt="" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
					</div>
					<div class="flex flex-1 flex-col p-7">
						<h3 class="text-xl font-bold">{{ $f->title }}</h3>
						<p class="mt-3 leading-relaxed text-slate-500">{{ $f->content }}</p>
						<span class="link-arrow mt-auto pt-6">View More <span aria-hidden="true">→</span></span>
					</div>
				</a>
			</li>
			@endforeach
		</ul>
	</div>
</section>
@endif

{{-- News --}}
<section class="border-t border-slate-200/70 bg-white py-20 lg:py-28">
	<div class="container-x">
		<div class="reveal flex flex-col items-center text-center">
			<p class="eyebrow">Latest</p>
			<h2 class="section-title mt-4">News</h2>
		</div>
		<ul class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
			@foreach ($newsItems as $post)
			<li class="reveal" style="transition-delay: {{ ($loop->index % 4) * 70 }}ms">
				<a href="{{ route('boards.post', [$post->board, $post]) }}" class="card group flex h-full flex-col overflow-hidden">
					<div class="relative aspect-[4/3] overflow-hidden">
						@include('partials.modern.thumb', ['url' => $post->thumbnailUrl(false), 'alt' => $post->title])
					</div>
					<div class="flex flex-1 flex-col p-5">
						<div class="flex items-center gap-2 text-xs">
							<span class="chip {{ $post->board->slug === 'papers' ? 'bg-brand-50 text-brand-600' : 'bg-red-50 text-accent' }}">{{ $post->board->slug === 'papers' ? 'Paper' : 'News' }}</span>
							@if ($post->published_at)<time class="text-slate-400" datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('Y.m.d') }}</time>@endif
						</div>
						<h3 class="mt-3 line-clamp-2 font-bold leading-snug group-hover:text-brand-600">{{ $post->title }}</h3>
						<p class="mt-2 line-clamp-3 text-[13.5px] leading-relaxed text-slate-500">{{ $excerpt($post->content, 200) }}</p>
						<span class="link-arrow mt-auto pt-5 text-[13px]">Link <span aria-hidden="true">→</span></span>
					</div>
				</a>
			</li>
			@endforeach
		</ul>
		<div class="mt-12 text-center"><a href="{{ route('boards.show', 'media') }}" class="more-btn">VIEW ALL NEWS <span aria-hidden="true">→</span></a></div>
	</div>
</section>

{{-- Research centers --}}
@if ($centers->isNotEmpty())
<section class="bg-mist bg-[url('/img/dotted-map.png')] bg-cover bg-center py-20 lg:py-28">
	<div class="container-x">
		<div class="reveal text-center">
			<p class="eyebrow">Centers</p>
			<h2 class="section-title mt-4">Research Centers under U-AIM</h2>
		</div>
		<ul class="mt-12 grid grid-cols-2 gap-5 lg:grid-cols-4 lg:gap-6">
			@foreach ($centers as $center)
			<li class="reveal" style="transition-delay: {{ $loop->index * 70 }}ms">
				<a href="{{ $center->link }}" target="_blank" rel="noopener" class="card group block p-5 text-center sm:p-6">
					<div class="flex aspect-[3/2] items-center justify-center overflow-hidden rounded-xl bg-white">
						<img src="{{ upload_url($center->image) }}" alt="" class="max-h-full w-full object-contain transition duration-500 group-hover:scale-[1.03]" loading="lazy" onerror="this.onerror=null;this.src='/img/no_img.png'">
					</div>
					<h3 class="mt-5 font-bold group-hover:text-brand-600">{{ $center->title }}</h3>
				</a>
			</li>
			@endforeach
		</ul>
	</div>
</section>
@endif

{{-- Publications summary --}}
@if ($summary)
<section class="py-20 lg:py-24">
	<div class="container-x reveal">
		<div class="grid gap-10 rounded-3xl bg-navy-900 p-8 text-white sm:p-12 lg:grid-cols-[1fr_auto] lg:items-center">
			<div>
				<p class="eyebrow !text-brand-200 before:!bg-brand-200">Publications</p>
				<h2 class="mt-4 text-2xl font-bold !text-white sm:text-3xl">{{ $summary->title }}</h2>
				<ul class="mt-6 space-y-3">
					@foreach (array_filter([$summary->subtitle1, $summary->subtitle2, $summary->subtitle3]) as $line)
					@php([$label, $rest] = array_pad(explode(':', $line, 2), 2, ''))
					<li class="flex flex-col gap-1 border-t border-white/10 pt-3 text-sm sm:flex-row sm:gap-4">
						<span class="shrink-0 font-semibold text-white sm:w-64">{{ trim($label) }}</span>
						<span class="text-slate-300">{{ trim($rest) }}</span>
					</li>
					@endforeach
				</ul>
			</div>
			<a href="{{ route('publications.show', 'international') }}" class="inline-flex items-center gap-2 self-start rounded-full bg-white px-6 py-3 text-sm font-bold text-navy-900 transition hover:bg-brand-100 lg:self-center">VIEW MORE <span aria-hidden="true">→</span></a>
		</div>
	</div>
</section>
@endif
@endsection

@push('scripts')
@include('partials.popups', ['showPopups' => true])
@endpush

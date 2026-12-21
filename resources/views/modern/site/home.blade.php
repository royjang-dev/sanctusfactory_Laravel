@extends('layouts.modern', ['nav' => 'home'])

@php
	use Illuminate\Support\Str;
	use App\Support\LegacyUrl;
	// Hex collage: the focus-area images first, then research area thumbnails.
	$hexes = $features->map(fn ($f) => ['src' => upload_url($f->image), 'alt' => $f->title])
		->concat($areas->map(fn ($a) => ['src' => upload_url($a->thumbnail), 'alt' => $a->title]))
		->filter(fn ($h) => $h['src'])->take(5)->values();
	$introText = $intro ? Str::of($intro->content)->squish()->before('Using various')->trim()->value() : '';
	$heroBanner = $banners->first();
@endphp

@section('footer_gap', '')
@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden bg-mist">
	<div aria-hidden="true" class="hex pointer-events-none absolute -left-40 -top-24 h-[520px] w-[600px] bg-white/70"></div>
	<div aria-hidden="true" class="hex pointer-events-none absolute -right-48 top-16 h-[560px] w-[640px] bg-slate-200/40"></div>
	<div class="container-x relative grid items-center gap-12 py-16 lg:grid-cols-2 lg:py-24">
		<div>
			<p class="eyebrow">KAIST · School of Electrical Engineering</p>
			<h1 class="mt-5 text-5xl font-bold leading-[1.05] tracking-tight text-brand-600 sm:text-6xl lg:text-7xl">U-AIM<br><span class="text-navy-900">Lab</span></h1>
			<p class="mt-6 text-lg font-medium text-slate-900">{{ $intro->subtitle1 ?? 'Artificial Intelligence & Machine Learning Lab' }}</p>
			<p class="mt-4 max-w-xl leading-relaxed text-slate-600">
				{{ $introText ?: 'Established under the guidance of Professor Chang D. Yoo at KAIST.' }}
				We study how machines perceive, reason and act across image, video, language, speech and audio.
			</p>
			<div class="mt-8 flex flex-wrap gap-3">
				<a href="{{ route('research.index') }}" class="btn-primary">Explore our research <span aria-hidden="true">→</span></a>
				<a href="{{ route('publications.show', 'top-tier') }}" class="btn-ghost">Publications</a>
			</div>
		</div>

		<div class="relative mx-auto grid w-full max-w-xl grid-cols-6 gap-x-3" aria-hidden="true">
			@foreach ($hexes as $i => $hex)
			@php($pos = [
				'col-span-3 col-start-1 mt-16',
				'col-span-3 col-start-4',
				'col-span-3 col-start-2 -mt-6',
				'col-span-3 col-start-5 -mt-24',
				'col-span-3 col-start-3 -mt-6',
			][$i])
			<div class="{{ $pos }}">
				<div class="hex aspect-[1.15] overflow-hidden bg-slate-200 shadow-xl transition duration-500 hover:scale-[1.03]">
					<img src="{{ $hex['src'] }}" alt="" class="h-full w-full object-cover" loading="{{ $i < 2 ? 'eager' : 'lazy' }}">
				</div>
			</div>
			@endforeach
			<div class="hex absolute -right-4 bottom-10 -z-10 h-20 w-24 bg-brand-100"></div>
			<div class="hex absolute -left-6 top-24 -z-10 h-14 w-16 bg-sky/20"></div>
		</div>
	</div>
</section>

{{-- Focus areas --}}
@if ($features->isNotEmpty())
<section class="container-x py-20 lg:py-24">
	<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
		<div>
			<p class="eyebrow">Research focus</p>
			<h2 class="section-title mt-3">What we're working on now</h2>
		</div>
		<a href="{{ route('research.index') }}" class="link-arrow">All research areas <span aria-hidden="true">→</span></a>
	</div>
	<div class="mt-10 grid gap-6 md:grid-cols-3">
		@foreach ($features as $f)
		<article class="card group overflow-hidden">
			<div class="aspect-[16/10] overflow-hidden bg-slate-100">
				<img src="{{ upload_url($f->image) }}" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
			</div>
			<div class="p-6">
				<h3 class="text-lg font-semibold">{{ $f->title }}</h3>
				<p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $f->content }}</p>
			</div>
		</article>
		@endforeach
	</div>

	@if ($areas->isNotEmpty())
	<ul class="mt-8 flex flex-wrap gap-2">
		@foreach ($areas as $area)
		<li><a href="{{ route('research.index') }}#area-{{ $area->id }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-brand-600 hover:text-brand-600">
			{{ $area->title }} <span class="text-xs text-slate-400">{{ $area->topics_count }}</span>
		</a></li>
		@endforeach
	</ul>
	@endif
</section>
@endif

{{-- Latest news --}}
<section class="border-y border-slate-200 bg-mist/60 py-20 lg:py-24">
	<div class="container-x">
		<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
			<div>
				<p class="eyebrow">Latest news</p>
				<h2 class="section-title mt-3">From the lab</h2>
			</div>
			<a href="{{ route('boards.show', 'media') }}" class="link-arrow">All news <span aria-hidden="true">→</span></a>
		</div>
		<div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
			@foreach ($latestNews as $post)
			<a href="{{ route('boards.post', [$post->board, $post]) }}" class="card group flex flex-col overflow-hidden">
				<div class="relative aspect-[16/9] overflow-hidden">
					@include('partials.modern.thumb', ['url' => $post->thumbnailUrl(false)])
				</div>
				<div class="flex flex-1 flex-col p-6">
					<div class="flex items-center gap-2 text-xs">
						<span class="chip {{ $post->board->slug === 'papers' ? 'bg-sky/10 text-sky' : 'bg-brand-50 text-brand-700' }}">{{ $post->board->slug === 'papers' ? 'Paper' : 'News' }}</span>
						<time class="text-slate-500" datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('M j, Y') }}</time>
					</div>
					<h3 class="mt-3 line-clamp-2 font-semibold leading-snug text-slate-900 group-hover:text-brand-600">{{ $post->title }}</h3>
					<p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ Str::limit(Str::squish(html_entity_decode(strip_tags((string) $post->content))), 160) }}</p>
					<span class="link-arrow mt-auto pt-5">Read more <span aria-hidden="true">→</span></span>
				</div>
			</a>
			@endforeach
		</div>
	</div>
</section>

{{-- Publications --}}
<section class="container-x py-20 lg:py-24">
	<div class="grid gap-12 lg:grid-cols-12">
		<div class="lg:col-span-4">
			<p class="eyebrow">Publications</p>
			<h2 class="section-title mt-3">Recent papers</h2>
			@if ($summary)
			<div class="mt-8 rounded-2xl bg-navy-900 p-7 text-white">
				<p class="text-sm font-medium text-slate-300">{{ $summary->title }}</p>
				@if (preg_match('/(\d+)\s*papers?/i', (string) $summary->subtitle1, $m))
				<p class="mt-2 text-6xl font-bold tracking-tight">{{ $m[1] }}</p>
				<p class="text-sm text-slate-300">conference &amp; journal papers</p>
				@endif
				@if (preg_match('/\((.*)\)/', (string) $summary->subtitle1, $m))
				<ul class="mt-5 flex flex-wrap gap-1.5">
					@foreach (array_map('trim', explode(',', $m[1])) as $venue)
					<li class="rounded-full bg-white/10 px-2.5 py-1 text-xs font-medium">{{ $venue }}</li>
					@endforeach
				</ul>
				@endif
			</div>
			@endif
			<a href="{{ route('publications.show', 'top-tier') }}" class="link-arrow mt-6">All publications <span aria-hidden="true">→</span></a>
		</div>
		<ol class="divide-y divide-slate-200 border-y border-slate-200 lg:col-span-8">
			@foreach ($recentPubs as $pub)
			<li class="py-5">
				<div class="flex flex-wrap items-center gap-2">
					<span class="chip bg-navy-900 text-white">{{ $pub->venueShort() ?: $pub->year }}</span>
					@foreach ($pub->tags as $tag)
					<span class="chip" style="background:{{ $tag->background_color ?: '#eef2f7' }};color:{{ $tag->text_color ?: '#334155' }}">{{ $tag->label }}</span>
					@endforeach
				</div>
				<h3 class="mt-2 font-semibold leading-snug">
					@if ($url = $pub->primaryUrl())<a href="{{ $url }}" target="_blank" rel="noopener" class="hover:text-brand-600">{{ $pub->title }}</a>@else{{ $pub->title }}@endif
				</h3>
				<p class="mt-1 text-sm text-slate-500">{{ $pub->authorsText() }}</p>
			</li>
			@endforeach
		</ol>
	</div>
</section>

{{-- Research centers --}}
@if ($centers->isNotEmpty())
<section class="container-x">
	<div class="rounded-3xl border border-slate-200 p-8 sm:p-12">
		<div class="text-center">
			<p class="eyebrow">Centers + affiliates</p>
			<h2 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">Research centers under U-AIM</h2>
		</div>
		<ul class="mt-10 grid grid-cols-2 gap-6 lg:grid-cols-4">
			@foreach ($centers as $center)
			<li>
				<a href="{{ $center->link }}" target="_blank" rel="noopener" class="group block text-center">
					<div class="flex aspect-[3/2] items-center justify-center overflow-hidden rounded-xl bg-mist p-4 transition group-hover:bg-brand-50">
						<img src="{{ upload_url($center->image) }}" alt="" class="max-h-full w-full object-contain" loading="lazy" onerror="this.src='/img/no_img.png'">
					</div>
					<h3 class="mt-3 text-sm font-semibold text-slate-800 group-hover:text-brand-600">{{ $center->title }}</h3>
				</a>
			</li>
			@endforeach
		</ul>
	</div>
</section>
@endif

{{-- Photo band --}}
@if ($heroBanner)
<section class="relative mt-24 overflow-hidden">
	<img src="{{ upload_url($heroBanner->image) }}" alt="" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
	<div class="absolute inset-0 bg-gradient-to-r from-navy-900/90 via-navy-900/70 to-navy-900/20"></div>
	<div class="container-x relative py-24 text-white lg:py-32">
		<p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-100">Join us</p>
		<h2 class="mt-4 max-w-2xl text-3xl font-bold leading-tight text-white sm:text-4xl">{{ $heroBanner->caption1 ?: 'Artificial Intelligence & Machine Learning Lab' }}</h2>
		<p class="mt-4 max-w-xl text-slate-200">{{ $heroBanner->caption3 ?: 'Established under the guidance of Professor Chang D. Yoo at KAIST.' }}</p>
		<div class="mt-8 flex flex-wrap gap-3">
			<a href="{{ route('family.page', 'members') }}" class="btn-primary">Meet the team</a>
			<a href="{{ route('family.professor') }}" class="inline-flex items-center gap-2 rounded-full border border-white/40 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Professor Chang D. Yoo</a>
		</div>
	</div>
</section>
@endif
@endsection

@push('scripts')
@include('partials.popups', ['showPopups' => true])
@endpush

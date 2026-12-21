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
{{-- Hero: lab intro on the left; banner photos on the right inside the U-AIM target (the logo's red/green/blue rings),
     with "lock-on" corners that snap in on each new photo. Photos are shown whole, never cropped. --}}
@php
	$lead = $banners->first(fn ($b) => $b->caption1) ?? $banners->first();
	$topics = [
		['title' => 'Image · Video · Audio · Speech Diffusion', 'short' => 'Diffusion', 'img' => '/img/topics/diffusion.svg', 'dot' => 'bg-aim-green', 'text' => 'Generative diffusion models that create and edit images, video, audio and speech.'],
		['title' => 'Multimodal LLM', 'short' => 'Multimodal LLM', 'img' => '/img/topics/multimodal-llm.svg', 'dot' => 'bg-aim-blue', 'text' => 'Large language models that see, hear and read, reasoning across every modality.'],
		['title' => 'Physical AI', 'short' => 'Physical AI', 'img' => '/img/topics/physical-ai.svg', 'dot' => 'bg-aim-red', 'text' => 'Robots that understand instructions and act in the real world, from LLMs to control.'],
	];
@endphp
<section data-slider data-aim class="relative overflow-hidden bg-gradient-to-b from-brand-50 via-white to-white" aria-roledescription="carousel">
	<div class="container-x grid items-center gap-14 py-14 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:gap-16 lg:py-20">
		<div class="reveal is-visible">
			<p class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-ink shadow-sm ring-1 ring-brand-100">
				<span class="flex gap-1" aria-hidden="true"><span class="h-2 w-2 rounded-full bg-aim-red"></span><span class="h-2 w-2 rounded-full bg-aim-green"></span><span class="h-2 w-2 rounded-full bg-aim-blue"></span></span>
				KAIST · School of Electrical Engineering
			</p>
			<h1 class="mt-6 text-4xl font-bold leading-[1.1] tracking-tight sm:text-5xl lg:text-[3.25rem]">{{ $lead?->caption1 ?: 'Artificial Intelligence & Machine Learning Lab.' }}</h1>
			@if ($lead?->caption3)<p class="mt-6 max-w-xl text-lg leading-relaxed text-[#4c5a48]">{{ ucfirst($lead->caption3) }}</p>@endif
			@if ($lead?->caption2)<p class="mt-4 inline-flex items-center gap-2 text-[15px] font-semibold text-brand-600"><span class="relative flex h-2.5 w-2.5"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-500 opacity-60 motion-reduce:hidden"></span><span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-brand-500"></span></span>{{ $lead->caption2 }}</p>@endif
			<div class="mt-8 flex flex-wrap gap-3">
				<a href="{{ route('research.index') }}" class="btn-primary px-7 py-3 text-[15px]">Explore our research</a>
				<a href="{{ route('publications.show', 'international') }}" class="more-btn px-7 py-[10px] text-[15px]">Publications</a>
			</div>
			<dl class="mt-10 flex flex-wrap gap-x-10 gap-y-4 border-t border-brand-100 pt-6">
				@foreach (['publications' => 'Publications', 'members' => 'Members', 'alumni' => 'Alumni'] as $key => $label)
				@if (($stats[$key] ?? 0) > 0)
				<div><dt class="text-[13px] text-slate-500">{{ $label }}</dt><dd class="text-2xl font-bold text-ink">{{ number_format($stats[$key]) }}+</dd></div>
				@endif
				@endforeach
			</dl>
		</div>

		@if ($banners->isNotEmpty())
		<div class="relative mx-auto w-full max-w-[680px] px-4 sm:px-8">
			{{-- Target rings from the logo --}}
			<svg class="aim-rings pointer-events-none absolute left-1/2 top-1/2 -z-0 w-[120%] max-w-none -translate-x-1/2 -translate-y-1/2" viewBox="0 0 600 600" fill="none" aria-hidden="true">
				<circle class="aim-spin" cx="300" cy="300" r="292" stroke="#c8161d" stroke-opacity=".25" stroke-width="2" stroke-dasharray="2 10"/>
				<circle cx="300" cy="300" r="250" stroke="#c8161d" stroke-opacity=".09" stroke-width="14"/>
				<circle class="aim-spin-rev" cx="300" cy="300" r="205" stroke="#14a800" stroke-opacity=".28" stroke-width="2" stroke-dasharray="40 14"/>
				<circle cx="300" cy="300" r="170" stroke="#14a800" stroke-opacity=".1" stroke-width="14"/>
				<circle cx="300" cy="300" r="70" fill="#0070c0" fill-opacity=".08"/>
				<path d="M300 0v70M300 530v70M0 300h70M530 300h70" stroke="#001e00" stroke-opacity=".12" stroke-width="2"/>
			</svg>

			<div class="relative">
				<div class="aim-lock is-aiming pointer-events-none absolute inset-0 z-10" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
				<div class="relative aspect-[2/1] overflow-hidden rounded-[28px] bg-white shadow-[0_40px_80px_-30px_rgba(0,30,0,0.45)] ring-1 ring-black/5">
					@foreach ($banners as $banner)
					<div data-slide class="absolute inset-0 transition-opacity duration-1000 {{ $loop->first ? 'opacity-100' : 'opacity-0' }}">
						@include('partials.modern.thumb', ['url' => upload_url($banner->image), 'alt' => $banner->alt ?: 'U-AIM lab members'])
					</div>
					@endforeach
				</div>

				{{-- Research topics floating around the photo --}}
				@foreach ($topics as $i => $t)
				<a href="{{ route('research.index') }}" class="aim-float absolute z-20 hidden items-center gap-2 rounded-full bg-white px-3.5 py-2 text-[13px] font-semibold text-ink shadow-[0_12px_30px_-12px_rgba(0,30,0,0.35)] ring-1 ring-black/5 transition hover:text-brand-600 sm:inline-flex {{ ['-left-6 top-6', '-right-5 top-1/2', 'left-10 -bottom-5'][$i] }}" style="animation-delay: -{{ $i * 2 }}s">
					<span class="h-2.5 w-2.5 rounded-full {{ $t['dot'] }}" aria-hidden="true"></span>{{ $t['short'] }}
				</a>
				@endforeach
			</div>

			@if ($banners->count() > 1)
			<div class="relative mt-10 flex items-center justify-center gap-4">
				<button type="button" data-prev class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-ink transition hover:border-brand-500 hover:text-brand-600" aria-label="Previous photo">
					<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
				</button>
				<div data-dots class="flex gap-2"></div>
				<button type="button" data-next class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-ink transition hover:border-brand-500 hover:text-brand-600" aria-label="Next photo">
					<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
				</button>
			</div>
			@endif
		</div>
		@endif
	</div>
</section>

{{-- About + Research Topics --}}
<section class="py-20 lg:py-28">
	<div class="container-x">
		@if ($intro)
		<div class="reveal grid gap-8 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1fr)] lg:gap-20">
			<div>
				<p class="eyebrow">{{ $intro->title ?: 'About U-AIM' }}</p>
				<h2 class="section-title mt-4">
					@foreach (array_filter([$intro->subtitle1, $intro->subtitle2, $intro->subtitle3]) as $line){{ $line }}@unless ($loop->last)<br>@endunless @endforeach
				</h2>
			</div>
			<div>
				<p class="text-[16px] leading-[1.85]">{!! nl2br(e($intro->content)) !!}</p>
				<a href="{{ LegacyUrl::link($intro->link) }}" class="link-arrow mt-6 text-[15px]" @if (str_starts_with((string) $intro->link, 'http')) target="_blank" rel="noopener" @endif>
					@if (str_contains((string) $intro->link, 'youtube'))Watch the lab introduction @else Learn more @endif <span aria-hidden="true">→</span>
				</a>
			</div>
		</div>
		@endif

		<div class="mt-16 flex items-end justify-between gap-6">
			<h3 class="text-2xl font-bold sm:text-[1.75rem]">Research Topics</h3>
			<a href="{{ route('research.index') }}" class="link-arrow shrink-0">All research areas <span aria-hidden="true">→</span></a>
		</div>
		<ul class="mt-8 grid gap-6 md:grid-cols-3">
			@foreach ($topics as $t)
			<li class="reveal" style="transition-delay: {{ $loop->index * 90 }}ms">
				<a href="{{ route('research.index') }}" class="group block h-full overflow-hidden rounded-3xl bg-white ring-1 ring-slate-200/80 transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_50px_-24px_rgba(0,30,0,0.35)] hover:ring-brand-200">
					<div class="aspect-square overflow-hidden"><img src="{{ $t['img'] }}" alt="" class="h-full w-full transition duration-700 group-hover:scale-[1.04]" loading="lazy"></div>
					<div class="p-6">
						<h4 class="flex items-center gap-2.5 text-lg font-bold group-hover:text-brand-600"><span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $t['dot'] }}" aria-hidden="true"></span>{{ $t['title'] }}</h4>
						<p class="mt-2.5 leading-relaxed">{{ $t['text'] }}</p>
					</div>
				</a>
			</li>
			@endforeach
		</ul>
	</div>
</section>

{{-- Research focus --}}
@if ($features->isNotEmpty())
<section class="bg-mist py-20 lg:py-28">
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
<section class="bg-white py-20 lg:py-28">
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
		<div class="grid gap-10 rounded-3xl bg-brand-50 p-8 ring-1 ring-brand-100 sm:p-12 lg:grid-cols-[1fr_auto] lg:items-center">
			<div>
				<p class="eyebrow">Publications</p>
				<h2 class="mt-4 text-2xl font-bold sm:text-3xl">{{ $summary->title }}</h2>
				<ul class="mt-6 space-y-3">
					@foreach (array_filter([$summary->subtitle1, $summary->subtitle2, $summary->subtitle3]) as $line)
					@php([$label, $rest] = array_pad(explode(':', $line, 2), 2, ''))
					<li class="flex flex-col gap-1 border-t border-brand-100 pt-3 text-sm sm:flex-row sm:gap-4">
						<span class="shrink-0 font-semibold text-ink sm:w-64">{{ trim($label) }}</span>
						<span>{{ trim($rest) }}</span>
					</li>
					@endforeach
				</ul>
			</div>
			<a href="{{ route('publications.show', 'international') }}" class="btn-primary self-start px-7 py-3 lg:self-center">View all publications <span aria-hidden="true">→</span></a>
		</div>
	</div>
</section>
@endif
@endsection

@push('scripts')
@include('partials.popups', ['showPopups' => true])
@endpush

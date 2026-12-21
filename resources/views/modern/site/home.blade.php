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
{{-- Hero: lab intro on the left, large banner photo on the right with "lock-on" corners (the U-AIM "aim")
     that snap in on each new photo. Plain-colour bars baked into a photo are trimmed by modern.js. --}}
@php
	$lead = $banners->first(fn ($b) => $b->caption1) ?? $banners->first();
	$topics = [
		['title' => 'Image · Video · Audio · Speech Diffusion', 'short' => 'Diffusion', 'img' => '/img/topics/diffusion.svg', 'dot' => 'bg-aim-green', 'bg' => 'bg-[#eaf6e6]', 'text' => 'Generative diffusion models that create and edit images, video, audio and speech.'],
		['title' => 'Multimodal LLM', 'short' => 'Multimodal LLM', 'img' => '/img/topics/multimodal-llm.svg', 'dot' => 'bg-aim-blue', 'bg' => 'bg-[#e8f1fa]', 'text' => 'Large language models that see, hear and read, reasoning across every modality.'],
		['title' => 'Physical AI', 'short' => 'Physical AI', 'img' => '/img/topics/physical-ai.svg', 'dot' => 'bg-aim-red', 'bg' => 'bg-[#fbeeee]', 'text' => 'Robots that understand instructions and act in the real world, from LLMs to control.'],
	];
	// Prefer real figures from the lab's papers (public/img/topics/*.jpg); the drawn .svg is the fallback.
	foreach ($topics as &$t) {
		$jpg = preg_replace('/\.svg$/', '.jpg', $t['img']);
		if (is_file(public_path($jpg))) { $t['img'] = $jpg; $t['photo'] = true; }
	}
	unset($t);
@endphp
<section data-slider data-aim class="relative overflow-hidden bg-gradient-to-b from-brand-50 via-white to-white" aria-roledescription="carousel">
	<div class="mx-auto grid w-full max-w-[1500px] items-center gap-8 px-5 py-8 sm:px-8 lg:grid-cols-[minmax(0,4fr)_minmax(0,6fr)] lg:gap-12 lg:py-10">
		<div class="reveal is-visible">
			<p class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-ink shadow-sm ring-1 ring-brand-100">
				<span class="flex gap-1" aria-hidden="true"><span class="h-2 w-2 rounded-full bg-aim-red"></span><span class="h-2 w-2 rounded-full bg-aim-green"></span><span class="h-2 w-2 rounded-full bg-aim-blue"></span></span>
				KAIST · School of Electrical Engineering
			</p>
			<h1 class="mt-5 text-3xl font-bold leading-[1.12] tracking-tight sm:text-4xl xl:text-[2.6rem]">{{ $lead?->caption1 ?: 'Artificial Intelligence & Machine Learning Lab.' }}</h1>
			@if ($lead?->caption3)<p class="mt-4 max-w-xl text-[16px] leading-relaxed text-[#4c5a48]">{{ ucfirst($lead->caption3) }}</p>@endif
			@if ($lead?->caption2)<p class="mt-3 inline-flex items-center gap-2 text-[14px] font-semibold text-brand-600"><span class="relative flex h-2.5 w-2.5"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-500 opacity-60 motion-reduce:hidden"></span><span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-brand-500"></span></span>{{ $lead->caption2 }}</p>@endif
			<div class="mt-6 flex flex-wrap gap-3">
				<a href="{{ route('research.index') }}" class="btn-primary">Explore our research</a>
				<a href="{{ route('publications.show', 'international') }}" class="more-btn">Publications</a>
			</div>
			<dl class="mt-7 flex flex-wrap gap-x-10 gap-y-3 border-t border-brand-100 pt-5">
				@foreach (['publications' => 'Publications', 'members' => 'Members', 'alumni' => 'Alumni'] as $key => $label)
				@if (($stats[$key] ?? 0) > 0)
				<div><dt class="text-[13px] text-slate-500">{{ $label }}</dt><dd class="text-2xl font-bold text-ink">{{ number_format($stats[$key]) }}+</dd></div>
				@endif
				@endforeach
			</dl>
		</div>

		@if ($banners->isNotEmpty())
		<div class="relative w-full">

			<div class="relative">
				<div class="aim-lock is-aiming pointer-events-none absolute inset-0 z-10" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
				<div class="relative aspect-[2.15/1] overflow-hidden rounded-2xl bg-white shadow-[0_30px_60px_-30px_rgba(0,30,0,0.4)] ring-1 ring-black/5">
					@foreach ($banners as $banner)
					<div data-slide class="absolute inset-0 transition-opacity duration-1000 {{ $loop->first ? 'opacity-100' : 'opacity-0' }}">
						@include('partials.modern.thumb', ['url' => upload_url($banner->image), 'alt' => $banner->alt ?: 'U-AIM lab members', 'trim' => true])
					</div>
					@endforeach
				</div>

			</div>

			@if ($banners->count() > 1)
			<div class="mt-4 flex items-center justify-center gap-4">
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
<section class="py-12 lg:py-16">
	<div class="container-x">
		@if ($intro)
		<div class="reveal grid gap-6 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1fr)] lg:gap-16">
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

		<div class="mt-10 flex items-end justify-between gap-6">
			<h3 class="text-2xl font-bold sm:text-[1.75rem]">Research Topics</h3>
			<a href="{{ route('research.index') }}" class="link-arrow shrink-0">All research areas <span aria-hidden="true">→</span></a>
		</div>
		<ul class="mt-6 grid gap-5 md:grid-cols-3">
			@foreach ($topics as $t)
			<li class="reveal" style="transition-delay: {{ $loop->index * 90 }}ms">
				<a href="{{ route('research.index') }}" class="group flex h-full flex-col overflow-hidden rounded-xl bg-white ring-1 ring-slate-200/80 transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_50px_-24px_rgba(0,30,0,0.35)] hover:ring-brand-200">
					<div class="relative aspect-[16/10] overflow-hidden {{ $t['bg'] }}">
						@if (! empty($t['photo']))
						@include('partials.modern.thumb', ['url' => $t['img'], 'alt' => $t['title'], 'fit' => 'cover'])
						@else
						<img src="{{ $t['img'] }}" alt="" class="mx-auto h-full w-auto transition duration-700 group-hover:scale-[1.04]" loading="lazy">
						@endif
					</div>
					<div class="p-5">
						<h4 class="flex items-start gap-2 text-[15.5px] font-bold leading-snug group-hover:text-brand-600"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $t['dot'] }}" aria-hidden="true"></span>{{ $t['title'] }}</h4>
						<p class="mt-2 text-[13.5px] leading-relaxed">{{ $t['text'] }}</p>
					</div>
				</a>
			</li>
			@endforeach
		</ul>
	</div>
</section>

{{-- Research focus --}}
@if ($features->isNotEmpty())
<section class="bg-mist py-12 lg:py-16">
	<div class="container-x">
		<div class="reveal text-center">
						<h2 class="section-title">What we're working on</h2>
		</div>
		<ul class="mt-8 grid gap-6 md:grid-cols-3">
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
<section class="border-t border-slate-200/70 bg-white py-12 lg:py-16">
	<div class="container-x">
		<div class="reveal flex flex-col items-center text-center">
						<h2 class="section-title">News</h2>
		</div>
		<ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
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
		<div class="mt-8 text-center"><a href="{{ route('boards.show', 'media') }}" class="more-btn">VIEW ALL NEWS <span aria-hidden="true">→</span></a></div>
	</div>
</section>

{{-- Research centers --}}
@if ($centers->isNotEmpty())
<section class="bg-white py-12 lg:py-16">
	<div class="container-x">
		<div class="reveal text-center">
						<h2 class="section-title">Research Centers under U-AIM</h2>
		</div>
		<ul class="mt-8 grid grid-cols-2 gap-5 lg:grid-cols-4 lg:gap-6">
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
<section class="py-12 lg:py-14">
	<div class="container-x reveal">
		<div class="grid gap-10 rounded-xl bg-brand-50 p-7 ring-1 ring-brand-100 sm:p-9 lg:grid-cols-[1fr_auto] lg:items-center">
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

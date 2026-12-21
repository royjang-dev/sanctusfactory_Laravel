{{-- Modern inner page: the original navy banner + left sub-menu, refined. Set $title, $nav; optional $subTitle, $lead, $sideMenu. --}}
@extends('layouts.modern')

@php
	$section = collect(\App\Support\SiteNav::items())->first(fn ($i) => \App\Support\SiteNav::isActive($nav ?? null, $i['key']));
	$children = $section['children'] ?? [];
	$bannerTitle = $section['label'] ?? ($title ?? '');
	$pageTitle = $subTitle ?? $title ?? '';
	$sideMenu = ($sideMenu ?? true) && count($children) > 1;
@endphp

@section('content')
<section class="relative overflow-hidden bg-brand-600 bg-[url('/img/dotted-bg.png')] bg-cover bg-center">
	<div class="absolute inset-0 bg-gradient-to-b from-navy-900/10 to-navy-900/40"></div>
	<div class="container-x relative flex min-h-[220px] flex-col items-center justify-center py-14 text-center">
		<h1 class="text-4xl font-bold tracking-tight !text-white sm:text-5xl">{{ $bannerTitle }}</h1>
		<nav aria-label="Breadcrumb" class="mt-4 flex items-center gap-2 text-[13px] text-white/75">
			<a href="{{ route('home') }}" class="hover:text-white">Home</a>
			@if ($section)<span aria-hidden="true">›</span><a href="{{ $section['url'] }}" class="hover:text-white">{{ $section['label'] }}</a>@endif
			@if ($pageTitle && $pageTitle !== $bannerTitle)<span aria-hidden="true">›</span><span class="text-white">{{ $pageTitle }}</span>@endif
		</nav>
	</div>
</section>

<div class="container-x py-14 lg:py-20 {{ $sideMenu ? 'grid gap-10 lg:grid-cols-[210px_minmax(0,1fr)] lg:gap-16' : '' }}">
	@if ($sideMenu)
	<aside class="lg:sticky lg:top-28 lg:self-start">
		<ul class="flex gap-2 overflow-x-auto pb-2 lg:flex-col lg:gap-0 lg:overflow-visible lg:border-y-2 lg:border-ink lg:pb-0">
			@foreach ($children as $child)
			@php($active = \App\Support\SiteNav::isActive($nav ?? null, $child['key'], $child['also'] ?? []))
			<li class="shrink-0 lg:border-b lg:border-slate-200 lg:last:border-b-0">
				<a href="{{ $child['url'] }}" @if ($active) aria-current="page" @endif
				   class="flex items-center justify-between whitespace-nowrap rounded-full px-4 py-2 text-sm transition lg:rounded-none lg:px-4 lg:py-3.5 lg:whitespace-normal {{ $active ? 'bg-brand-600 font-semibold text-white' : 'bg-mist text-slate-600 hover:text-brand-600 lg:bg-transparent' }}">
					{{ $child['label'] }}
					<span class="hidden text-xs lg:inline {{ $active ? 'opacity-100' : 'opacity-0' }}" aria-hidden="true">→</span>
				</a>
			</li>
			@endforeach
		</ul>
	</aside>
	@endif
	<div class="min-w-0">
		@unless ($hideTitle ?? false)
		<h2 class="page-title">{{ $pageTitle }}</h2>
		@isset($lead)<p class="mt-5 max-w-3xl leading-relaxed text-slate-500">{{ $lead }}</p>@endisset
		@endunless
		<div class="{{ ($hideTitle ?? false) ? '' : 'mt-8' }}">
			@yield('body')
		</div>
	</div>
</div>
@endsection

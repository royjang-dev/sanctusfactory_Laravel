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
<section class="relative overflow-hidden bg-brand-50">
	{{-- U-AIM target rings, faint, on the right --}}
	<svg class="pointer-events-none absolute -right-24 top-1/2 h-[480px] w-[480px] -translate-y-1/2" viewBox="0 0 600 600" fill="none" aria-hidden="true">
		<circle cx="300" cy="300" r="270" stroke="#c8161d" stroke-opacity=".12" stroke-width="22"/>
		<circle cx="300" cy="300" r="180" stroke="#14a800" stroke-opacity=".16" stroke-width="22"/>
		<circle cx="300" cy="300" r="80" fill="#0070c0" fill-opacity=".1"/>
	</svg>
	<div class="container-x relative flex min-h-[200px] flex-col justify-center py-14">
		<nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[13px] text-slate-500">
			<a href="{{ route('home') }}" class="hover:text-brand-600">Home</a>
			@if ($section)<span aria-hidden="true">›</span><a href="{{ $section['url'] }}" class="hover:text-brand-600">{{ $section['label'] }}</a>@endif
			@if ($pageTitle && $pageTitle !== $bannerTitle)<span aria-hidden="true">›</span><span class="text-ink">{{ $pageTitle }}</span>@endif
		</nav>
		<h1 class="mt-3 text-4xl font-bold tracking-tight sm:text-5xl">{{ $bannerTitle }}</h1>
	</div>
</section>

<div class="container-x py-14 lg:py-20 {{ $sideMenu ? 'grid gap-10 lg:grid-cols-[210px_minmax(0,1fr)] lg:gap-16' : '' }}">
	@if ($sideMenu)
	<aside class="lg:sticky lg:top-28 lg:self-start">
		<ul class="flex gap-2 overflow-x-auto pb-2 lg:flex-col lg:gap-0 lg:overflow-visible lg:border-y lg:border-slate-200 lg:pb-0">
			@foreach ($children as $child)
			@php($active = \App\Support\SiteNav::isActive($nav ?? null, $child['key'], $child['also'] ?? []))
			<li class="shrink-0 lg:border-b lg:border-slate-200 lg:last:border-b-0">
				<a href="{{ $child['url'] }}" @if ($active) aria-current="page" @endif
				   class="flex items-center justify-between whitespace-nowrap rounded-full px-4 py-2 text-sm transition lg:rounded-none lg:px-4 lg:py-3.5 lg:whitespace-normal {{ $active ? 'bg-brand-50 font-semibold text-brand-700 lg:border-l-[3px] lg:border-brand-500' : 'bg-mist text-slate-600 hover:text-brand-600 lg:bg-transparent' }}">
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

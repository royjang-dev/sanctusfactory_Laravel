{{-- Modern inner page: title band + optional section menu on the left. Set $title, $nav; optional $subTitle, $lead. --}}
@extends('layouts.modern')

@php
	$section = collect(\App\Support\SiteNav::items())->first(fn ($i) => \App\Support\SiteNav::isActive($nav ?? null, $i['key']));
	$children = $section['children'] ?? [];
	$pageTitle = $subTitle ?? $title ?? '';
	$sideMenu = ($sideMenu ?? true) && count($children) > 1;
@endphp

@section('content')
<section class="relative overflow-hidden border-b border-slate-200 bg-mist">
	<div aria-hidden="true" class="hex pointer-events-none absolute -right-32 -top-20 h-80 w-96 bg-white/70"></div>
	<div class="container-x relative py-12 lg:py-16">
		<nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-slate-500">
			<a href="{{ route('home') }}" class="hover:text-brand-600">Home</a>
			@if ($section)
			<span aria-hidden="true">/</span><a href="{{ $section['url'] }}" class="hover:text-brand-600">{{ $section['label'] }}</a>
			@endif
		</nav>
		<h1 class="mt-4 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">{{ $pageTitle }}</h1>
		@isset($lead)<p class="mt-4 max-w-3xl text-lg leading-relaxed text-slate-600">{{ $lead }}</p>@endisset
	</div>
</section>

<div class="container-x py-12 lg:py-16 {{ $sideMenu ? 'grid gap-10 lg:grid-cols-[220px_minmax(0,1fr)] lg:gap-14' : '' }}">
	@if ($sideMenu)
	<aside class="lg:sticky lg:top-28 lg:self-start">
		<p class="eyebrow">{{ $section['label'] }}</p>
		<ul class="mt-4 flex gap-2 overflow-x-auto pb-2 lg:flex-col lg:gap-0.5 lg:overflow-visible lg:border-l lg:border-slate-200 lg:pb-0">
			@foreach ($children as $child)
			@php($on = \App\Support\SiteNav::isActive($nav ?? null, $child['key']))
			<li class="shrink-0">
				<a href="{{ $child['url'] }}" @if ($on) aria-current="page" @endif
				   class="block whitespace-nowrap rounded-full px-4 py-2 text-sm transition lg:-ml-px lg:rounded-none lg:border-l-2 lg:py-1.5 lg:whitespace-normal {{ $on ? 'bg-brand-50 font-semibold text-brand-700 lg:border-brand-600 lg:bg-transparent' : 'bg-slate-100 text-slate-600 hover:text-brand-600 lg:border-transparent lg:bg-transparent' }}">{{ $child['label'] }}</a>
			</li>
			@endforeach
		</ul>
	</aside>
	@endif
	<div class="min-w-0">
		@yield('body')
	</div>
</div>
@endsection

{{-- Phase 2 modern theme shell. Pages set $title and $nav (active menu key, e.g. "family.members"). --}}
@php
	$nav = $nav ?? null;
	$siteName = 'U-AIM Lab';
	$items = \App\Support\SiteNav::items();
	$logo = upload_url(setting('logo')['theme1'] ?? null) ?: '/img/no_img.png';
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-pt-24">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>{{ isset($title) && $title ? $title.' | ' : '' }}{{ $siteName }} · KAIST</title>
	<meta name="description" content="{{ $description ?? 'U-AIM: Artificial Intelligence & Machine Learning Lab at KAIST, led by Professor Chang D. Yoo.' }}">
	<meta property="og:title" content="{{ $title ?? $siteName }}">
	<meta property="og:type" content="website">
	<meta property="og:url" content="{{ url()->current() }}">
	<meta property="og:image" content="{{ url($logo) }}">
	<meta property="og:site_name" content="{{ $siteName }}">
	<link rel="icon" type="image/png" sizes="32x32" href="/img/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="/img/favicon/favicon-16x16.png">
	<link rel="apple-touch-icon" href="/img/favicon/apple-icon-180x180.png">
	<meta name="theme-color" content="#b3121b">
	@vite(['resources/css/modern.css', 'resources/js/modern.js'])
	@stack('head')
	{!! setting('site')['analytics'] ?? '' !!}
</head>
<body class="min-h-screen">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

{{-- Utility bar --}}
<div class="bg-navy-900 text-xs text-slate-300">
	<div class="container-x flex h-9 items-center justify-between gap-4">
		<a href="https://www.kaist.ac.kr" target="_blank" rel="noopener" class="hidden font-medium tracking-wide hover:text-white sm:block">KAIST · School of Electrical Engineering</a>
		<div class="ml-auto flex items-center gap-4">
			@auth
				<span class="hidden sm:inline">Signed in as <span class="font-semibold text-white">{{ auth()->user()->name }}</span></span>
				@if (auth()->user()->isAdmin())<a href="/admin" class="font-semibold text-white hover:underline">Admin</a>@endif
				<form method="post" action="{{ route('logout') }}">@csrf<button class="hover:text-white">Log out</button></form>
			@else
				<a href="{{ route('login') }}" class="font-semibold hover:text-white">Member login</a>
			@endauth
		</div>
	</div>
</div>

{{-- Header --}}
<header data-header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/90 backdrop-blur transition-shadow">
	<div class="container-x flex h-20 items-center justify-between gap-6">
		<a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="U-AIM home">
			<img src="{{ $logo }}" alt="U-AIM" class="h-10 w-auto">
			<span class="hidden border-l border-slate-300 pl-3 text-[11px] font-medium uppercase leading-tight tracking-wider text-slate-500 xl:block">Artificial Intelligence &amp;<br>Machine Learning Lab</span>
		</a>

		<nav class="hidden lg:block" aria-label="Main">
			<ul class="flex items-center gap-1">
				@foreach ($items as $item)
				@php($active = \App\Support\SiteNav::isActive($nav, $item['key']))
				<li class="group relative">
					<a href="{{ $item['url'] }}" @if (! empty($item['external'])) target="_blank" rel="noopener" @endif
					   class="relative flex items-center gap-1 rounded-md px-3.5 py-2 text-[15px] font-medium transition {{ $active ? 'text-brand-600' : 'text-slate-800 hover:text-brand-600' }}">
						{{ $item['label'] }}
						@if (! empty($item['children']))
						<svg class="h-3.5 w-3.5 opacity-60 transition group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.06l3.71-3.83a.75.75 0 111.08 1.04l-4.25 4.39a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
						@endif
						@if (! empty($item['external']))
						<svg class="h-3 w-3 opacity-50" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M11 3a1 1 0 100 2h2.59l-6.3 6.29a1 1 0 101.42 1.42L15 6.41V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"/><path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z"/></svg>
						@endif
						@if ($active)<span class="absolute inset-x-3.5 -bottom-[23px] h-0.5 bg-brand-600"></span>@endif
					</a>
					@if (! empty($item['children']))
					<div class="invisible absolute left-0 top-full pt-3 opacity-0 transition duration-150 group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
						<ul class="w-64 rounded-xl border border-slate-200 bg-white p-2 shadow-xl">
							@foreach ($item['children'] as $child)
							<li><a href="{{ $child['url'] }}" class="block rounded-lg px-3 py-2 text-sm transition {{ \App\Support\SiteNav::isActive($nav, $child['key']) ? 'bg-brand-50 font-semibold text-brand-700' : 'text-slate-700 hover:bg-slate-50 hover:text-brand-600' }}">{{ $child['label'] }}</a></li>
							@endforeach
						</ul>
					</div>
					@endif
				</li>
				@endforeach
			</ul>
		</nav>

		<div class="flex items-center gap-1">
			<button type="button" data-toggle="site-search" aria-controls="site-search" aria-expanded="false" class="rounded-full p-2.5 text-slate-600 transition hover:bg-slate-100 hover:text-brand-600" aria-label="Search">
				<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
			</button>
			<button type="button" data-toggle="mobile-nav" aria-controls="mobile-nav" aria-expanded="false" class="rounded-full p-2.5 text-slate-700 transition hover:bg-slate-100 lg:hidden" aria-label="Menu">
				<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
			</button>
		</div>
	</div>

	{{-- Search panel --}}
	<div id="site-search" class="hidden border-t border-slate-200 bg-white">
		<form action="{{ route('search') }}" method="get" class="container-x flex items-center gap-3 py-4" role="search">
			<input type="search" name="keyword" value="{{ request('keyword') }}" placeholder="Search news, projects, papers, people…" class="w-full rounded-full border border-slate-300 px-5 py-3 text-sm outline-none transition focus:border-brand-600 focus:ring-4 focus:ring-brand-100">
			<button class="btn-primary shrink-0">Search</button>
		</form>
	</div>

	{{-- Mobile menu --}}
	<nav id="mobile-nav" class="hidden max-h-[calc(100vh-5rem)] overflow-y-auto border-t border-slate-200 bg-white lg:hidden" aria-label="Mobile">
		<ul class="container-x divide-y divide-slate-100 py-2">
			@foreach ($items as $item)
			<li class="py-2">
				<a href="{{ $item['url'] }}" @if (! empty($item['external'])) target="_blank" rel="noopener" @endif class="block py-1.5 font-semibold {{ \App\Support\SiteNav::isActive($nav, $item['key']) ? 'text-brand-600' : 'text-slate-900' }}">{{ $item['label'] }}</a>
				@if (! empty($item['children']))
				<ul class="grid grid-cols-2 gap-x-4 pb-1">
					@foreach ($item['children'] as $child)
					<li><a href="{{ $child['url'] }}" class="block py-1.5 text-sm {{ \App\Support\SiteNav::isActive($nav, $child['key']) ? 'text-brand-600' : 'text-slate-600' }}">{{ $child['label'] }}</a></li>
					@endforeach
				</ul>
				@endif
			</li>
			@endforeach
		</ul>
	</nav>
</header>

<main id="main">
	@yield('content')
</main>

{{-- Footer --}}
<footer class="@yield('footer_gap', 'mt-24') bg-navy-900 text-slate-300">
	<div class="container-x grid gap-12 py-16 md:grid-cols-12">
		<div class="md:col-span-5">
			<div class="inline-flex rounded-lg bg-white px-3 py-2"><img src="{{ $logo }}" alt="U-AIM" class="h-9 w-auto"></div>
			<p class="mt-5 max-w-sm text-sm leading-relaxed text-slate-400">Artificial Intelligence &amp; Machine Learning Lab (formerly Statistical Learning for Signal Processing Lab.), School of Electrical Engineering, KAIST.</p>
			<dl class="mt-6 space-y-2 text-sm">
				<div class="flex gap-3"><dt class="w-16 shrink-0 font-semibold text-white">Address</dt><dd>LG Hall (N24) 2106, KAIST, 291 Daehak-ro, Yuseong-gu, Daejeon 34141, Korea</dd></div>
				<div class="flex gap-3"><dt class="w-16 shrink-0 font-semibold text-white">Tel</dt><dd>+82-42-350-5470, 8070</dd></div>
			</dl>
		</div>
		<div class="grid grid-cols-2 gap-8 sm:grid-cols-3 md:col-span-7">
			@foreach (array_slice($items, 0, 3) as $item)
			<div>
				<h3 class="text-sm font-semibold uppercase tracking-wider text-white">{{ $item['label'] }}</h3>
				<ul class="mt-4 space-y-2.5 text-sm">
					@foreach (array_slice($item['children'] ?? [], 0, 5) as $child)
					<li><a href="{{ $child['url'] }}" class="transition hover:text-white">{{ $child['label'] }}</a></li>
					@endforeach
				</ul>
			</div>
			@endforeach
		</div>
	</div>
	<div class="border-t border-white/10">
		<div class="container-x flex flex-col gap-2 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
			<p>© {{ date('Y') }} U-AIM Lab, KAIST. All rights reserved.</p>
			<p class="flex gap-4">
				<a href="{{ route('boards.show', 'media') }}" class="hover:text-white">News</a>
				<a href="{{ route('lectures') }}" class="hover:text-white">Lectures</a>
				<a href="https://www.kaist.ac.kr" target="_blank" rel="noopener" class="hover:text-white">KAIST</a>
			</p>
		</div>
	</div>
</footer>

@include('partials.popups')
@stack('scripts')
</body>
</html>

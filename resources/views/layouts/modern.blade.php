{{-- Modern theme shell: the original U-AIM header (logo, centered menu, search) and sitemap footer, refined. --}}
@php
	$nav = $nav ?? null;
	$items = \App\Support\SiteNav::items();
	$logo = upload_url(setting('logo')['theme1'] ?? null) ?: '/img/UAIM_logo.png';
	$on = fn (array $i) => \App\Support\SiteNav::isActive($nav, $i['key'], $i['also'] ?? []);
@endphp
<!DOCTYPE html>
<html lang="ko">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<title>{{ isset($title) && $title ? $title.' | ' : '' }}U-AIM · KAIST</title>
	<meta name="description" content="{{ $description ?? 'U-AIM: Artificial Intelligence & Machine Learning Lab at KAIST, led by Professor Chang D. Yoo.' }}">
	<meta property="og:title" content="{{ $title ?? 'U-AIM' }}">
	<meta property="og:type" content="website">
	<meta property="og:url" content="{{ url()->current() }}">
	<meta property="og:image" content="{{ url($logo) }}">
	<meta property="og:site_name" content="U-AIM">
	<link rel="icon" type="image/png" sizes="32x32" href="/img/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="/img/favicon/favicon-16x16.png">
	<link rel="apple-touch-icon" href="/img/favicon/apple-icon-180x180.png">
	<meta name="theme-color" content="#ffffff">
	<script>document.documentElement.classList.add('js')</script>
	@vite(['resources/css/modern.css', 'resources/js/modern.js'])
	@stack('head')
	{!! setting('site')['analytics'] ?? '' !!}
</head>
<body class="min-h-screen">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

<header data-header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/95 backdrop-blur transition-shadow">
	<div class="container-x flex h-[72px] items-center gap-6">
		<a href="{{ route('home') }}" class="shrink-0" aria-label="U-AIM home">
			<img src="{{ $logo }}" alt="U-AIM" class="h-9 w-auto">
		</a>

		<nav class="mx-auto hidden h-full lg:block" aria-label="Main">
			<ul class="flex h-full items-stretch">
				@foreach ($items as $item)
				<li class="group relative flex">
					<a href="{{ $item['url'] }}" @if (! empty($item['external'])) target="_blank" rel="noopener" @endif
					   class="relative flex items-center px-5 text-[15.5px] font-semibold transition xl:px-7 {{ $on($item) ? 'text-brand-600' : 'text-ink hover:text-brand-600' }}">
						{{ $item['label'] }}
						<span class="absolute inset-x-5 bottom-0 h-[3px] origin-left rounded-full bg-brand-600 transition-transform duration-300 xl:inset-x-7 {{ $on($item) ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}"></span>
					</a>
					@if (! empty($item['children']))
					<div class="invisible absolute left-1/2 top-full -translate-x-1/2 pt-2 opacity-0 transition duration-200 group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
						<ul class="w-60 rounded-xl border border-slate-200 bg-white p-2 shadow-[0_20px_50px_-20px_rgba(0,36,64,0.35)]">
							@foreach ($item['children'] as $child)
							<li><a href="{{ $child['url'] }}" class="block rounded-lg px-3.5 py-2 text-[14px] transition {{ $on($child) ? 'bg-brand-50 font-semibold text-brand-600' : 'text-slate-600 hover:bg-mist hover:text-brand-600' }}">{{ $child['label'] }}</a></li>
							@endforeach
						</ul>
					</div>
					@endif
				</li>
				@endforeach
			</ul>
		</nav>

		<div class="ml-auto flex items-center gap-2 lg:ml-0">
			<form action="{{ route('search') }}" method="get" role="search" class="hidden items-center rounded-full border border-slate-300 bg-white pl-4 transition focus-within:border-brand-600 focus-within:ring-4 focus-within:ring-brand-100 xl:flex">
				<label for="hd-search" class="sr-only">Search</label>
				<input id="hd-search" type="search" name="keyword" placeholder="Search..." class="w-40 bg-transparent py-2 text-sm outline-none placeholder:text-slate-400">
				<button class="p-2.5 text-brand-600" aria-label="Search"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg></button>
			</form>
			<button type="button" data-toggle="site-search" aria-controls="site-search" aria-expanded="false" class="rounded-full p-2.5 text-ink transition hover:bg-mist xl:hidden" aria-label="Search">
				<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
			</button>
			@auth
			<details class="relative">
				<summary class="flex h-8 w-8 cursor-pointer list-none items-center justify-center rounded-full bg-brand-600 text-xs font-bold text-white" title="{{ auth()->user()->name }}">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</summary>
				<div class="absolute right-0 mt-2 w-48 rounded-xl border border-slate-200 bg-white p-2 text-sm shadow-xl">
					<p class="px-3 py-2 font-semibold text-ink">{{ auth()->user()->name }}</p>
					@if (auth()->user()->isAdmin())<a href="/admin" class="block rounded-lg px-3 py-2 hover:bg-mist">Admin</a>@endif
					<form method="post" action="{{ route('logout') }}">@csrf<button class="w-full rounded-lg px-3 py-2 text-left hover:bg-mist">Log out</button></form>
				</div>
			</details>
			@endauth
			<button type="button" data-toggle="mobile-nav" aria-controls="mobile-nav" aria-expanded="false" class="rounded-full p-2.5 text-ink transition hover:bg-mist lg:hidden" aria-label="Menu">
				<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
			</button>
		</div>
	</div>

	<div id="site-search" class="hidden border-t border-slate-200 bg-white xl:hidden">
		<form action="{{ route('search') }}" method="get" class="container-x flex items-center gap-3 py-4" role="search">
			<input type="search" name="keyword" value="{{ request('keyword') }}" placeholder="Search..." class="w-full rounded-full border border-slate-300 px-5 py-2.5 text-sm outline-none focus:border-brand-600 focus:ring-4 focus:ring-brand-100">
			<button class="btn-primary shrink-0">Search</button>
		</form>
	</div>

	<nav id="mobile-nav" class="hidden max-h-[calc(100vh-72px)] overflow-y-auto border-t border-slate-200 bg-white lg:hidden" aria-label="Mobile">
		<ul class="container-x divide-y divide-slate-100 py-2">
			@foreach ($items as $item)
			<li class="py-2.5">
				<a href="{{ $item['url'] }}" @if (! empty($item['external'])) target="_blank" rel="noopener" @endif class="block py-1 font-bold {{ $on($item) ? 'text-brand-600' : 'text-ink' }}">{{ $item['label'] }}</a>
				@if (! empty($item['children']))
				<ul class="grid grid-cols-2 gap-x-4 pb-1">
					@foreach ($item['children'] as $child)
					<li><a href="{{ $child['url'] }}" class="block py-1.5 text-sm {{ $on($child) ? 'font-semibold text-brand-600' : 'text-slate-500' }}">{{ $child['label'] }}</a></li>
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

<footer>
	<div class="border-t border-brand-100 bg-mist">
		<div class="container-x grid gap-10 py-16 sm:grid-cols-3 lg:grid-cols-[1.4fr_repeat(6,minmax(0,1fr))]">
			<div class="sm:col-span-3 lg:col-span-1">
				<img src="{{ $logo }}" alt="U-AIM" class="h-9 w-auto">
				<p class="mt-4 max-w-xs text-[13.5px] leading-relaxed">Artificial Intelligence &amp; Machine Learning Lab at KAIST, led by Professor Chang D. Yoo.</p>
			</div>
			@foreach ($items as $item)
			<div>
				<a href="{{ $item['url'] }}" @if (! empty($item['external'])) target="_blank" rel="noopener" @endif class="text-[15px] font-semibold text-ink hover:text-brand-600">{{ $item['label'] }}</a>
				@if (! empty($item['children']))
				<ul class="mt-5 space-y-2.5 text-[13.5px]">
					@foreach ($item['children'] as $child)
					<li><a href="{{ $child['url'] }}" class="transition hover:text-brand-600">{{ $child['label'] }}</a></li>
					@endforeach
				</ul>
				@endif
			</div>
			@endforeach
		</div>
	</div>
	<div class="border-t border-brand-100 bg-white text-[13px] text-slate-500">
		<div class="container-x flex flex-col gap-6 py-8 md:flex-row md:items-center md:justify-between">
			<div class="space-y-1.5">
				<p>Address. LG Hall(N24) 2106, KAIST, 291 Daehak-ro, Yuseong-gu, Daejeon-si (34141), Korea <span class="mx-2 text-slate-300">|</span> TEL. 82-42-350-5470, 8070</p>
				<p class="text-slate-400">Copyright © {{ date('Y') }} U-AIM Lab. All rights reserved.
					@guest<a href="{{ route('login') }}" class="ml-3 font-medium text-brand-600 underline-offset-2 hover:underline">Member login</a>@endguest
				</p>
			</div>
			<a href="https://maps.google.com/?q=KAIST+LG+Hall+N24" target="_blank" rel="noopener" class="inline-flex shrink-0 items-center gap-2 rounded-full border border-slate-200 px-4 py-2 font-medium text-ink transition hover:border-brand-500 hover:text-brand-600">
				<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-6.2-7-11.5a7 7 0 1114 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
				View map
			</a>
		</div>
	</div>
</footer>

@include('partials.popups')
@stack('scripts')
</body>
</html>

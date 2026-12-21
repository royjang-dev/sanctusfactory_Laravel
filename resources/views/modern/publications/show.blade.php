@extends('layouts.modern-subpage', ['subTitle' => $subTitle])

@php
	$pair = match (true) {
		in_array($list, ['top-tier', 'domestic-conferences']) => ['top-tier' => 'International', 'domestic-conferences' => 'Domestic'],
		in_array($list, ['international', 'domestic']) => ['international' => 'International', 'domestic' => 'Domestic'],
		in_array($list, ['patents', 'domestic-patents']) => ['patents' => 'International', 'domestic-patents' => 'Domestic'],
		default => [],
	};
	$total = collect($sections)->sum(fn ($s) => collect($s['groups'])->sum(fn ($g) => count($g)));
@endphp

@section('body')
<div class="flex flex-wrap items-center justify-between gap-4">
	@if ($pair)
	<div class="inline-flex rounded-full bg-slate-100 p-1 text-sm font-semibold">
		@foreach ($pair as $key => $label)
		<a href="{{ route('publications.show', $key) }}" class="rounded-full px-4 py-1.5 transition {{ $list === $key ? 'bg-white text-brand-700 shadow-sm' : 'text-slate-500 hover:text-slate-900' }}">{{ $label }}</a>
		@endforeach
	</div>
	@endif
	<p class="text-sm text-slate-500"><span class="font-semibold text-slate-900">{{ $total }}</span> {{ $total === 1 ? 'entry' : 'entries' }}</p>
</div>

@if ($list === 'international')
<div class="mt-6 rounded-2xl border border-slate-200 bg-mist/60 p-4">
	<div class="flex flex-wrap items-center gap-2">
		<span class="mr-1 text-xs font-semibold uppercase tracking-wider text-slate-500">View</span>
		@foreach (['Y' => 'By year', 'J' => 'Journals', 'C' => 'Conferences'] as $key => $label)
		<a href="{{ route('publications.show', ['list' => 'international', 'type' => $key] + ($tag ? ['tag' => $tag] : [])) }}" class="rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ $tab === $key ? 'bg-navy-900 text-white' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:text-slate-900' }}">{{ $label }}</a>
		@endforeach
	</div>
	@if ($filters->isNotEmpty())
	<div class="mt-3 flex flex-wrap items-center gap-2 border-t border-slate-200 pt-3">
		<span class="mr-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Topic</span>
		<a href="{{ route('publications.show', ['list' => 'international', 'type' => $tab]) }}" class="rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ $tag ? 'bg-white text-slate-600 ring-1 ring-slate-200' : 'bg-brand-600 text-white' }}">All</a>
		@foreach ($filters as $filter)
		@php($on = strcasecmp((string) $tag, $filter->label) === 0)
		<a href="{{ route('publications.show', ['list' => 'international', 'type' => $tab, 'tag' => $filter->label]) }}"
		   class="rounded-full px-3.5 py-1.5 text-sm font-semibold transition {{ $on ? 'ring-2 ring-navy-900 ring-offset-1' : 'opacity-70 hover:opacity-100' }}"
		   style="background:{{ $filter->background_color ?: '#e2e8f0' }};color:{{ $filter->text_color ?: '#333' }}">{{ $filter->label }}</a>
		@endforeach
	</div>
	@endif
</div>
@endif

<div class="mt-8 space-y-12">
@foreach ($sections as $section)
	<section>
		@if ($section['heading'] && (count($sections) > 1 || $list === 'international'))
		<h2 class="text-xl font-bold">{{ $section['heading'] }}</h2>
		@endif
		@foreach ($section['groups'] as $year => $items)
			@continue($items->isEmpty())
			@if ($section['byYear'])
			<h3 class="sticky top-20 z-10 -mx-2 mt-8 bg-white/95 px-2 py-2 text-2xl font-bold text-brand-600 backdrop-blur">{{ $year }}</h3>
			@endif
			<ol class="divide-y divide-slate-100">
				@foreach ($items as $entry)
				@php($pub = $entry['pub'])
				@if ($section['simple'])
				<li class="flex gap-4 py-4">
					@if ($entry['prefix'])<span class="w-12 shrink-0 pt-0.5 text-xs font-semibold text-slate-400">{{ $entry['prefix'] }}</span>@endif
					<div class="min-w-0">
						<p class="font-semibold leading-snug text-slate-900">{{ $pub->title }}</p>
						<div class="mt-1 text-sm text-slate-500 [&_b]:font-semibold [&_b]:text-slate-700 [&_font]:!text-inherit">{!! $pub->authors !!}</div>
					</div>
				</li>
				@else
				@include('publications.item', ['pub' => $pub, 'prefix' => $entry['prefix']])
				@endif
				@endforeach
			</ol>
		@endforeach
	</section>
@endforeach
</div>
@endsection

@extends('layouts.modern-subpage', ['sideMenu' => false, 'subTitle' => 'Search'])

@section('body')
<form action="{{ route('search') }}" method="get" class="flex max-w-2xl gap-3" role="search">
	<input type="search" name="keyword" value="{{ $keyword }}" placeholder="Search news, projects, papers, people…" class="w-full rounded-full border border-slate-300 px-5 py-3 text-sm outline-none focus:border-brand-600 focus:ring-4 focus:ring-brand-100">
	<button class="btn-primary shrink-0">Search</button>
</form>

@if ($keyword !== '')
	@php($mark = fn ($text) => preg_replace('/('.preg_quote(e($keyword), '/').')/iu', '<mark class="rounded bg-brand-100 px-0.5 text-brand-700">$1</mark>', e(\Illuminate\Support\Str::squish(html_entity_decode(strip_tags((string) $text))))))
	<p class="mt-8 text-sm text-slate-500">Results for <span class="font-semibold text-slate-900">“{{ $keyword }}”</span></p>
	@forelse ($groups as $group)
	<section class="mt-8">
		<h2 class="flex items-center justify-between border-b border-slate-200 pb-2 text-lg font-bold"><a href="{{ $group['url'] }}" class="hover:text-brand-600">{{ $group['label'] }}</a><span class="text-sm font-normal text-slate-400">{{ count($group['items']) }}</span></h2>
		<ul class="divide-y divide-slate-100">
			@foreach ($group['items'] as $item)
			<li class="py-4">
				<a href="{{ $item['url'] }}" class="group block">
					@if ($item['title'])<p class="font-semibold text-slate-900 group-hover:text-brand-600">{!! $mark($item['title']) !!}</p>@endif
					@php($plain = \Illuminate\Support\Str::squish(html_entity_decode(strip_tags((string) $item['content']))))
					@php($pos = mb_stripos($plain, $keyword))
					@if ($pos !== false)
					<p class="mt-1 text-sm text-slate-600">…{!! $mark(mb_substr($plain, max(0, $pos - 120), 300)) !!}…</p>
					@endif
				</a>
			</li>
			@endforeach
		</ul>
	</section>
	@empty
	<p class="mt-8 rounded-xl bg-mist p-6 text-slate-600">Nothing found. Try a different word.</p>
	@endforelse
@endif
@endsection

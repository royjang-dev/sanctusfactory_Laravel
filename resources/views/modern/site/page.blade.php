{{-- Family pages (people grid from People records) and plain HTML pages (Software, Related Links). --}}
@extends('layouts.modern-subpage')

@section('body')
@if (isset($people) && $people->isNotEmpty())
	@php($groups = $people->groupBy(fn ($p) => $p->group ?: ''))
	<div class="space-y-14">
	@foreach ($groups as $group => $members)
		<section>
			@if ($group !== '')
			<div class="flex items-baseline justify-between gap-4 border-b border-slate-200 pb-3 first:mt-0">
				<h3 class="text-xl font-bold">{{ $group }}</h3>
				<span class="text-sm text-slate-400">{{ $members->count() }}</span>
			</div>
			@endif
			@if ($members->contains(fn ($p) => $p->photo))
			<ul class="mt-6 grid gap-5 md:grid-cols-2">
				@foreach ($members as $person)
				<li class="card flex gap-5 p-5">
					<div class="h-32 w-28 shrink-0 overflow-hidden rounded-xl bg-mist sm:h-36 sm:w-32">
						@if ($person->photo)
						<img src="{{ upload_url($person->photo) }}" alt="{{ $person->name }}" class="h-full w-full object-cover" loading="lazy" onerror="this.onerror=null;this.src='/img/no_img.png'">
						@else
						<span class="flex h-full w-full items-center justify-center text-2xl font-bold text-brand-600">{{ $person->initials() }}</span>
						@endif
					</div>
					<div class="min-w-0 py-1">
						<h3 class="text-lg font-bold leading-snug">
							@if ($person->homepage)<a href="{{ $person->homepage }}" target="_blank" rel="noopener" class="hover:text-brand-600">{{ $person->name }}</a>@else{{ $person->name }}@endif
						</h3>
						@if ($person->note)<span class="chip mt-1.5 bg-brand-50 text-brand-600">{{ $person->note }}</span>@endif
						<dl class="mt-3 space-y-2 text-[13.5px]">
							@if ($person->email)<div><dt class="text-xs font-semibold text-slate-400">Email</dt><dd><a href="mailto:{{ $person->email }}" class="break-all text-slate-600 hover:text-brand-600">{{ $person->email }}</a></dd></div>@endif
							@if ($person->research_interest)<div><dt class="text-xs font-semibold text-slate-400">Research Interest</dt><dd class="text-slate-600">{{ $person->research_interest }}</dd></div>@endif
						</dl>
						@if ($person->homepage)<a href="{{ $person->homepage }}" target="_blank" rel="noopener" class="link-arrow mt-3 text-[13px]">Homepage <span aria-hidden="true">→</span></a>@endif
					</div>
				</li>
				@endforeach
			</ul>
			@else
			<ul class="mt-2 divide-y divide-slate-100">
				@foreach ($members as $person)
				<li class="grid gap-1 py-4 sm:grid-cols-[minmax(0,14rem)_minmax(0,1fr)] sm:gap-6">
					<div>
						<p class="font-semibold text-slate-900">{{ $person->name }}</p>
						@if ($person->note)<p class="text-xs font-medium text-slate-500">{{ $person->note }}</p>@endif
					</div>
					<div class="text-sm leading-relaxed">
						@if ($person->thesis)<p class="text-slate-700"><span class="font-medium text-slate-400">Thesis · </span>{{ $person->thesis }}</p>@endif
						@if ($person->affiliation)<p class="text-slate-500"><span class="font-medium text-slate-400">{{ $person->status === 'visiting' ? 'From · ' : 'Now · ' }}</span>{{ $person->affiliation }}</p>@endif
						@if ($person->email)<a href="mailto:{{ $person->email }}" class="text-slate-500 hover:text-brand-600">{{ $person->email }}</a>@endif
					</div>
				</li>
				@endforeach
			</ul>
			@endif
		</section>
	@endforeach
	</div>
@elseif (! empty($software))
	{{-- Software page: cards built from the old HTML (see SoftwareHtmlParser). --}}
	<ul class="grid gap-6 lg:grid-cols-2">
		@foreach ($software as $item)
		<li class="card flex flex-col overflow-hidden sm:flex-row">
			<div class="relative aspect-[4/3] shrink-0 border-b border-slate-100 sm:aspect-auto sm:w-56 sm:border-b-0 sm:border-r">
				@include('partials.modern.thumb', ['url' => $item['image'], 'alt' => $item['title']])
			</div>
			<div class="flex flex-1 flex-col p-5">
				@if ($item['venue'])<p class="text-xs font-semibold uppercase tracking-wider text-brand-600">{{ $item['venue'] }}</p>@endif
				<h3 class="mt-1.5 font-semibold leading-snug text-slate-900">{{ $item['title'] }}</h3>
				@if ($item['authors'])<p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['authors'] }}</p>@endif
				@if ($item['links'])
				<p class="mt-auto flex flex-wrap gap-2 pt-4">
					@foreach ($item['links'] as $link)
					<a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold text-slate-700 transition hover:border-brand-600 hover:bg-brand-600 hover:text-white">
						@if ($link['label'] === 'Code')<svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .5a12 12 0 0 0-3.8 23.4c.6.1.8-.3.8-.6v-2.2c-3.3.7-4-1.4-4-1.4-.6-1.4-1.4-1.8-1.4-1.8-1-.7.1-.7.1-.7 1.2.1 1.8 1.2 1.8 1.2 1 1.8 2.8 1.3 3.5 1 .1-.8.4-1.3.7-1.6-2.7-.3-5.5-1.3-5.5-6 0-1.2.5-2.3 1.2-3.1-.1-.4-.5-1.6.1-3.2 0 0 1-.3 3.3 1.2a11.5 11.5 0 0 1 6 0C17.3 4.7 18.3 5 18.3 5c.6 1.6.2 2.8.1 3.2.8.8 1.2 1.9 1.2 3.1 0 4.6-2.8 5.6-5.5 5.9.4.4.8 1.1.8 2.2v3.3c0 .3.2.7.8.6A12 12 0 0 0 12 .5z"/></svg>@endif
						{{ $link['label'] }}
					</a>
					@endforeach
				</p>
				@endif
			</div>
		</li>
		@endforeach
	</ul>
@else
	<div class="rich">{!! $html !!}</div>
@endif
@endsection

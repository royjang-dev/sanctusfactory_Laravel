{{-- Family pages (people grid from People records) and plain HTML pages (Software, Related Links). --}}
@extends('layouts.modern-subpage')

@section('body')
@if (isset($people) && $people->isNotEmpty())
	@php($groups = $people->groupBy(fn ($p) => $p->group ?: ''))
	<div class="space-y-14">
	@foreach ($groups as $group => $members)
		<section>
			@if ($group !== '')
			<div class="flex items-baseline justify-between gap-4 border-b border-slate-200 pb-3">
				<h2 class="text-xl font-bold">{{ $group }}</h2>
				<span class="text-sm text-slate-400">{{ $members->count() }}</span>
			</div>
			@endif
			@if ($members->contains(fn ($p) => $p->photo))
			<ul class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
				@foreach ($members as $person)
				<li class="card flex gap-4 p-5">
					@if ($person->photo)
					<img src="{{ upload_url($person->photo) }}" alt="{{ $person->name }}" class="h-20 w-20 shrink-0 rounded-full object-cover ring-4 ring-mist" loading="lazy" onerror="this.onerror=null;this.src='/img/no_img.png'">
					@else
					<span class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-navy-800 text-lg font-semibold text-white">{{ $person->initials() }}</span>
					@endif
					<div class="min-w-0">
						<h3 class="font-semibold leading-snug">
							@if ($person->homepage)<a href="{{ $person->homepage }}" target="_blank" rel="noopener" class="hover:text-brand-600">{{ $person->name }}</a>@else{{ $person->name }}@endif
						</h3>
						@if ($person->note)<p class="mt-0.5 text-xs font-semibold text-brand-600">{{ $person->note }}</p>@endif
						@if ($person->research_interest)<p class="mt-2 text-sm leading-snug text-slate-600">{{ $person->research_interest }}</p>@endif
						@if ($person->email)<a href="mailto:{{ $person->email }}" class="mt-2 block truncate text-xs text-slate-400 hover:text-brand-600">{{ $person->email }}</a>@endif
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
@else
	<div class="rich">{!! $html !!}</div>
@endif
@endsection

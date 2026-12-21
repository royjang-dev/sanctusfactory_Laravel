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
@else
	<div class="rich">{!! $html !!}</div>
@endif
@endsection

@extends('layouts.modern-subpage', ['lead' => 'We combine machine learning theory with signal processing to understand image, video, language, speech and audio, and to build agents that act in the physical world.'])

@section('body')
<div class="space-y-8">
	@foreach ($areas as $area)
	<section id="area-{{ $area->id }}" class="card grid overflow-hidden md:grid-cols-[280px_minmax(0,1fr)]">
		<div class="aspect-[16/10] bg-mist md:aspect-auto">
			<img src="{{ upload_url($area->thumbnail) }}" alt="" class="h-full w-full object-cover" loading="lazy" onerror="this.onerror=null;this.src='/img/no_img.png'">
		</div>
		<div class="p-6 lg:p-8">
			<h2 class="text-2xl font-bold">{{ $area->title }}</h2>
			<ul class="mt-4 flex flex-wrap gap-2">
				@foreach ($area->topics->sortByDesc('sort_order') as $topic)
				<li>
					@if ($topic->content)
					<a href="{{ route('research.topic', $topic) }}" class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-3 py-1.5 text-sm font-medium text-brand-700 transition hover:bg-brand-600 hover:text-white">{{ $topic->title }} <span aria-hidden="true">→</span></a>
					@else
					<span class="inline-flex rounded-full bg-slate-100 px-3 py-1.5 text-sm text-slate-600">{{ $topic->title }}</span>
					@endif
				</li>
				@endforeach
			</ul>
		</div>
	</section>
	@endforeach
</div>
@endsection

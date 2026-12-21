@extends('layouts.modern-subpage', ['nav' => 'family.professor', 'subTitle' => 'Biosketch', 'sideMenu' => false])

@section('body')
@if ($intro)
<div class="grid gap-10 md:grid-cols-[260px_minmax(0,1fr)]">
	<img src="{{ upload_url($intro->image) }}" alt="Professor Chang D. Yoo" class="aspect-square w-full rounded-2xl object-cover shadow-lg" onerror="this.onerror=null;this.src='/img/no_img.png'">
	<div class="rich">{!! $intro->content !!}</div>
</div>
@endif

@if ($sketches->isNotEmpty())
<h2 class="section-title mt-16">Biosketch</h2>
<div class="mt-8 space-y-6">
	@foreach ($sketches as $sketch)
	<article class="card grid gap-6 p-6 md:grid-cols-[180px_minmax(0,1fr)]">
		<figure>
			<img src="{{ upload_url($sketch->image) }}" alt="" class="w-full rounded-lg object-cover" loading="lazy" onerror="this.onerror=null;this.src='/img/no_img.png'">
			@if ($sketch->title)<figcaption class="mt-2 text-sm font-semibold text-slate-900">{{ $sketch->title }}</figcaption>@endif
		</figure>
		<div class="rich">{!! $sketch->content !!}</div>
	</article>
	@endforeach
</div>
@endif

@if ($gallery->isNotEmpty())
<h2 class="section-title mt-16">Gallery</h2>
<ul class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">
	@foreach ($gallery as $g)
	<li>
		<img src="{{ upload_url($g->image) }}" alt="" class="aspect-[4/3] w-full rounded-xl object-cover" loading="lazy" onerror="this.onerror=null;this.src='/img/no_img.png'">
		@if ($g->title)<p class="mt-2 text-sm text-slate-600">{{ $g->title }}</p>@endif
	</li>
	@endforeach
</ul>
@endif
@endsection

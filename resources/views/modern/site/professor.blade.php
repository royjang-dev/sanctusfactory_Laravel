@extends('layouts.modern-subpage')

@section('body')
@php($cv = setting('professor_cv', []))
@php($cvUrl = ! empty($cv['file']) ? upload_url(str_contains($cv['file'], '/') ? $cv['file'] : 'professor/'.$cv['file']) : ($cv['url'] ?? null))
<div class="grid gap-10 md:grid-cols-[260px_minmax(0,1fr)]">
	<div>
		<img src="{{ upload_url(setting('professor_images')['theme1'] ?? null) }}" alt="Professor Chang D. Yoo" class="aspect-square w-full rounded-2xl object-cover shadow-lg" onerror="this.onerror=null;this.src='/img/no_img.png'">
		<div class="mt-5 flex flex-wrap gap-2">
			<a href="{{ route('family.bio') }}" class="btn-primary">Biosketch</a>
			@if ($cvUrl)<a href="{{ $cvUrl }}" target="_blank" rel="noopener" class="btn-ghost">CV</a>@endif
		</div>
	</div>
	<div>
		<p class="eyebrow">Principal Investigator</p>
		<h2 class="mt-2 text-3xl font-bold">Chang D. Yoo <span class="text-xl font-medium text-slate-400">유창동</span></h2>
		<div class="rich mt-4">{!! $html !!}</div>
	</div>
</div>
@endsection

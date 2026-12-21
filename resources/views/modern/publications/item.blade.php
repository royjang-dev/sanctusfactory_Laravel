@php($pdf = $pub->pdf_url ?: upload_url($pub->pdf_file))
@php($links = array_filter(['PDF' => $pdf, 'Code' => $pub->github_url, 'Project' => $pub->project_url, 'OpenReview' => $pub->openreview_url, 'Video' => $pub->youtube_url, 'Slides' => $pub->slides_url, 'Dataset' => $pub->dataset_url]))
<li class="flex gap-4 py-5">
	@if ($prefix ?? null)<span class="w-12 shrink-0 pt-1 text-xs font-semibold text-slate-400">{{ $prefix }}</span>@endif
	<div class="min-w-0">
		<div class="flex flex-wrap items-center gap-1.5">
			@if ($venue = $pub->venueShort())<span class="chip bg-navy-900 text-white">{{ $venue }}</span>@endif
			@foreach ($pub->tags as $tag)
			<span class="chip" style="background:{{ $tag->background_color ?: '#eef2f7' }};color:{{ $tag->text_color ?: '#334155' }}">{{ $tag->label }}</span>
			@endforeach
		</div>
		<h3 class="mt-2 font-semibold leading-snug text-slate-900">
			@if ($url = $pub->primaryUrl())<a href="{{ $url }}" target="_blank" rel="noopener" class="hover:text-brand-600">{{ $pub->title }}</a>@else{{ $pub->title }}@endif
		</h3>
		<p class="mt-1 text-sm text-slate-600">{{ $pub->authorsText() }}</p>
		@if ($pub->venueText())<p class="mt-0.5 text-sm italic text-slate-400">{{ $pub->venueText() }}</p>@endif
		@if ($links)
		<div class="mt-3 flex flex-wrap gap-1.5">
			@foreach ($links as $label => $url)
			<a href="{{ $url }}" target="_blank" rel="noopener" class="rounded-md border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600 transition hover:border-brand-600 hover:text-brand-600">{{ $label }}</a>
			@endforeach
		</div>
		@endif
	</div>
</li>

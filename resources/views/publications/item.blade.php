{{-- One publication with tag chips and link buttons (old publications_01.php item). --}}
@php($pdf = $pub->pdf_url ?: upload_url($pub->pdf_file))
<li class="pub-item">
	<div class="pub-header">
		<h5>@if ($prefix ?? null)[{{ $prefix }}]@endif {{ $pub->title }}</h5>
		@if ($pub->tags->isNotEmpty())
		<div class="tag-wrapper">
			@foreach ($pub->tags as $tag)
			<div class="tag{{ min($loop->iteration, 3) }}" style="background:{{ $tag->background_color }};color:{{ $tag->text_color }};">{{ $tag->label }}</div>
			@endforeach
		</div>
		@endif
	</div>
	{!! $pub->authors !!}
	@if ($pdf || $pub->github_url || $pub->youtube_url || $pub->slides_url || $pub->openreview_url || $pub->project_url || $pub->dataset_url)
	<div class="down_btn_box">
		@foreach (['PDF' => $pdf, 'GITHUB' => $pub->github_url, 'YOUTUBE' => $pub->youtube_url, 'SLIDE' => $pub->slides_url, 'OPENREVIEW' => $pub->openreview_url, 'PROJECT' => $pub->project_url, 'DataSet' => $pub->dataset_url] as $label => $url)
			@if ($url)
			<button class="down_btn" type="button" onclick="window.open(@js($url))">{{ $label }}</button>
			@endif
		@endforeach
	</div>
	@endif
</li>

{{-- Port of theme/cosmetic/shop/family.php --}}
@extends('layouts.subpage')

@section('body')
<div class="fl_right"><h2 class="sub_title">{{ $subTitle }}</h2>
	<div>
		<img src="{{ upload_url(setting('professor_images')['theme1'] ?? null) }}" width="350" height="350" title="" alt="">
	</div>
	<div class="box right">
		<h4><br></h4><h4>Chang D. Yoo (유창동)</h4>
		<div class="text_link">
			<a href="{{ route('family.bio') }}" target="_blank" rel="noreferrer noopener">Bio Page</a>
			@php($cv = setting('professor_cv', []))
			@if (! empty($cv['file']))
				<a href="{{ upload_url(str_contains($cv['file'], '/') ? $cv['file'] : 'professor/'.$cv['file']) }}" target="_blank" rel="nofollow noreferrer noopener">CV</a>
			@elseif (! empty($cv['url']))
				<a href="{{ $cv['url'] }}" target="_blank" rel="nofollow noreferrer noopener">CV</a>
			@else
				<a>CV</a>
			@endif
		</div>
		{!! $html !!}
	</div>
</div>
@endsection

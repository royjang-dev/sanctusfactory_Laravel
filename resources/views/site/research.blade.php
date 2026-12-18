{{-- Port of theme/cosmetic/shop/research.php --}}
@extends('layouts.subpage')

@section('body')
<div class="fl_right"><h2 class="sub_title"></h2>
	@foreach ($areas as $area)
	<div class="text_wrap">
		<div class="box img">
			<img src="{{ upload_url($area->thumbnail) }}" height="140" title="{{ $area->title }}" alt="{{ $area->title }}"><br style="clear:both;"><br></div>
		<div class="box txt">
			<h3>{{ $area->title }}</h3>
			<ul>
				@foreach ($area->topics->sortByDesc('sort_order') as $topic)
				<li>@if ($topic->content)<a href="{{ route('research.topic', $topic) }}">{{ $topic->title }}</a>@else{{ $topic->title }}@endif </li>
				@endforeach
			</ul>
		</div>
	</div>
	@endforeach
</div>
@endsection

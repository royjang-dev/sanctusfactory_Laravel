{{-- Port of theme/cosmetic/shop/research_detail.php --}}
@extends('layouts.site')

@section('content')
<div id="sub_page">
	<div class="content">
		<div class="sub_cont">
			<h2 class="sub_title">{{ $topic->area?->title }}</h2>
			{!! $topic->content !!}
		</div>
	</div>
</div>
@endsection

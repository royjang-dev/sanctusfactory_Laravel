{{-- Port of theme/cosmetic/shop/lectures.php --}}
@extends('layouts.site')

@section('content')
<div id="sub_page">
	<div class="sub_bg">
		<div>
			<h2>{{ $title }}</h2>
			<span>Home - {{ $title }}</span>
		</div>
	</div>
	<div class="content">
		{!! $html !!}
	</div>
</div>
@endsection

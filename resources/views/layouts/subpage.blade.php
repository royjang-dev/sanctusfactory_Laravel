{{-- The common "sub_page" shell: banner with title, left menu, right content. --}}
@extends('layouts.site')

@section('content')
<div id="sub_page">
	@unless ($hideBanner ?? false)
	<div class="sub_bg">
		<div>
			<h2>{{ $title }}</h2>
			<span>{{ $title }} - {{ $subTitle ?? '' }}</span>
		</div>
	</div>
	@endunless
	<div class="content @yield('content_class')">
		@yield('top_menu')
		<div class="sub_cont">
			@hasSection('no_left_menu')
				@yield('body')
			@else
			<div class="float_box">
				<div class="fl_left">
					@include('partials.left-menu')
				</div>
				@yield('body')
			</div>
			@endif
		</div>
	</div>
</div>
@endsection

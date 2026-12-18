{{-- Sub page whose body is an HTML page from the admin (old get_uaim_content()). --}}
@extends('layouts.subpage')

@if ($noLeftMenu ?? false)
@section('no_left_menu', '1')
@endif

@section('body')
	@if ($wrap ?? true)
	<div class="fl_right">
		@if ($subTitle ?? false)<h2 class="sub_title">{{ $subTitle }}</h2>@endif
		{!! $html !!}
	</div>
	@else
		{!! $html !!}
	@endif
@endsection

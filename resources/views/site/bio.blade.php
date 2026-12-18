{{-- Port of theme/cosmetic/shop/family2.php (Biosketch page) --}}
@extends('layouts.site')

@section('content')
<div id="sub_page">
	<div class="content">
		<div class="sub_cont">
			<div class="biosketch professor_info info mb50">
				@if ($intro)
				<div class="box left">
					<img src="{{ upload_url($intro->image) }}" alt="Professor_img" onerror="this.src='/img/no_img.png'"/>
				</div>
				{!! $intro->content !!}
				@endif
			</div>
			<h2 class="sub_title">Biosketch</h2>
			@foreach ($sketches as $sketch)
			<div class="bio_text_box">
				<p class="box img_area"><img src="{{ upload_url($sketch->image) }}" alt="" onerror="this.src='/img/no_img.png'"/>{{ $sketch->title }}</p>
				{!! $sketch->content !!}
			</div>
			@endforeach
			<div class="bio_gallery">
				<ul>
					@foreach ($gallery as $g)
					<li><p class="box img_area"><img src="{{ upload_url($g->image) }}" alt="" onerror="this.src='/img/no_img.png'"/><br/>{{ $g->title }}</p></li>
					@endforeach
				</ul>
			</div>
		</div>
	</div>
</div>
@endsection

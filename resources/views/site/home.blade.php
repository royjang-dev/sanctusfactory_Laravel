{{-- Port of u-aim/theme/cosmetic/shop/index2.php --}}
@extends('layouts.site', ['isHome' => true, 'showPopups' => true])

@push('head')
{{-- Self-hosted copies of the libraries the old page pulled from cdnjs. --}}
<script src="/dist/jquery/jquery-3.4.1.min.js"></script>
<script src="/dist/jquery/slick.min.js"></script>
<link rel="stylesheet" href="/dist/slick/slick.css">
<link rel="stylesheet" href="/dist/slick/slick-theme.css">
@endpush

@section('content')
<div id="main_visual_box" class="section">
	<div id="slider_div02" class="main_visual theme02">
		@foreach ($banners as $banner)
		<div class="visual_01 size" style="background: url('{{ upload_url($banner->image) }}')no-repeat;background-size: cover;">
			<div class="main_text">
				<div class="tit">
					<p><span>{{ $banner->caption1 }}</span></p>
					<p class="margin_t"><span>{{ $banner->caption2 }}</span></p>
				</div>
				<p class="text">{{ $banner->caption3 }}<br/>{{ $banner->caption4 }}<br/>{{ $banner->caption5 }}</p>
			</div>
		</div>
		@endforeach
	</div>
</div>

@if ($intro)
<div id="section01" class="section bg_color">
	<div class="content flex cont conp">
		<div class="box img_area">
			<img class="ob_img" src="{{ upload_url($intro->image) }}" alt="content"/>
		</div>
		<div class="box text_area">
			<span>{{ $intro->title }}</span>
			<h2>@if ($intro->subtitle1){{ $intro->subtitle1 }}<br/>@endif
				@if ($intro->subtitle2){{ $intro->subtitle2 }}<br/>@endif
				@if ($intro->subtitle3){{ $intro->subtitle3 }}@endif</h2>
			<p>{!! nl2br(e($intro->content)) !!}</p>
			<a href="{{ \App\Support\LegacyUrl::link($intro->link) }}" class="more_btn">VIEW MORE →</a>
		</div>
	</div>
</div>
@endif

@if ($features->isNotEmpty())
<div id="section06" class="">
	<div class="content cont">
		<div class="box_text_area">
			<ul class="img_flex2">
				@foreach ($features as $f)
				<li class="item2"><a href="{{ \App\Support\LegacyUrl::link($f->link) }}">
				<div class="list_item">
					<div class="img_area">
						<img class="ob_img" src="{{ upload_url($f->image) }}" alt="content" title="">
					</div>
					<div class="text_area">
						<h4>{{ $f->title }}</h4>
						<p style="margin-bottom:10px;">{{ $f->content }}</p>
						<span>View More →</span>
					</div>
				</div>
				</a>
				</li>
				@endforeach
			</ul>
		</div>
	</div>
</div>
@endif

<div id="section06" class="">
	<div class="content cont conp">
		<h2 class="tit" onclick="location.href='{{ route('boards.show', 'media') }}';">News</h2>
		<div class="box_text_area">
			<ul class="masonry img_flex">
				@foreach ($news as $post)
				<li class="item"><a href="{{ route('boards.post', [$post->board, $post]) }}">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="{{ $post->thumbnailUrl() }}" alt="content"/>
						</div>
						<div class="text_area">
							<h4 class="text_length_h">{{ $post->title }}</h4>
							<p class="text_length">{{ \Illuminate\Support\Str::limit(strip_tags((string) $post->content), 48, '...') }}</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				@endforeach
				@foreach ($papers as $post)
				<li class="item"><a href="{{ route('boards.post', [$post->board, $post]) }}">
					<div class="list_item">
						<div class="img_area">
							<img class="ob_img" src="{{ $post->thumbnailUrl() }}" alt="content"/>
						</div>
						<div class="text_area">
							<h4 class="text_length_h">{{ $post->title }}</h4>
							<p class="text_length">{!! $post->content !!}</p>
							<span>Link →</span>
						</div>
					</div></a>
				</li>
				@endforeach
			</ul>
		</div>
	</div>
</div>

<div id="section03" class="section">
	<div class="content cont conp">
		<h2 class="tit">Research Centers under U-AIM</h2>
		<div class="box_text_area">
			<ul class="img_flex">
			@foreach ($centers as $center)
				<li>
					<a href="{{ $center->link }}" target="_blank">
						<div class="img_area">
							<img class="ob_img_cov" src="{{ upload_url($center->image) }}" onerror="this.src='/img/no_img.png';" alt="content"/>
						</div>
						<h4>{{ $center->title }}</h4>
					</a>
				</li>
			@endforeach
			</ul>
		</div>
	</div>
</div>

@if ($summary)
<div id="section01" class="section bg_color">
	<div class="content cont conp">
		<div class="box text_area">
			<h2>{{ $summary->title }}</h2>
			@foreach (['subtitle1', 'subtitle2', 'subtitle3'] as $f)
				@if ($summary->$f)<p>{{ $summary->$f }}</p>@endif
			@endforeach
			<a href="{{ \App\Support\LegacyUrl::link($summary->link) }}" class="more_btn">VIEW MORE →</a>
		</div>
	</div>
</div>
@endif

<div id="section05" class="section theme01 bg_black">
	<div class="content cont conp">
		<ul class="uaim_menu_map">
			<li><a href="{{ route('family.professor') }}">Family</a>
				<ul class="uaim_sub_menu">
					<li><a href="{{ route('family.professor') }}">Professor</a></li>
					<li><a href="{{ route('family.page', 'research-associate-professor') }}">Research Associate Professor</a></li>
					<li><a href="{{ route('family.page', 'members') }}">Members</a></li>
					<li><a href="{{ route('family.page', 'visiting-students') }}">Visiting Students</a></li>
					<li><a href="{{ route('family.page', 'alumni') }}">Alumni</a></li>
					<li><a href="{{ route('boards.show', 'activity') }}">Activity</a></li>
				</ul>
			</li>
			<li><a href="{{ route('research.index') }}">Research</a>
				<ul class="uaim_sub_menu">
					<li><a href="{{ route('research.index') }}">Research Areas</a></li>
					<li><a href="{{ route('boards.show', 'project') }}">Projects</a></li>
					<li><a href="{{ route('boards.show', 'demovideo') }}">Demo Videos</a></li>
					<li><a href="{{ route('research.page', 'related-links') }}">Related Links</a></li>
					<li><a href="{{ route('research.page', 'software') }}">Software</a></li>
				</ul>
			</li>
			<li><a href="{{ route('publications.show', 'top-tier') }}">Publications</a>
				<ul class="uaim_sub_menu">
					<li><a href="{{ route('publications.show', 'top-tier') }}">International Conferences</a></li>
					<li><a href="{{ route('publications.show', 'domestic-conferences') }}">Domestic Conferences</a></li>
					<li><a href="{{ route('publications.show', 'international') }}">International Journals</a></li>
					<li><a href="{{ route('publications.show', 'domestic') }}">Domestic Journals</a></li>
					<li><a href="{{ route('publications.show', 'patents') }}">International Patents</a></li>
					<li><a href="{{ route('publications.show', 'domestic-patents') }}">Domestic Patents</a></li>
					<li><a href="{{ route('publications.show', 'book-chapters') }}">Book Chapters</a></li>
					<li><a href="{{ route('publications.show', 'softwares') }}">Softwares</a></li>
				</ul>
			</li>
			<li><a href="{{ route('boards.show', 'media') }}">Media</a></li>
			<li><a href="{{ route('lectures') }}">Lectures</a></li>
			<li><a href="https://slsp.kaist.ac.kr/wiki/" target="_blank">Intranet</a></li>
		</ul>
	</div>
</div>
@endsection

@push('scripts')
<script src="/js/masonry.pkgd.js"></script>
@endpush

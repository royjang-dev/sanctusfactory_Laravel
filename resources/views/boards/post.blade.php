{{-- Port of skin/board/uaim_media/view.skin.php (all U-AIM view skins share this layout) --}}
@extends('layouts.site')

@push('head')
<link rel="stylesheet" href="/skin/board/{{ $skin }}/style.css">
@endpush

@section('content')
<div id="sub_page">
<div class="sub_bg">
	<div>
		<h2>{{ $title }}</h2>
		<span>{{ $title }} - {{ $subTitle }}</span>
	</div>
</div>
<div class="content sub_cont">
	<article id="bo_v">
	<header>
		<h2 id="bo_v_title">
			@if ($post->category)<span class="bo_v_cate">{{ $post->category }}</span>@endif
			<span class="bo_v_tit">{{ \Illuminate\Support\Str::limit($post->title, 70) }}</span>
		</h2>
	</header>
	<section id="bo_v_info">
		<h2>페이지 정보</h2>
		<div class="profile_info">
			<div class="profile_info_ct clear_after">
				<p class="name"><span class="title">작성자 : </span> <span class="content">{{ $post->author_name ?: $post->user?->name }}</span></p>
				<p class="date"><span class="title">등록일 : </span> <span class="content if_date">{{ $post->published_at?->format('Y.m.d') }}</span></p>
				<p class="hit"><span class="title">조회수 : </span> <span class="content"> {{ number_format($post->views) }}</span></p>
				@foreach ($files as $file)
				<p class="content_file">
					<span class="title attach">첨부파일 : </span>
					<a href="{{ route('boards.download', [$board, $post, $file]) }}" class="view_file_download">{{ $file->original_name }}</a>
					<span class="down_text"><a href="{{ route('boards.download', [$board, $post, $file]) }}" class="view_file_download">내려받기</a></span>
				</p>
				@endforeach
			</div>
		</div>
	</section>
	<section id="bo_v_atc">
		<h2 id="bo_v_atc_title">본문</h2>
		@if ($images->isNotEmpty())
		<div id="bo_v_img">
			@foreach ($images as $img)
			<a href="{{ $img->url() }}" target="_blank" class="view_image"><img src="{{ $img->url() }}" alt="{{ $img->original_name }}"></a>
			@endforeach
		</div>
		@endif
		@if ($videoId = $post->youtubeId())
		<div style="position:relative;padding-top:56.25%;margin-bottom:20px"><iframe src="https://www.youtube-nocookie.com/embed/{{ $videoId }}" title="{{ $post->title }}" style="position:absolute;inset:0;width:100%;height:100%;border:0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
		@endif
		@unless ($videoId && trim(strip_tags((string) $post->content)) === $videoId)
		<div id="bo_v_con">{!! $post->content !!}</div>
		@endunless
	</section>
	@if ($post->link1 || $post->link2)
	<section id="bo_v_link">
		<h2>관련링크</h2>
		<ul>
			@foreach (array_filter([$post->link1, $post->link2]) as $link)
			<li><i class="fa fa-link" aria-hidden="true"></i> <a href="{{ $link }}" target="_blank"><strong>{{ \Illuminate\Support\Str::limit($link, 70) }}</strong></a></li>
			@endforeach
		</ul>
	</section>
	@endif
	<ul class="bo_v_nb">
		@if ($prev)<li class="btn_prv"><span class="nb_tit"><i class="fa fa-chevron-up" aria-hidden="true"></i> 이전글</span><a href="{{ route('boards.post', [$board, $prev]) }}">{{ $prev->title }}</a></li>@endif
		@if ($next)<li class="btn_next"><span class="nb_tit"><i class="fa fa-chevron-down" aria-hidden="true"></i> 다음글</span><a href="{{ route('boards.post', [$board, $next]) }}">{{ $next->title }}</a></li>@endif
	</ul>
	<div id="bo_v_bot">
		<ul class="bo_v_com">
			<li><a href="{{ route('boards.show', $board) }}" class="btn_b01 btn uaim_btn">목록</a></li>
			@if (auth()->user()?->isAdmin())
			<li><a href="/admin/posts?tableFilters[board_id][value]={{ $board->id }}&tableSearch={{ urlencode($post->title) }}" class="btn_b01 btn uaim_btn">수정</a></li>
			@endif
		</ul>
	</div>
	</article>
</div>
</div>
@endsection

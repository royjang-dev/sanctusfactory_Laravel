{{-- Port of skin/board/uaim_{papers,media,gallery,youtube,basic}/list.skin.php --}}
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
	@if (in_array($skin, ['uaim_papers', 'uaim_media', 'uaim_youtube']))<h2 class="sub_title">{{ $heading }}</h2>@endif
	<div class="float_box">
	<div class="fl_left">
		@include('partials.left-menu')
	</div>
	<div class="fl_right">
	@unless (in_array($skin, ['uaim_papers', 'uaim_media', 'uaim_youtube']))<h2 class="sub_title">{{ $heading }}</h2>@endunless

	@if ($skin === 'uaim_basic' || $skin === 'publications1')
	<div class="tbl_head01 tbl_wrap">
		<table>
		<caption>{{ $board->name }} 목록</caption>
		<thead>
		<tr>
			<th scope="col" class="list_title">제목</th>
			<th scope="col" class="list_date">시작일 - 종료일</th>
		</tr>
		</thead>
		<tbody>
		@forelse ($posts as $post)
		<tr class="{{ $post->is_notice ? 'bo_notice' : '' }} {{ $loop->index % 2 === 0 ? 'even' : '' }}">
			<td class="td_subject">
				<div class="bo_tit">{{ $post->title }}</div>
			</td>
			<td class="td_datetime" rowspan='2'>{{ $post->extra['wr_1'] ?? '' }}&nbsp;~&nbsp;{{ $post->extra['wr_2'] ?? '' }}</td>
		</tr>
		<tr>
			<td>{!! $post->content !!}</td>
		</tr>
		@empty
		<tr><td colspan="2" class="empty_table">게시물이 없습니다.</td></tr>
		@endforelse
		</tbody>
		</table>
	</div>
	@else
	<ul id="gall_ul" class="gall_row">
		@forelse ($posts as $post)
		<li class="gall_li col-gn-{{ $columns }}">
			<div class="gall_box">
				<div class="gall_con">
					<div class="gall_img">
						<a href="{{ route('boards.post', [$board, $post]) }}">
						@if ($post->is_notice)
							<span class="is_notice">공지</span>
						@elseif ($thumb = $post->thumbnailUrl(false))
							<img src="{{ $thumb }}" alt="{{ $post->title }}">
						@else
							<span class="no_image">no image</span>
						@endif
						</a>
					</div>
					<div class="gall_text_href">
						@unless ($skin === 'uaim_youtube')
						<span class="wr_date">{{ $post->published_at?->format('Y.m.d') }}</span>
						@endunless
						<a href="{{ route('boards.post', [$board, $post]) }}" class="bo_tit">{{ $post->title }}</a>
					</div>
				</div>
			</div>
		</li>
		@empty
		<li class="empty_list">게시물이 없습니다.</li>
		@endforelse
	</ul>
	@endif

	@if (auth()->user()?->isAdmin())
	<ul class="btn_bo_user">
		<li><a href="/admin/posts?tableFilters[board_id][value]={{ $board->id }}" class="uaim_btn" title="관리자"><i class="fa fa-cog fa-fw"></i>관리자</a></li>
	</ul>
	@endif

	{{ $posts->links('pagination.gnuboard') }}
	</div>
	</div>
</div>
</div>
@endsection

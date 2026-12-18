{{-- Port of theme/cosmetic/shop/search.php --}}
@extends('layouts.site')

@section('content')
<div id="sub_page">
	<div class="content">
		<div class="sub_cont">
			<h2 class="result_keyword"><span>{{ $keyword }}</span>에 대한 검색결과입니다.</h2>
			<div class="search_result">
				@php($mark = fn ($text) => str_replace(e($keyword), '<span>'.e($keyword).'</span>', e(strip_tags((string) $text))))
				@foreach ($groups as $group)
				<dl>
					<a href="{{ $group['url'] }}"><dt>{{ $group['label'] }}</dt></a>
					@foreach ($group['items'] as $item)
					<dd><a href="{{ $item['url'] }}">
						@if (mb_stripos((string) $item['title'], $keyword) !== false){!! $mark($item['title']) !!}<br>@endif
						@if (mb_stripos(strip_tags((string) $item['content']), $keyword) !== false){!! $mark(\Illuminate\Support\Str::limit(strip_tags((string) $item['content']), 300)) !!}<br>@endif
					</a></dd>
					@endforeach
				</dl>
				@endforeach
				@if (empty($groups))
				<p>검색 결과가 없습니다.</p>
				@endif
			</div>
		</div>
	</div>
</div>
@endsection

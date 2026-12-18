{{-- Port of theme/cosmetic/shop/publications*.php --}}
@extends('layouts.subpage')

@push('head')
<style>
ol { list-style: none; }
::marker { display:none; }
.pub-header h5 { font-size: {{ (int) ($style['title_font_size'] ?? 16) ?: 16 }}px !important; display: inline-block; margin: 0; }
.pub-header { margin-bottom: {{ (int) ($style['title_author_gap'] ?? 10) }}px !important; display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
.pub-header .tag-wrapper { display: inline-flex; align-items: center; gap: 6px; }
.pub-item { font-size: {{ (int) ($style['author_font_size'] ?? 14) ?: 14 }}px !important; }
.tag_filter_zone { margin: 15px 0 25px 0; padding: 12px 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
.btn_tag_filter { display: inline-block; padding: 5px 12px; font-size: 12px; font-weight: 600; border-radius: 20px; cursor: pointer; border: 2px solid transparent; transition: all 0.2s ease; user-select: none; opacity: 0.55; text-decoration: none; }
.btn_tag_filter:hover { opacity: 1; }
.btn_tag_filter.active { opacity: 1 !important; border-color: #1e3a8a !important; box-shadow: 0 2px 6px rgba(0,0,0,0.15); transform: translateY(-1px); }
.btn_tag_all { background: #e2e8f0; color: #333333; opacity: 1; }
.btn_tag_all.active { background: #2563eb !important; color: #ffffff !important; border-color: transparent !important; }
</style>
@endpush

@section('top_menu')
<div class="top_menu">
	@if (in_array($list, ['top-tier', 'domestic-conferences']))
	<ul>
		<li @if ($list === 'top-tier') class="on" @endif><a href="{{ route('publications.show', 'top-tier') }}">International</a></li>
		<li @if ($list === 'domestic-conferences') class="on" @endif><a href="{{ route('publications.show', 'domestic-conferences') }}">Domestic</a></li>
	</ul>
	@elseif (in_array($list, ['international', 'domestic']))
	<ul class="left_sub_menu">
		<li @if ($list === 'international') class="on" @endif><a href="{{ route('publications.show', 'international') }}">International</a></li>
		<li @if ($list === 'domestic') class="on" @endif><a href="{{ route('publications.show', 'domestic') }}">Domestic</a></li>
	</ul>
	@elseif (in_array($list, ['patents', 'domestic-patents']))
	<ul class="left_sub_menu">
		<li @if ($list === 'patents') class="on" @endif><a href="{{ route('publications.show', 'patents') }}">International</a></li>
		<li @if ($list === 'domestic-patents') class="on" @endif><a href="{{ route('publications.show', 'domestic-patents') }}">Domestic</a></li>
	</ul>
	@endif
</div>
@endsection

@section('body')
<div class="fl_right">
	<h2 class="sub_title">{{ $heading }}</h2>

	@if ($list === 'international')
		@if ($tab === 'C')<h3>International Conferences</h3>@elseif ($tab === 'J')<h3>International Journals</h3>@endif
		<div class="tab_menu">
			<ul>
				@foreach (['Y' => 'Years', 'J' => 'Journals', 'C' => 'Conferences'] as $key => $label)
				<li class="second_li {{ $tab === $key ? 'active' : '' }}" onclick="location.href=@js(route('publications.show', ['list' => 'international', 'type' => $key] + ($tag ? ['tag' => $tag] : [])))" style="cursor:pointer;">{{ $label }}</li>
				@endforeach
			</ul>
		</div>
		<div class="tag_filter_zone">
			<a class="btn_tag_filter btn_tag_all {{ $tag ? '' : 'active' }}" href="{{ route('publications.show', ['list' => 'international', 'type' => $tab]) }}">Show All</a>
			@foreach ($filters as $filter)
			<a class="btn_tag_filter {{ strcasecmp((string) $tag, $filter->label) === 0 ? 'active' : '' }}" data-tagname="{{ $filter->label }}"
			   style="background:{{ $filter->background_color ?: '#e2e8f0' }}; color:{{ $filter->text_color ?: '#333333' }};"
			   href="{{ route('publications.show', ['list' => 'international', 'type' => $tab, 'tag' => $filter->label]) }}">{{ $filter->label }}</a>
			@endforeach
		</div>
	@endif

	@foreach ($sections as $section)
		@if ($section['heading'])<h3>{{ $section['heading'] }}</h3>@endif
		@foreach ($section['groups'] as $year => $items)
			@if ($section['byYear'] && $items->isNotEmpty())
			<div class="s_title"><h3>{{ $year }}</h3></div>
			@endif
			<div class="pub detail_text_box" @if ($list === 'international' && $tab !== 'Y') style="margin-top:20px;" @endif>
				<ol @if ($section['simple'] && $section['korText']) class="kor_text" @endif>
					@foreach ($items as $entry)
						@if ($section['simple'])
						<li><h5>@if ($entry['prefix'])[{{ $entry['prefix'] }}] @endif{{ $entry['pub']->title }}</h5> {!! $entry['pub']->authors !!}</li>
						@else
						@include('publications.item', ['pub' => $entry['pub'], 'prefix' => $entry['prefix']])
						@endif
					@endforeach
				</ol>
			</div>
		@endforeach
	@endforeach
</div>
@endsection

{{-- Publications submenu, ordered by the "Publications submenu" cards in the admin (old g5_content_publications_menu). --}}
@php
	$nav = $nav ?? '';
	$items = \App\Models\ContentBlock::where('collection', 'publications_menu')->where('is_visible', true)->orderByDesc('sort_order')->get();
	$topLabel = setting('labels')[0]['label'] ?? 'Major AI Conferences';
	$top = $variant === 'top';
	$sub = $top ? 'ssub_menu' : 'left_sub_menu';
	$cur = fn (string ...$keys) => in_array($nav, array_map(fn ($k) => 'publications.'.$k, $keys), true);
	$liOn = fn (bool $active) => $active ? ($top ? 'class=current' : 'class=left_on') : '';
	$subOn = fn (bool $active) => $active ? ($top ? 'class=current' : 'class=s_left_on') : '';
@endphp
@foreach ($items as $item)
	@switch(basename(parse_url((string) $item->link, PHP_URL_PATH) ?? ''))
		@case('publications_01.php')
			<li class="r_sub_menu"><a {{ $top ? '' : $liOn($cur('international', 'domestic')) }} href="{{ route('publications.show', 'international') }}">{{ $item->title ?: 'Conferences/Journals' }}</a>
				@unless ($mobile ?? false)
				<ul class="{{ $sub }}">
					<li {{ $subOn($cur('international')) }}><a href="{{ route('publications.show', 'international') }}">International</a></li>
					<li {{ $subOn($cur('domestic')) }}><a href="{{ route('publications.show', 'domestic') }}">Domestic</a></li>
				</ul>
				@endunless
			</li>
			@break
		@case('publications.php')
			<li class="r_sub_menu"><a {{ $top ? '' : $liOn($cur('top-tier', 'domestic-conferences')) }} href="{{ route('publications.show', 'top-tier') }}">{{ $topLabel }}</a></li>
			@break
		@case('publications_02.php')
			<li class="r_sub_menu"><a {{ $top ? '' : $liOn($cur('patents', 'domestic-patents')) }} href="{{ route('publications.show', 'patents') }}">{{ $item->title ?: 'Patents' }}</a>
				@unless ($mobile ?? false)
				<ul class="{{ $sub }}">
					<li {{ $subOn($cur('patents')) }}><a href="{{ route('publications.show', 'patents') }}">International</a></li>
					<li {{ $subOn($cur('domestic-patents')) }}><a href="{{ route('publications.show', 'domestic-patents') }}">Domestic</a></li>
				</ul>
				@endunless
			</li>
			@break
		@case('publications_06.php')
			<li {{ $liOn($cur('book-chapters')) }}><a href="{{ route('publications.show', 'book-chapters') }}">{{ $item->title ?: 'Book Chapters' }}</a></li>
			@break
		@case('publications_07.php')
			<li {{ $liOn($cur('softwares')) }}><a href="{{ route('publications.show', 'softwares') }}">{{ $item->title ?: 'Softwares' }}</a></li>
			@break
		@default
			@if ($item->link)
			<li><a href="{{ \App\Support\LegacyUrl::link($item->link) }}">{{ $item->title }}</a></li>
			@endif
	@endswitch
@endforeach

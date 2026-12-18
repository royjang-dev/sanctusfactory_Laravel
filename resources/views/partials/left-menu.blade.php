{{-- Port of theme/cosmetic/shop/left_menu.php --}}
@php
	$nav = $nav ?? '';
	$on = fn (string $k) => ($nav === $k || str_starts_with($nav, $k.'.')) ? 'class=left_on' : '';
	$fontSize = (int) (setting('left_menu.style')['font_size'] ?? 15) ?: 15;
	$section = explode('.', $nav)[0];
@endphp
<style>
	ul.left_menu li a, ul.left_menu li ul.left_sub_menu li a { font-size: {{ $fontSize }}px !important; }
</style>
@if ($section === 'family')
<ul class="left_menu">
	<li {{ $on('family.professor') }}><a href="{{ route('family.professor') }}">Professor</a></li>
	<li {{ $on('family.research-associate-professor') }}><a href="{{ route('family.page', 'research-associate-professor') }}">Research Associate Professor</a></li>
	<li {{ $on('family.members') }}><a href="{{ route('family.page', 'members') }}">Members</a></li>
	<li {{ $on('family.visiting-students') }}><a href="{{ route('family.page', 'visiting-students') }}">Visiting Students</a></li>
	<li {{ $on('family.alumni') }}><a href="{{ route('family.page', 'alumni') }}">Alumni</a></li>
	<li {{ $on('family.activity') }}><a href="{{ route('boards.show', 'activity') }}">Activity</a></li>
</ul>
@elseif ($section === 'research')
<ul class="left_menu">
	<li {{ $on('research.areas') }}><a href="{{ route('research.index') }}">Research Areas</a></li>
	<li class="r_sub_menu {{ str_starts_with($nav, 'research.projects') ? 'left_on' : '' }}"><a href="{{ route('boards.show', 'project') }}">Projects</a>
		<ul class="left_sub_menu">
			<li @if ($nav === 'research.projects.current') class="s_left_on" @endif><a href="{{ route('boards.show', ['board' => 'project', 'category' => 'Current Projects']) }}">Current</a></li>
			<li @if ($nav === 'research.projects.completed') class="s_left_on" @endif><a href="{{ route('boards.show', ['board' => 'project', 'category' => 'Completed Projects']) }}">Completed</a></li>
		</ul>
	</li>
	<li {{ $on('research.demovideo') }}><a href="{{ route('boards.show', 'demovideo') }}">Demo Videos</a></li>
	<li {{ $on('research.related-links') }}><a href="{{ route('research.page', 'related-links') }}">Related Links</a></li>
	<li {{ $on('research.software') }}><a href="{{ route('research.page', 'software') }}">Software</a></li>
</ul>
@elseif ($section === 'publications')
<ul class="left_menu">
	@include('partials.publication-menu-items', ['variant' => 'left'])
	<li {{ $on('publications.papers') }}><a href="{{ route('boards.show', 'papers') }}">Papers News</a></li>
</ul>
@endif

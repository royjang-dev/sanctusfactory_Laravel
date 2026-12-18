{{-- Port of theme/cosmetic/shop/main_menu.php / main_menu_2.php. $nav is the active page key, e.g. "family.members". --}}
@php
	$nav = $nav ?? '';
	$on = fn (string ...$keys) => collect($keys)->contains(fn ($k) => $nav === $k || str_starts_with($nav, $k.'.')) ? 'class=current' : '';
	$mobile = $mobile ?? false;
	$intranet = setting('intranet', []);
@endphp
<ul class="{{ $menuClass }}">
	<li>
		@if ($mobile)<a>Family</a>@else<a href="{{ route('family.professor') }}" {{ $on('family') }}>Family</a>@endif
		<ul class="sub_menu">
			<li {{ $on('family.professor') }}><a href="{{ route('family.professor') }}">Professor</a></li>
			<li {{ $on('family.research-associate-professor') }}><a href="{{ route('family.page', 'research-associate-professor') }}">Research Associate Professor</a></li>
			<li {{ $on('family.members') }}><a href="{{ route('family.page', 'members') }}">Members</a></li>
			<li {{ $on('family.visiting-students') }}><a href="{{ route('family.page', 'visiting-students') }}">Visiting Students</a></li>
			<li {{ $on('family.alumni') }}><a href="{{ route('family.page', 'alumni') }}">Alumni</a></li>
			<li {{ $on('family.activity') }}><a href="{{ route('boards.show', 'activity') }}">Activity</a></li>
		</ul>
	</li>
	<li>
		@if ($mobile)<a>Research</a>@else<a href="{{ route('research.index') }}" {{ $on('research') }}>Research</a>@endif
		<ul class="sub_menu">
			<li {{ $on('research.areas') }}><a href="{{ route('research.index') }}">Research Areas</a></li>
			<li class="r_sub_menu {{ $on('research.projects') ? 'current' : '' }}"><a href="{{ route('boards.show', 'project') }}">Projects</a>
				<ul class="ssub_menu">
					<li {{ $on('research.projects.current') }}><a href="{{ route('boards.show', ['board' => 'project', 'category' => 'Current Projects']) }}">Current</a></li>
					<li {{ $on('research.projects.completed') }}><a href="{{ route('boards.show', ['board' => 'project', 'category' => 'Completed Projects']) }}">Completed</a></li>
				</ul>
			</li>
			<li {{ $on('research.demovideo') }}><a href="{{ route('boards.show', 'demovideo') }}">Demo Videos</a></li>
			<li {{ $on('research.related-links') }}><a href="{{ route('research.page', 'related-links') }}">Related Links</a></li>
			<li {{ $on('research.software') }}><a href="{{ route('research.page', 'software') }}">Software</a></li>
		</ul>
	</li>
	<li>
		@if ($mobile)<a>Publications</a>@else<a href="{{ route('publications.show', 'international') }}" {{ $on('publications') }}>Publications</a>@endif
		<ul class="sub_menu">
			@include('partials.publication-menu-items', ['variant' => 'top', 'mobile' => $mobile])
			<li {{ $on('publications.papers') }}><a href="{{ route('boards.show', 'papers') }}">Papers News</a></li>
		</ul>
	</li>
	<li><a {{ $on('news') }} href="{{ route('boards.show', 'media') }}">News</a></li>
	<li><a {{ $on('lectures') }} href="{{ route('lectures') }}">Lectures</a></li>
	<li><a href="{{ $intranet['url'] ?? '#' }}" @if (! empty($intranet['new_window'])) target="_blank" @endif>Intranet</a></li>
</ul>
@unless ($mobile)
<div class="search_box">
	<input type="text" id="search_input" name="search" value="" placeholder="Search..." onkeydown="if (event.key === 'Enter') search_action();"/>
	<button type="button" onclick="search_action();"></button>
</div>
@endunless

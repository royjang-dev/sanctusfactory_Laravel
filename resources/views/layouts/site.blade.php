{{-- Port of theme/cosmetic/head.sub.php + shop.head_22.php / u-aim shop.head.php + shop.tail --}}
@php($isHome = $isHome ?? false)
<!DOCTYPE html>
<html lang="ko">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta property="og:title" content="U-AIM" />
	<meta property="og:type" content="website" />
	<meta property="og:url" content="{{ url()->current() }}" />
	<meta property="og:image" content="/img/url_logo.png" />
	<meta property="og:site_name" content="U-AIM" />
	<meta property="og:description" content="U-AIM 홈페이지 입니다." />
	<meta itemprop="image" content="/img/url_logo.png" />
	@foreach ([57, 60, 72, 76, 114, 120, 144, 152, 180] as $s)
	<link rel="apple-touch-icon" sizes="{{ $s }}x{{ $s }}" href="/img/favicon/apple-icon-{{ $s }}x{{ $s }}.png">
	@endforeach
	<link rel="icon" type="image/png" sizes="192x192" href="/img/favicon/android-icon-192x192.png">
	<link rel="icon" type="image/png" sizes="32x32" href="/img/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="96x96" href="/img/favicon/favicon-96x96.png">
	<link rel="icon" type="image/png" sizes="16x16" href="/img/favicon/favicon-16x16.png">
	<link rel="manifest" href="/img/favicon/manifest.json">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="theme-color" content="#ffffff">
	<title>{{ isset($title) && $title ? $title.' | ' : '' }}{{ setting('site')['title'] ?? 'U-AIM' }}</title>
	{!! setting('site')['add_meta'] ?? '' !!}
	<link rel="stylesheet" href="/dist/css/font-awesome.min.css">
	<link rel="stylesheet" href="/dist/css/font.css">
	<script src="/dist/jquery/jquery-3.4.1.min.js"></script>
	<script src="/dist/jquery/aos.js"></script>
	<script src="/dist/jquery/swiper.min.js"></script>
	<link rel="stylesheet" href="/theme/cosmetic/skin/member/basic/style.css">
	<link rel="stylesheet" href="/dist/css/slick.css">
	<link rel="stylesheet" href="/dist/css/aos.css">
	<link rel="stylesheet" href="/dist/css/swiper.min.css">
	<link rel="stylesheet" href="/dist/css/common.css">
	<link rel="stylesheet" href="/dist/css/uaim2.css">
	<script src="/dist/jquery/uaim_2.js"></script>
	<link rel="stylesheet" href="/theme/cosmetic/css/default_shop.css">
	<script src="/js/jquery-1.8.3.min.js"></script>
	<script src="/js/jquery.shop.menu.js"></script>
	<script src="/js/common.js"></script>
	<script src="/js/placeholders.min.js"></script>
	<link rel="stylesheet" href="/js/font-awesome/css/font-awesome.min.css">
	<script>
	var g5_url = "{{ url('/') }}", g5_bbs_url = "{{ url('/bbs') }}", g5_is_member = "{{ auth()->check() ? 1 : '' }}",
	    g5_is_admin = "{{ auth()->user()?->isAdmin() ? 'super' : '' }}", g5_is_mobile = "", g5_bo_table = "{{ $board->slug ?? '' }}",
	    g5_sca = "", g5_editor = "", g5_cookie_domain = "";
	</script>
	@stack('head')
	{!! setting('site')['analytics'] ?? '' !!}
</head>
<body>
@auth
<div id="hd_login_msg">{{ auth()->user()->isAdmin() ? '최고관리자 ' : '' }}{{ auth()->user()->name }}님 로그인 중
	@if (auth()->user()->isAdmin()) <a href="/admin">관리자</a> @endif
	<form method="post" action="{{ route('logout') }}" style="display:inline">@csrf<button type="submit" style="background:none;border:0;color:inherit;cursor:pointer;text-decoration:underline">로그아웃</button></form>
</div>
@endauth
<div id="aim_wrap">

@if ($isHome)
<div id="header_wrap">
	<div class="pc_head_menu">
		<div class="cont">
			<h1 class="head_logo">
				<a href="{{ route('entrance') }}"><img src="{{ upload_url(setting('logo')['theme1'] ?? null) }}" alt="u-aim"/></a>
			</h1>
			<nav class="main_menu_wrap">
				@include('partials.main-menu', ['menuClass' => 'main_menu'])
			</nav>
		</div>
	</div>
	<div class="mob_head_menu">
		<nav class="main_menu_wrap">
			<div class="mob_btn">
				<img id="open_btn" src="/img/mob_btn.svg" alt="mob_btn"/>
				<img id="close_btn" src="/img/close_ic.svg" alt="mob_btn"/>
			</div>
			<div class="mob_menu">
				@include('partials.main-menu', ['menuClass' => 'main_menu', 'mobile' => true])
			</div>
		</nav>
	</div>
</div>
@else
<div id="header_wrap" class="sub">
	<div class="pc_head_menu cont">
		<h1 class="head_logo">
			<a href="{{ route('home') }}"><img class="" src="{{ upload_url(setting('logo')['theme1'] ?? null) }}" alt="u-aim"/></a>
		</h1>
		<nav class="main_menu_wrap sub">
			@include('partials.main-menu', ['menuClass' => 'main_menu main_menu2'])
			<p class="menu_bg"></p>
		</nav>
	</div>
	<div class="mob_head_menu">
		<nav class="main_menu_wrap">
			<div class="mob_btn">
				<img id="open_btn" src="/img/mob_b_btn.svg" alt="mob_btn"/>
				<img id="close_btn" src="/img/close_b_ic.svg" alt="mob_btn"/>
			</div>
			<div class="mob_menu">
				@include('partials.main-menu', ['menuClass' => 'main_menu', 'mobile' => true])
			</div>
		</nav>
	</div>
</div>
@endif

@yield('content')

<div class="footer">
	@if ($isHome)
	<div class="cont ft_info conp_wpj">
		<div class="box">
			@include('partials.footer-info')
		</div>
		<div class="box map">
		<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3212.6269717184196!2d127.3570717516792!3d36.36981344940759!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x35654bb616ae884f%3A0x9fa607e06759a2c9!2zS0FJU1QgfCDtlZzqta3qs7ztlZnquLDsiKDsm5Ag67O47JuQ!5e0!3m2!1sko!2skr!4v1672900262830!5m2!1sko!2skr" width="" height="" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</div>
	@else
	<div class="cont flexnone">
		<div class="info">
			@include('partials.footer-info')
		</div>
	</div>
	@endif
</div>

</div>
@include('partials.popups')
@stack('scripts')
</body>
</html>

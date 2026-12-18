{{-- Member login (replaces bbs/login.php). Accepts email or old user ID; old passwords work. --}}
@extends('layouts.site')

@section('content')
<div id="sub_page">
	<div class="sub_bg">
		<div>
			<h2>Login</h2>
			<span>Home - Login</span>
		</div>
	</div>
	<div class="content">
		<div class="sub_cont">
			<div id="mb_login" class="mbskin" style="max-width:400px;margin:40px auto;">
				<h1>로그인</h1>
				<form method="post" action="{{ route('login') }}">
					@csrf
					<input type="hidden" name="redirect" value="{{ old('redirect', $redirect) }}">
					<fieldset id="login_fs">
						<label for="login_id" class="sound_only">이메일 또는 아이디</label>
						<input type="text" name="login" id="login_id" value="{{ old('login') }}" required class="frm_input required" size="20" maxlength="100" placeholder="Email or ID" autocomplete="username" autofocus>
						<label for="login_pw" class="sound_only">비밀번호</label>
						<input type="password" name="password" id="login_pw" required class="frm_input required" size="20" maxlength="255" placeholder="Password" autocomplete="current-password">
						@error('login')<p style="color:#d00;margin:8px 0">{{ $message }}</p>@enderror
						<button type="submit" class="btn_submit">로그인</button>
						<div id="login_info">
							<div class="login_if_auto chk_box">
								<input type="checkbox" name="remember" id="login_auto_login" class="selec_chk" value="1">
								<label for="login_auto_login"><span></span> 자동로그인</label>
							</div>
						</div>
					</fieldset>
				</form>
			</div>
		</div>
	</div>
</div>
@endsection

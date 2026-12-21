@extends('layouts.modern', ['title' => 'Member login'])

@section('content')
<section class="relative overflow-hidden bg-mist py-20">
	<div aria-hidden="true" class="hex pointer-events-none absolute -left-32 top-10 h-96 w-[28rem] bg-white/70"></div>
	<div class="container-x relative">
		<div class="mx-auto max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-xl sm:p-10">
			<p class="eyebrow">U-AIM members</p>
			<h1 class="mt-2 text-2xl font-bold">Sign in</h1>
			<p class="mt-2 text-sm text-slate-500">Use your email or your old site ID. Your old password still works.</p>
			<form method="post" action="{{ route('login') }}" class="mt-8 space-y-5">
				@csrf
				<input type="hidden" name="redirect" value="{{ old('redirect', $redirect) }}">
				<div>
					<label for="login_id" class="text-sm font-medium text-slate-700">Email or ID</label>
					<input type="text" name="login" id="login_id" value="{{ old('login') }}" required maxlength="100" autocomplete="username" autofocus class="mt-1.5 w-full rounded-lg border border-slate-300 px-4 py-2.5 outline-none transition focus:border-brand-600 focus:ring-4 focus:ring-brand-100">
				</div>
				<div>
					<label for="login_pw" class="text-sm font-medium text-slate-700">Password</label>
					<input type="password" name="password" id="login_pw" required maxlength="255" autocomplete="current-password" class="mt-1.5 w-full rounded-lg border border-slate-300 px-4 py-2.5 outline-none transition focus:border-brand-600 focus:ring-4 focus:ring-brand-100">
				</div>
				@error('login')<p class="rounded-lg bg-brand-50 px-4 py-2.5 text-sm text-brand-700">{{ $message }}</p>@enderror
				<label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 accent-brand-600"> Keep me signed in</label>
				<button type="submit" class="btn-primary w-full justify-center py-3">Sign in</button>
			</form>
		</div>
	</div>
</section>
@endsection

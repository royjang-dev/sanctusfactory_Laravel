<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/** Member login for lab members. Accepts email or old-site user ID; old Gnuboard passwords are upgraded on login. */
class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        return view('auth.login', ['title' => 'Login', 'redirect' => $request->query('url', '')]);
    }

    public function login(Request $request)
    {
        $data = $request->validate(['login' => 'required|string|max:255', 'password' => 'required|string|max:255']);
        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::attempt([$field => $data['login'], 'password' => $data['password']], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['login' => '아이디(이메일) 또는 비밀번호가 올바르지 않습니다.']);
        }

        $request->session()->regenerate();
        $request->user()->forceFill(['last_login_at' => now()])->save();

        $redirect = (string) $request->input('redirect');

        return str_starts_with($redirect, '/') && ! str_starts_with($redirect, '//')
            ? redirect($redirect)
            : redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

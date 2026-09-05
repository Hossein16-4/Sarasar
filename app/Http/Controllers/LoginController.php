<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function login(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = $request->input('login');
        $remember = $request->boolean('remember');

        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $credentials = [
                'email' => $loginInput,
                'password' => $request->input('password'),
            ];
        } else {
            $username = ltrim($loginInput, '@');

            $hotel = Hotel::where('username', $username)->first();

            if (! $hotel) {
                return back()->withErrors([
                    'login' => 'ایمیل/نام کاربری یا رمز عبور اشتباه است!',
                ])->onlyInput('login');
            }

            $credentials = [
                'email' => $hotel->user->email,
                'password' => $request->input('password'),
            ];
        }

        if (Auth::attempt($credentials, $remember)) {
            // preventin session fixation attack
            $request->session()->regenerate();

            return redirect()->intended(route('home'))->with('success', 'وارد شدید!');
        }

        return back()->withErrors([
            'login' => 'ایمیل/نام کاربری یا رمز عبور اشتباه است!',
        ])->onlyInput('login');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

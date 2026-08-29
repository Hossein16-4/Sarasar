<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function register(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => 'required|in:hotel,customer',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:72|confirmed',

            'username' => [
                'required_if:role,hotel',
                'nullable',
                'string',
                'min:3',
                'max:30',
                'regex:/^[a-z0-9_.]+$/',
                'unique:hotels,username',
            ],
            'city' => 'required_if:role,hotel|nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'star_rating' => 'nullable|integer|min:1|max:5',
            'bio' => 'nullable|string|max:1000',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            if ($validated['role'] === 'hotel') {
                $user->hotel()->create([
                    'username' => $validated['username'],
                    'city' => $validated['city'],
                    'address' => $validated['address'] ?? null,
                    'star_rating' => $validated['star_rating'] ?? null,
                    'bio' => $validated['bio'] ?? null,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'ثبت‌نام با موفقیت انجام شد!');
    }
}

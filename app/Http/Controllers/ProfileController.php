<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load('hotel');

        return view('settings.profile', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048',
        ];

        if ($user->isHotel()) {
            $rules += [
                'city' => 'required|string|max:255',
                'address' => 'nullable|string|max:255',
                'star_rating' => 'nullable|integer|min:1|max:5',
                'bio' => 'nullable|string|max:1000',
            ];
        }

        $validated = $request->validate($rules);

        $user->name = $validated['name'];

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->save();

        if ($user->isHotel()) {
            $user->hotel()->update([
                'city' => $validated['city'],
                'address' => $validated['address'] ?? null,
                'star_rating' => $validated['star_rating'] ?? null,
                'bio' => $validated['bio'] ?? null,
            ]);
        }

        return back()->with('success', 'تغییرات پروفایل با موفقیت ذخیره شد.');
    }
}

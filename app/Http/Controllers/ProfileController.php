<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request, User $user): View
    {
        $user->load('hotel')
            ->loadCount(['followers', 'posts'])
            ->loadExists(['followers as followed_by_me' => fn ($q) => $q->where('follower_id', $request->user()->id)]);

        $posts = Post::where('user_id', $user->id)
            ->with('media')
            ->latest()
            ->paginate(12);

        return view('profiles.show', compact('user', 'posts'));
    }

    public function edit(Request $request): View
    {
        $user = $request->user()->load('hotel');

        return view('settings.profile', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'nullable',
                'string',
                'min:3',
                'max:30',
                'regex:/^[a-z0-9_.]+$/',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'bio' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ];

        if ($user->isHotel()) {
            $rules += [
                'city' => ['required', 'string', 'max:255'],
                'address' => ['nullable', 'string', 'max:255'],
                'star_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            ];
        }

        $validated = $request->validate($rules);

        $user->name = $validated['name'];
        $user->username = $validated['username'] ?? null;
        $user->bio = $validated['bio'] ?? null;

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        } elseif ($request->boolean('remove_avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = null;
        }

        $user->save();

        if ($user->isHotel()) {
            $user->hotel()->update([
                'city' => $validated['city'],
                'address' => $validated['address'] ?? null,
                'star_rating' => $validated['star_rating'] ?? null,
            ]);
        }

        return back()->with('success', 'تغییرات پروفایل با موفقیت ذخیره شد.');
    }
}

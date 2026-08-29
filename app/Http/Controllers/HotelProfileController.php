<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelProfileController extends Controller
{
    public function show(Hotel $hotel, Request $request): View
    {
        $hotel->load('user');

        $hotel->user
            ->loadCount(['followers', 'posts'])
            ->loadExists(['followers as followed_by_me' => fn ($q) => $q->where('follower_id', $request->user()->id)]);

        $posts = Post::where('user_id', $hotel->user_id)
            ->with('media')
            ->latest()
            ->paginate(12);

        return view('hotels.show', ['hotel' => $hotel, 'posts' => $posts]);
    }
}

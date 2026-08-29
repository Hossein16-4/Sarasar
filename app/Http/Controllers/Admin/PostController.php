<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $posts = Post::with('user')->withCount(['likes', 'comments'])->latest()->paginate(20);

        return view('admin.posts.index', ['posts' => $posts]);
    }
}

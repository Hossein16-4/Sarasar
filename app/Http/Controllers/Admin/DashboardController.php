<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Follow;
use App\Models\Like;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $stats = [
            'total_users' => User::count(),
            'total_hotels' => User::where('role', 'hotel')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_posts' => Post::count(),
            'total_reports' => Report::count(),
            'total_comments' => Comment::count(),
            'total_likes' => Like::count(),
            'total_follows' => Follow::count(),
        ];

        return view('admin.dashboard', ['stats' => $stats]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostView;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const FEED_PAGE_SIZE = 10;

    private const FEED_POOL_SIZE = 100;

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        $following = $user->isCustomer()
            ? $user->following()
                ->with('hotel')
                ->orderByPivot('created_at', 'desc')
                ->get()
            : collect();

        if ($user->isHotel()) {
            $feedQuery = $this->postFeedQuery($user)
                ->where('user_id', '!=', $user->id)
                ->whereHas('user', fn ($query) => $query->where('role', 'hotel'));
        } else {
            $followingIds = $user->following()->pluck('users.id');

            $feedQuery = $this->postFeedQuery($user)->where(function ($query) use ($followingIds, $user) {
                $query->whereIn('user_id', $followingIds)
                    ->orWhere(function ($query) use ($followingIds, $user) {
                        $query->whereNotIn('user_id', $followingIds->push($user->id))
                            ->whereHas('user', fn ($query) => $query->where('role', 'hotel'));
                    });
            });
        }

        $posts = $feedQuery
            ->withExists(['views as viewed_by_me' => fn ($query) => $query->where('user_id', $user->id)])
            ->orderBy('viewed_by_me')
            ->latest()
            ->limit(self::FEED_POOL_SIZE)
            ->get()
            ->chunk(self::FEED_PAGE_SIZE)
            ->flatMap(fn ($page) => $page->shuffle())
            ->values();

        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginator = new LengthAwarePaginator(
            $posts->forPage($currentPage, self::FEED_PAGE_SIZE)->values(),
            $posts->count(),
            self::FEED_PAGE_SIZE,
            $currentPage,
            ['path' => $request->url()]
        );

        $paginator->getCollection()->each(fn (Post $post) => PostView::query()->insertOrIgnore([
            'post_id' => $post->id,
            'user_id' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return view('pages.home', [
            'posts' => $paginator,
            'following' => $following,
        ]);
    }

    private function postFeedQuery(User $user): Builder
    {
        return Post::with(['user' => function ($query) use ($user) {
            $query->with('hotel')->withExists(['followers as followed_by_me' => fn ($q) => $q->where('follower_id', $user->id)]);
        }, 'media'])
            ->withCount(['likes', 'comments', 'views'])
            ->withExists(['likes as liked_by_me' => fn ($q) => $q->where('user_id', $user->id)]);
    }
}

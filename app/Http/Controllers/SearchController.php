<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'in:all,hotel,customer'],
            'stars' => ['nullable', 'integer', 'between:1,5'],
            'followers' => ['nullable', 'in:1000,10000,100000,1000000,10000000'],
        ]);

        $query = trim($validated['q'] ?? '');
        $searchQuery = preg_replace('/^@+/', '', $query) ?? '';
        $type = $validated['type'] ?? 'all';
        $city = $type === 'customer' ? '' : trim($validated['city'] ?? '');
        $minimumStars = $type === 'customer' || ! isset($validated['stars'])
            ? null
            : (int) $validated['stars'];
        $minimumFollowers = isset($validated['followers']) ? (int) $validated['followers'] : null;
        $hasSearch = $query !== ''
            || $city !== ''
            || $type !== 'all'
            || $minimumStars !== null
            || $minimumFollowers !== null;

        $users = collect();

        if ($hasSearch) {
            $roles = $type === 'all' ? ['hotel', 'customer'] : [$type];
            $usersQuery = User::query()->whereIn('role', $roles);

            if ($searchQuery !== '') {
                $usersQuery->where(function ($userQuery) use ($searchQuery) {
                    $userQuery->where('name', 'like', "%{$searchQuery}%")
                        ->orWhere('username', 'like', "%{$searchQuery}%");
                });
            }

            if ($city !== '') {
                $usersQuery->whereHas('hotel', function ($hotelQuery) use ($city) {
                    $hotelQuery->where('city', 'like', "%{$city}%");
                });
            }

            if ($minimumStars !== null) {
                $usersQuery->whereHas('hotel', fn ($hotelQuery) => $hotelQuery->where('star_rating', '>=', $minimumStars));
            }

            if ($minimumFollowers !== null) {
                $usersQuery->has('followers', '>=', $minimumFollowers);
            }

            $users = $usersQuery
                ->with('hotel')
                ->withCount('followers')
                ->withExists(['followers as followed_by_me' => fn ($q) => $q->where('follower_id', $request->user()->id)])
                ->paginate(12)
                ->withQueryString();
        }

        return view('search', compact('users', 'query', 'city', 'type', 'minimumStars', 'minimumFollowers', 'hasSearch'));
    }
}

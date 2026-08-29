<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $searchQuery = preg_replace('/^@+/', '', $query) ?? '';
        $city = trim((string) $request->query('city', ''));

        $hotels = collect();

        if ($searchQuery !== '' || $city !== '') {
            $hotelsQuery = User::where('role', 'hotel');

            if ($searchQuery !== '') {
                $hotelsQuery->where(function ($userQuery) use ($searchQuery) {
                    $userQuery->where('name', 'like', "%{$searchQuery}%")
                        ->orWhereHas('hotel', function ($hotelQuery) use ($searchQuery) {
                            $hotelQuery->where('username', 'like', "%{$searchQuery}%");
                        });
                });
            }

            if ($city !== '') {
                $hotelsQuery->whereHas('hotel', function ($hotelQuery) use ($city) {
                    $hotelQuery->where('city', 'like', "%{$city}%");
                });
            }

            $hotels = $hotelsQuery
                ->with('hotel')
                ->withExists(['followers as followed_by_me' => fn ($q) => $q->where('follower_id', $request->user()->id)])
                ->paginate(12)
                ->withQueryString();
        }

        return view('search', ['hotels' => $hotels, 'query' => $query, 'city' => $city]);
    }
}

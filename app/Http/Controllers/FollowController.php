<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggle(Request $request, User $hotel): JsonResponse
    {
        if (! $request->user()->isCustomer()) {
            abort(403, 'فقط کاربران مشتری می‌توانند صفحات هتل‌ها را دنبال کنند.');
        }

        if ($hotel->id === $request->user()->id) {
            abort(422, 'نمی‌توانید خودتان را دنبال کنید.');
        }

        if (! $hotel->isHotel()) {
            abort(422, 'این کاربر یک هتل نیست.');
        }

        $follow = $request->user()->following()->where('hotel_id', $hotel->id)->first();

        if ($follow) {
            $request->user()->following()->detach($hotel->id);
            $following = false;
        } else {
            $request->user()->following()->attach($hotel->id);
            $following = true;
        }

        return response()->json(['following' => $following]);
    }
}

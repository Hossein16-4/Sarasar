<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggle(Request $request, User $user): JsonResponse
    {
        if ($user->id === $request->user()->id) {
            abort(422, 'نمی‌توانید خودتان را دنبال کنید.');
        }

        $follow = $request->user()->following()->where('users.id', $user->id)->exists();

        if ($follow) {
            $request->user()->following()->detach($user->id);
            $following = false;
        } else {
            $request->user()->following()->attach($user->id);
            $following = true;
        }

        return response()->json(['following' => $following]);
    }
}

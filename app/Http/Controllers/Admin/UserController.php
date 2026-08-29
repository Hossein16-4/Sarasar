<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $users = User::latest()->paginate(20);

        return view('admin.users.index', ['users' => $users]);
    }

    public function toggleBan(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        if ($user->id === $request->user()->id || $user->isAdmin()) {
            abort(422, 'این عملیات روی این کاربر مجاز نیست.');
        }

        $user->banned_at = $user->isBanned() ? null : now();
        $user->save();

        return back()->with('success', $user->isBanned() ? 'کاربر مسدود شد.' : 'کاربر آزاد شد.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        if ($user->id === $request->user()->id || $user->isAdmin()) {
            abort(422, 'این عملیات روی این کاربر مجاز نیست.');
        }

        $user->delete();

        return back()->with('success', 'کاربر حذف شد.');
    }
}

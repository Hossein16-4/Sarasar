<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SupportMessenger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $users = User::latest()->paginate(20);

        return view('admin.users.index', ['users' => $users]);
    }

    public function toggleBan(Request $request, User $user, SupportMessenger $supportMessenger): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        if ($user->id === $request->user()->id || $user->isAdmin() || $user->email === SupportMessenger::EMAIL) {
            abort(422, 'این عملیات روی این کاربر مجاز نیست.');
        }

        $validated = $request->validate([
            'send_support_message' => ['nullable', 'boolean'],
            'support_message' => ['required_if:send_support_message,1', 'nullable', 'string', 'max:2000'],
        ]);
        $willBan = ! $user->isBanned();
        $shouldSendMessage = $willBan && (bool) ($validated['send_support_message'] ?? false);

        if (! $willBan && ($validated['send_support_message'] ?? false)) {
            throw ValidationException::withMessages([
                'send_support_message' => 'هنگام رفع مسدودیت، پیام مسدودسازی ارسال نمی‌شود.',
            ]);
        }

        DB::transaction(function () use ($user, $willBan, $shouldSendMessage, $validated, $supportMessenger): void {
            $user->banned_at = $willBan ? now() : null;
            $user->save();

            if ($shouldSendMessage) {
                $supportMessenger->send($user, $validated['support_message']);
            }
        });

        $successMessage = $willBan ? 'کاربر مسدود شد.' : 'مسدودیت کاربر برداشته شد.';

        if ($shouldSendMessage) {
            $successMessage .= ' پیام پشتیبانی نیز ارسال شد.';
        }

        return back()->with('success', $successMessage);
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        if ($user->id === $request->user()->id || $user->isAdmin() || $user->email === SupportMessenger::EMAIL) {
            abort(422, 'این عملیات روی این کاربر مجاز نیست.');
        }

        $user->delete();

        return back()->with('success', 'کاربر حذف شد.');
    }
}

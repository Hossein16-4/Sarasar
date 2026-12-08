<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Report;
use App\Services\SupportMessenger;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['nullable', 'in:pending,reviewed,resolved,rejected'],
        ]);

        $reports = Report::query()
            ->with(['reporter', 'reviewedBy'])
            ->with(['reportable' => function (MorphTo $morphTo): void {
                $morphTo->morphWith([
                    Post::class => ['user'],
                ]);
            }])
            ->when($validated['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.reports.index', [
            'reports' => $reports,
            'status' => $validated['status'] ?? '',
            'statusLabels' => [
                'pending' => 'در انتظار بررسی',
                'reviewed' => 'بررسی‌شده',
                'resolved' => 'رسیدگی‌شده',
                'rejected' => 'ردشده',
            ],
        ]);
    }

    public function update(Request $request, Report $report, SupportMessenger $supportMessenger): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,reviewed,resolved,rejected'],
            'admin_note' => ['nullable', 'string', 'max:10000'],
            'send_support_message' => ['nullable', 'boolean'],
            'support_message' => ['required_if:send_support_message,1', 'nullable', 'string', 'max:2000'],
        ]);

        $recipient = $report->reportedUser();
        $shouldSendMessage = (bool) ($validated['send_support_message'] ?? false);

        if ($shouldSendMessage && ! $recipient) {
            throw ValidationException::withMessages([
                'support_message' => 'کاربر گزارش‌شده در دسترس نیست و پیام ارسال نشد.',
            ]);
        }

        DB::transaction(function () use ($request, $report, $validated, $recipient, $shouldSendMessage, $supportMessenger): void {
            $report->status = $validated['status'];
            $report->admin_note = $validated['admin_note'] ?? null;
            $report->reviewed_by = $validated['status'] === 'pending' ? null : $request->user()->id;
            $report->reviewed_at = $validated['status'] === 'pending' ? null : now();
            $report->save();

            if (! $shouldSendMessage || ! $recipient) {
                return;
            }

            $supportMessenger->send($recipient, $validated['support_message']);
        });

        return back()->with('success', 'گزارش به‌روزرسانی شد.'.($shouldSendMessage ? ' پیام پشتیبانی نیز ارسال شد.' : ''));
    }
}

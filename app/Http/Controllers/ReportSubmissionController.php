<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportSubmissionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reportable_type' => ['required', Rule::in(['post', 'user'])],
            'reportable_id' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:5000'],
            'reason_category' => ['nullable', Rule::in(['spam', 'harassment', 'inappropriate', 'copyright', 'fraud', 'other'])],
        ]);

        $reportable = $validated['reportable_type'] === 'post'
            ? Post::query()->findOrFail($validated['reportable_id'])
            : User::query()->findOrFail($validated['reportable_id']);

        $reportedUserId = $reportable instanceof Post ? $reportable->user_id : $reportable->id;

        abort_if($reportedUserId === $request->user()->id, 422, 'نمی‌توانید خودتان یا محتوای خودتان را گزارش کنید.');

        $report = Report::query()->firstOrCreate(
            [
                'reporter_id' => $request->user()->id,
                'reportable_type' => $reportable::class,
                'reportable_id' => $reportable->id,
            ],
            [
                'reason' => $validated['reason'],
                'reason_category' => $validated['reason_category'] ?? null,
            ],
        );

        if (! $report->wasRecentlyCreated) {
            return back()->with('error', 'این مورد را قبلاً گزارش کرده‌اید.');
        }

        return back()->with('success', 'گزارش شما برای بررسی ثبت شد.');
    }
}

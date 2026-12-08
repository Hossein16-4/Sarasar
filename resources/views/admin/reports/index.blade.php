<x-layout title="مدیریت گزارش‌ها">
    <div class="mx-auto mb-24 mt-8 w-full max-w-4xl px-4">
        <div class="mb-6 flex items-center gap-3">
            <x-back-button :href="route('admin.dashboard')" label="بازگشت به داشبورد" />
            <div>
                <h1 class="text-xl font-bold text-slate-900">مدیریت گزارش‌ها</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $reports->total() }} گزارش</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.reports.index') }}" class="mb-5 flex flex-wrap items-end gap-3">
            <div class="min-w-52">
                <label for="report-status" class="mb-1 block text-sm font-medium text-slate-700">وضعیت</label>
                <select id="report-status" name="status" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-100">
                    <option value="">همه وضعیت‌ها</option>
                    @foreach($statusLabels as $statusValue => $statusLabel)
                    <option value="{{ $statusValue }}" @selected($status===$statusValue)>{{ $statusLabel }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-700">اعمال فیلتر</button>
        </form>

        <div class="space-y-4">
            @forelse($reports as $report)
            @php
            $reportable = $report->reportable;
            $reportedUser = $report->reportedUser();
            $isPostReport = $reportable instanceof \App\Models\Post;
            $targetName = $isPostReport ? ($reportable->user?->name ?? 'کاربر حذف‌شده') : ($reportedUser?->name ?? 'کاربر حذف‌شده');
            $targetUrl = $isPostReport ? route('posts.show', $reportable) : ($reportedUser?->username ? route('profiles.show', ['user' => $reportedUser->username]) : ($reportedUser ? route('profiles.show.id', $reportedUser) : null));
            $defaultMessages = [
            'pending' => 'سلام، محتوای مرتبط با حساب شما گزارش شده است و در حال بررسی آن هستیم.',
            'reviewed' => 'سلام، گزارش مربوط به حساب یا محتوای شما بررسی شد.',
            'resolved' => 'سلام، گزارش مربوط به حساب یا محتوای شما بررسی و رسیدگی شد.',
            'rejected' => 'سلام، گزارش مربوط به حساب یا محتوای شما بررسی شد و مورد تأیید قرار نگرفت.',
            ];
            @endphp
            <article class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-bold text-slate-900">گزارش #{{ $report->id }}</h2>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">{{ $statusLabels[$report->status] }}</span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">ثبت‌شده توسط {{ $report->reporter?->name ?? 'کاربر حذف‌شده' }} · {{ $report->created_at?->diffForHumans() }}</p>
                    </div>
                    <div class="text-sm text-slate-600">
                        {{ $isPostReport ? 'گزارش پست' : 'گزارش کاربر' }}:
                        @if($targetUrl)
                        <a href="{{ $targetUrl }}" class="font-semibold text-cyan-700 hover:text-cyan-900">{{ $targetName }}</a>
                        @else
                        <span class="font-semibold">{{ $targetName }}</span>
                        @endif
                    </div>
                </div>

                <div class="space-y-4 px-5 py-4">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">دسته‌بندی: {{ $report->reason_category ?: 'بدون دسته‌بندی' }}</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-800">{{ $report->reason }}</p>
                    </div>

                    <form method="POST" action="{{ route('admin.reports.update', $report) }}" x-data="{ sendMessage: false }" class="space-y-4 border-t border-slate-100 pt-4">
                        @csrf
                        @method('PATCH')

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="status-{{ $report->id }}" class="mb-1 block text-sm font-medium text-slate-700">وضعیت گزارش</label>
                                <select id="status-{{ $report->id }}" name="status" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-100">
                                    @foreach($statusLabels as $statusValue => $statusLabel)
                                    <option value="{{ $statusValue }}" @selected($report->status === $statusValue)>{{ $statusLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="admin-note-{{ $report->id }}" class="mb-1 block text-sm font-medium text-slate-700">یادداشت داخلی ادمین</label>
                                <textarea id="admin-note-{{ $report->id }}" name="admin_note" rows="2" maxlength="10000" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-100">{{ $report->admin_note }}</textarea>
                            </div>
                        </div>

                        @if($reportedUser && $reportedUser->email !== 'support@sarasar.local')
                        <div>
                            <label class="flex cursor-pointer items-start gap-2 text-sm text-slate-700">
                                <input type="checkbox" name="send_support_message" value="1" x-model="sendMessage" class="mt-0.5 rounded border-slate-300 text-cyan-700 focus:ring-cyan-600">
                                <span>ارسال پیام از طرف پشتیبانی به {{ $targetName }}</span>
                            </label>
                            <div x-show="sendMessage" x-cloak class="mt-3">
                                <label for="support-message-{{ $report->id }}" class="mb-1 block text-sm font-medium text-slate-700">متن پیام (قابل ویرایش)</label>
                                <textarea id="support-message-{{ $report->id }}" name="support_message" rows="3" maxlength="2000" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-100">{{ old('support_message', $defaultMessages[$report->status]) }}</textarea>
                            </div>
                        </div>
                        @endif

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="text-xs text-slate-400">
                                @if($report->reviewedBy)
                                آخرین بررسی توسط {{ $report->reviewedBy->name }} · {{ $report->reviewed_at?->diffForHumans() }}
                                @else
                                هنوز بررسی نشده
                                @endif
                            </p>
                            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-cyan-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-cyan-800 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
                                <i class="fas fa-save" aria-hidden="true"></i>
                                ذخیره بررسی
                            </button>
                        </div>
                    </form>
                </div>
            </article>
            @empty
            <p class="rounded-xl border border-slate-200 bg-white px-5 py-10 text-center text-slate-500">گزارشی برای نمایش وجود ندارد.</p>
            @endforelse
        </div>

        <div class="mt-5">{{ $reports->links() }}</div>
    </div>
</x-layout>
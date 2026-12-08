@props(['reportable', 'type'])

@php
$reportedUserId = $type === 'post' ? $reportable->user_id : $reportable->id;
@endphp

@if(auth()->id() !== $reportedUserId)
<div x-data="{ open: false }">
    <button
        type="button"
        @click="open = true"
        class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-2 text-sm text-slate-500 transition hover:bg-red-50 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-300"
        aria-label="گزارش {{ $type === 'post' ? 'پست' : 'کاربر' }}">
        <i class="fas fa-flag" aria-hidden="true"></i>
        <span>گزارش</span>
    </button>

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            x-transition.opacity
            @keydown.escape.window="open = false"
            @click.self="open = false"
            class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/50 p-4"
            role="presentation">
            <section
                x-show="open"
                x-transition
                role="dialog"
                aria-modal="true"
                aria-labelledby="report-dialog-title"
                class="w-full max-w-lg rounded-xl bg-white p-5 shadow-2xl sm:p-6">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <h2 id="report-dialog-title" class="text-lg font-bold text-slate-900">گزارش {{ $type === 'post' ? 'پست' : 'کاربر' }}</h2>
                        <p class="mt-1 text-sm text-slate-500">گزارش شما برای بررسی به تیم مدیریت ارسال می‌شود.</p>
                    </div>
                    <button type="button" @click="open = false" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-slate-500 hover:bg-slate-100" aria-label="بستن">
                        <i class="fas fa-times" aria-hidden="true"></i>
                    </button>
                </div>

                <form method="POST" action="{{ route('reports.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="reportable_type" value="{{ $type }}">
                    <input type="hidden" name="reportable_id" value="{{ $reportable->id }}">

                    <div>
                        <label for="report-category-{{ $type }}-{{ $reportable->id }}" class="mb-1.5 block text-sm font-medium text-slate-700">دسته‌بندی (اختیاری)</label>
                        <select id="report-category-{{ $type }}-{{ $reportable->id }}" name="reason_category" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-100">
                            <option value="">انتخاب دسته‌بندی</option>
                            <option value="spam" @selected(old('reason_category')==='spam' )>هرزنامه</option>
                            <option value="harassment" @selected(old('reason_category')==='harassment' )>آزار و اذیت</option>
                            <option value="inappropriate" @selected(old('reason_category')==='inappropriate' )>محتوای نامناسب</option>
                            <option value="copyright" @selected(old('reason_category')==='copyright' )>نقض حقوق مالکیت</option>
                            <option value="fraud" @selected(old('reason_category')==='fraud' )>کلاهبرداری یا جعل</option>
                            <option value="other" @selected(old('reason_category')==='other' )>سایر موارد</option>
                        </select>
                        @error('reason_category')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="report-reason-{{ $type }}-{{ $reportable->id }}" class="mb-1.5 block text-sm font-medium text-slate-700">توضیحات</label>
                        <textarea id="report-reason-{{ $type }}-{{ $reportable->id }}" name="reason" rows="4" maxlength="5000" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-100" placeholder="دلیل گزارش را توضیح دهید">{{ old('reason') }}</textarea>
                        @error('reason')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" @click="open = false" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">انصراف</button>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-red-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            <i class="fas fa-flag" aria-hidden="true"></i>
                            ثبت گزارش
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </template>
</div>
@endif
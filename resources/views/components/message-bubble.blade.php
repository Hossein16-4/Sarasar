<!-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca -->
@props(['message', 'authUserId' => null])

@php
$currentUserId = (int) ($authUserId ?? auth()->id());
$isMine = (int) ($message->sender_id ?? 0) === $currentUserId;
$isRead = $message->read_at !== null;
@endphp

<div class="mb-2 flex {{ $isMine ? 'justify-end' : 'justify-start' }}" id="message-{{ $message->id }}">
    <div class="max-w-[75%]">
        <div class="rounded-2xl px-4 py-2 {{ $isMine ? 'bg-cyan-600 text-white' : 'bg-gray-100 text-gray-900' }}">
            <p class="text-sm whitespace-pre-line">{{ $message->body }}</p>
            <div class="mt-1 flex items-end justify-between gap-1">
                <p class="text-[10px] {{ $isMine ? 'text-cyan-100' : 'text-gray-400' }}" dir="ltr">
                    {{ $message->created_at?->format('H:i') ?? '' }}
                </p>
                @if($isMine)
                <div class="message-status" data-read="{{ $isRead ? 'true' : 'false' }}">
                    @if($isRead)
                    <i class="fa fa-check-double text-[8px] leading-none" title="خوانده شد" aria-label="خوانده شد"></i>
                    @else
                    <i class="fa fa-check text-[8px] leading-none" title="ارسال شد" aria-label="ارسال شد"></i>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
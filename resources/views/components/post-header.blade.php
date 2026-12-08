<!-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca -->
{{-- resources/views/components/post-header.blade.php --}}
@props(['post'])

<div class="flex items-center gap-3 p-4">
    <a href="{{ $post->user->username ? route('profiles.show', ['user' => $post->user->username]) : route('profiles.show.id', $post->user) }}" class="flex items-center gap-3 flex-1 min-w-0">
        <!-- <a href="{{ route('posts.show', $post) }}" class="flex items-center gap-3 flex-1 min-w-0"> -->
        <img
            src="{{ $post->user->avatar ? asset('storage/' . $post->user->avatar) : asset('images/default-avatar.png') }}"
            alt="{{ $post->user->name }}"
            class="w-10 h-10 rounded-full object-cover flex-shrink-0">
        <div class="min-w-0">
            <p class="font-semibold text-gray-900 truncate">{{ $post->user->name }}</p>
            <p class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</p>
        </div>
    </a>

    <x-follow-button :user="$post->user" />
    <x-report-button :reportable="$post" type="post" />
</div>
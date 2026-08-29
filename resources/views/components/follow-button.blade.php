<!-- Simplicity is the essence of happiness. - Cedric Bledsoe -->
{{-- resources/views/components/follow-button.blade.php --}}
@props(['user'])

@if(auth()->user()->isCustomer() && auth()->id() !== $user->id)
<div
    x-data="{
        following: {{ $user->followed_by_me ? 'true' : 'false' }},
        pending: false,

        toggle() {
            if (this.pending) return;
            this.pending = true;

            this.following = !this.following;

            fetch('{{ route('hotels.follow.toggle', $user) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                },
            })
                .then(response => response.json())
                .then(data => {
                    this.following = data.following;
                })
                .catch(() => {
                    this.following = !this.following;
                })
                .finally(() => {
                    this.pending = false;
                });
        },
    }">
    <button
        type="button"
        @click="toggle()"
        :disabled="pending"
        class="follow-action"
        :class="following ? 'follow-action--following' : ''">
        <p
            x-text="following ? 'دنبال می‌کنید' : 'دنبال کردن'"
            :data-text="following ? 'دنبال می‌کنید' : 'دنبال کردن'"></p>
    </button>
</div>
@endif
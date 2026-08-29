<!-- It is never too late to be what you might have been. - George Eliot -->
<x-layout title="خانه" :following="$following">
    <div class="max-w-xl mx-auto">
        @forelse($posts as $post)
        <x-post-card :post="$post" />
        @empty
        <div class="text-center text-gray-400 mt-16">
            <i class="fas fa-image text-4xl mb-3"></i>
            <p>هنوز پستی منتشر نشده.</p>
        </div>
        @endforelse

        {{ $posts->links() }}
    </div>
</x-layout>
@props(['post'])

@php
    $gradients = [
        'from-brand-400 to-brand-600',
        'from-accent-300 to-accent-500',
        'from-rose-400 to-brand-500',
        'from-emerald-400 to-brand-500',
    ];
    $gradient = $gradients[$post->id % count($gradients)];
@endphp

<a href="{{ route('blog.show', $post) }}" wire:navigate class="card card-hover group flex h-full flex-col overflow-hidden">
    <div class="relative h-44 overflow-hidden">
        @if($post->cover_image)
            <img src="{{ \Illuminate\Support\Facades\Storage::url($post->cover_image) }}" alt="{{ $post->title }}"
                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br {{ $gradient }} text-5xl">📚</div>
        @endif
        @if($post->category)
            <span class="absolute left-4 top-4 badge-pill bg-white/90 text-brand-700 backdrop-blur">{{ $post->category }}</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-6">
        <h3 class="font-display text-lg font-bold leading-snug text-slate-900 group-hover:text-brand-700">{{ $post->title }}</h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600 line-clamp-3">{{ $post->excerpt }}</p>
        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-400">
            <span>{{ $post->author }}</span>
            <span>{{ $post->reading_minutes }} dk okuma · {{ optional($post->published_at)->translatedFormat('d M Y') }}</span>
        </div>
    </div>
</a>

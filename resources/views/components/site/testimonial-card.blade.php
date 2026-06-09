@props(['testimonial'])

@php
    $initials = collect(explode(' ', $testimonial->name))->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('');
@endphp

<figure class="card flex h-full flex-col p-7">
    <div class="flex gap-1 text-accent-400">
        @for($i = 0; $i < (int) $testimonial->rating; $i++)★@endfor
    </div>
    <blockquote class="mt-4 flex-1 text-slate-700">“{{ $testimonial->quote }}”</blockquote>
    <figcaption class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-5">
        @if($testimonial->photo)
            <img src="{{ \Illuminate\Support\Facades\Storage::url($testimonial->photo) }}" alt="{{ $testimonial->name }}" class="h-11 w-11 rounded-full object-cover">
        @else
            <div class="grid h-11 w-11 place-items-center rounded-full bg-brand-100 font-bold text-brand-700">{{ $initials }}</div>
        @endif
        <div>
            <p class="font-semibold text-slate-900">{{ $testimonial->name }}</p>
            <p class="text-sm text-slate-500">{{ $testimonial->role }}</p>
        </div>
        @if($testimonial->achievement)
            <span class="ml-auto badge-pill bg-green-50 text-green-700">{{ $testimonial->achievement }}</span>
        @endif
    </figcaption>
</figure>

@props(['instructor'])

@php
    $initials = collect(explode(' ', $instructor->name))->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('');
@endphp

<div class="card card-hover group overflow-hidden text-center">
    <div class="relative h-44 bg-gradient-to-br from-brand-500 to-brand-700">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 20px 20px;"></div>
        <div class="absolute -bottom-10 left-1/2 -translate-x-1/2">
            @if($instructor->photo)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($instructor->photo) }}" alt="{{ $instructor->name }}"
                     class="h-20 w-20 rounded-2xl border-4 border-white object-cover shadow-lg">
            @else
                <div class="grid h-20 w-20 place-items-center rounded-2xl border-4 border-white bg-accent-400 font-display text-2xl font-extrabold text-brand-950 shadow-lg">
                    {{ $initials }}
                </div>
            @endif
        </div>
    </div>

    <div class="px-5 pb-6 pt-12">
        <h3 class="font-display text-lg font-bold text-slate-900">{{ $instructor->name }}</h3>
        <p class="mt-1 text-sm text-brand-600">{{ $instructor->title }}</p>

        <div class="mt-3 flex flex-wrap justify-center gap-1.5">
            @foreach(($instructor->languages ?? []) as $lang)
                <span class="badge-pill bg-slate-100 text-slate-600">{{ $lang }}</span>
            @endforeach
        </div>

        @if($instructor->bio)
            <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-slate-500">{{ $instructor->bio }}</p>
        @endif

        @if($instructor->certifications)
            <div class="mt-4 flex flex-wrap justify-center gap-1.5 border-t border-slate-100 pt-4">
                @foreach($instructor->certifications as $cert)
                    <span class="badge-pill bg-accent-50 text-accent-700">🎓 {{ $cert }}</span>
                @endforeach
            </div>
        @endif
    </div>
</div>

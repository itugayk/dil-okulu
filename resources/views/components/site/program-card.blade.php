@props(['program'])

@php
    $langColors = [
        'İngilizce' => 'bg-blue-50 text-blue-700',
        'Almanca' => 'bg-amber-50 text-amber-700',
        'Fransızca' => 'bg-rose-50 text-rose-700',
    ];
    $color = $langColors[$program->language] ?? 'bg-slate-100 text-slate-700';
@endphp

<div class="card card-hover group flex h-full flex-col p-6">
    <div class="flex items-start justify-between">
        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-3xl transition-transform group-hover:scale-110">
            {{ $program->icon ?: '🌍' }}
        </span>
        @if($program->exam_type)
            <span class="badge-pill bg-accent-100 text-accent-700">{{ $program->exam_type }}</span>
        @endif
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-2">
        <span class="badge-pill {{ $color }}">{{ $program->language }}</span>
        <span class="badge-pill bg-slate-100 text-slate-600">{{ $program->category }}</span>
    </div>

    <h3 class="mt-3 font-display text-xl font-bold text-slate-900">{{ $program->title }}</h3>
    <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">{{ $program->description }}</p>

    @if($program->highlights)
        <ul class="mt-4 space-y-1.5">
            @foreach(array_slice($program->highlights, 0, 3) as $highlight)
                <li class="flex items-start gap-2 text-sm text-slate-600">
                    <span class="mt-0.5 text-brand-500">✓</span> {{ $highlight }}
                </li>
            @endforeach
        </ul>
    @endif

    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
        <span class="text-sm font-semibold text-slate-500">Seviye: {{ $program->level_range }}</span>
        <a href="{{ route('register') }}?language={{ urlencode($program->language) }}" wire:navigate
           class="text-sm font-semibold text-brand-600 hover:text-brand-700">Başvur →</a>
    </div>
</div>

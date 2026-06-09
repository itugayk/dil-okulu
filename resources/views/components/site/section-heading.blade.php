@props([
    'eyebrow' => null,
    'title' => '',
    'subtitle' => null,
    'center' => true,
])

<div class="{{ $center ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
    @if($eyebrow)
        <span class="badge-pill bg-brand-50 text-brand-600">{{ $eyebrow }}</span>
    @endif
    <h2 class="mt-3 section-title">{{ $title }}</h2>
    @if($subtitle)
        <p class="mt-4 text-lg text-slate-600">{{ $subtitle }}</p>
    @endif
</div>

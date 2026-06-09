@props([
    'eyebrow' => null,
    'title' => '',
    'subtitle' => null,
])

<section class="relative overflow-hidden bg-brand-950 pt-32 pb-16 text-white sm:pt-40 sm:pb-20">
    <div class="absolute -left-16 top-10 h-64 w-64 rounded-full bg-brand-600/30 blur-3xl"></div>
    <div class="absolute right-0 top-24 h-72 w-72 rounded-full bg-accent-400/10 blur-3xl"></div>
    <div class="absolute inset-0 opacity-[0.05]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 28px 28px;"></div>

    <div class="container-x relative text-center">
        @if($eyebrow)
            <span class="badge-pill bg-white/10 text-accent-300">{{ $eyebrow }}</span>
        @endif
        <h1 class="mt-4 font-display text-4xl font-extrabold tracking-tight sm:text-5xl">{{ $title }}</h1>
        @if($subtitle)
            <p class="mx-auto mt-4 max-w-2xl text-lg text-brand-100">{{ $subtitle }}</p>
        @endif
    </div>
</section>

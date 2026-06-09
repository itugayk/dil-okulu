@props(['package'])

<div class="relative flex h-full flex-col rounded-3xl border-2 p-7 transition-all duration-300
    {{ $package->is_popular
        ? 'border-brand-500 bg-gradient-to-b from-brand-600 to-brand-700 text-white shadow-2xl shadow-brand-600/30 lg:-translate-y-3'
        : 'border-slate-100 bg-white shadow-sm hover:-translate-y-1.5 hover:shadow-xl' }}">

    @if($package->is_popular)
        <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 rounded-full bg-accent-400 px-4 py-1 text-xs font-bold text-brand-950 shadow-lg">
            ⭐ EN POPÜLER
        </span>
    @endif

    <span class="badge-pill self-start {{ $package->is_popular ? 'bg-white/15 text-white' : 'bg-brand-50 text-brand-600' }}">
        {{ $package->type }}
    </span>

    <h3 class="mt-4 font-display text-2xl font-bold {{ $package->is_popular ? 'text-white' : 'text-slate-900' }}">
        {{ $package->name }}
    </h3>
    <p class="mt-2 text-sm {{ $package->is_popular ? 'text-brand-100' : 'text-slate-600' }}">
        {{ $package->description }}
    </p>

    <div class="mt-5 flex items-end gap-1">
        <span class="font-display text-4xl font-extrabold {{ $package->is_popular ? 'text-white' : 'text-slate-900' }}">
            {{ $package->formatted_price }}
        </span>
        <span class="mb-1 text-sm {{ $package->is_popular ? 'text-brand-200' : 'text-slate-500' }}">/{{ $package->price_period }}</span>
    </div>

    <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs {{ $package->is_popular ? 'text-brand-100' : 'text-slate-500' }}">
        @if($package->lessons_info)<span>👥 {{ $package->lessons_info }}</span>@endif
        @if($package->level_recommendation)<span>📈 {{ $package->level_recommendation }}</span>@endif
    </div>

    <ul class="mt-6 flex-1 space-y-2.5">
        @foreach(($package->features ?? []) as $feature)
            <li class="flex items-start gap-2.5 text-sm {{ $package->is_popular ? 'text-brand-50' : 'text-slate-600' }}">
                <span class="mt-0.5 {{ $package->is_popular ? 'text-accent-300' : 'text-brand-500' }}">✓</span>
                {{ $feature }}
            </li>
        @endforeach
    </ul>

    <a href="{{ route('register') }}?package={{ $package->id }}" wire:navigate
       class="mt-7 {{ $package->is_popular ? 'btn-accent' : 'btn-primary' }} w-full">
        Bu Paketi Seç
    </a>
</div>

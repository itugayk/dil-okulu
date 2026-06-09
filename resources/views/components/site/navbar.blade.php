@php
    $links = [
        ['route' => 'programs', 'label' => 'Diller & Programlar'],
        ['route' => 'packages', 'label' => 'Paketler'],
        ['route' => 'level-test', 'label' => 'Seviye Testi'],
        ['route' => 'instructors', 'label' => 'Eğitmenler'],
        ['route' => 'testimonials', 'label' => 'Başarılar'],
        ['route' => 'blog', 'label' => 'Blog'],
        ['route' => 'contact', 'label' => 'İletişim'],
    ];
@endphp

<header
    x-data="{ open: false, scrolled: false }"
    @scroll.window="scrolled = window.pageYOffset > 20"
    :class="scrolled ? 'bg-white/90 shadow-sm backdrop-blur-md' : 'bg-transparent'"
    class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
>
    <nav class="container-x flex h-20 items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5" wire:navigate>
            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-600 text-lg font-extrabold text-white shadow-lg shadow-brand-600/30">L</span>
            <span class="font-display text-xl font-extrabold tracking-tight" :class="scrolled ? 'text-slate-900' : 'text-slate-900'">
                Lingua<span class="text-brand-600">.</span>
            </span>
        </a>

        <div class="hidden items-center gap-1 lg:flex">
            @foreach($links as $link)
                <a href="{{ route($link['route']) }}" wire:navigate
                   class="rounded-full px-3.5 py-2 text-sm font-medium transition-colors {{ request()->routeIs($link['route']) ? 'text-brand-700' : 'text-slate-600 hover:text-brand-600' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ route('level-test') }}" wire:navigate class="btn-ghost !px-4 !py-2.5">Ücretsiz Test</a>
            <a href="{{ route('register') }}" wire:navigate class="btn-primary !px-5 !py-2.5">Kayıt Ol</a>
        </div>

        <button @click="open = !open" class="grid h-11 w-11 place-items-center rounded-xl text-slate-700 lg:hidden" aria-label="Menü">
            <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </nav>

    <div x-show="open" x-cloak x-transition.opacity class="border-t border-slate-100 bg-white px-5 py-4 lg:hidden">
        <div class="flex flex-col gap-1">
            @foreach($links as $link)
                <a href="{{ route($link['route']) }}" wire:navigate @click="open = false"
                   class="rounded-xl px-4 py-3 text-sm font-medium {{ request()->routeIs($link['route']) ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <div class="mt-3 grid grid-cols-2 gap-2">
                <a href="{{ route('level-test') }}" wire:navigate class="btn-ghost !py-2.5">Ücretsiz Test</a>
                <a href="{{ route('register') }}" wire:navigate class="btn-primary !py-2.5">Kayıt Ol</a>
            </div>
        </div>
    </div>
</header>

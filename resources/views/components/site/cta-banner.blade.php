@props([
    'title' => 'Hazır mısın? Hadi başlayalım!',
    'text' => 'Ücretsiz seviye testini çöz veya hemen ön başvuru yap. İlk adım her zaman en kolayıdır.',
])

<section class="py-16 sm:py-20">
    <div class="container-x">
        <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-brand-600 to-brand-800 px-8 py-14 text-center text-white sm:px-16">
            <div class="absolute -left-10 -top-10 h-52 w-52 rounded-full bg-accent-400/20 blur-3xl"></div>
            <div class="relative">
                <h2 class="font-display text-3xl font-extrabold sm:text-4xl">{{ $title }}</h2>
                <p class="mx-auto mt-4 max-w-xl text-lg text-brand-100">{{ $text }}</p>
                <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('level-test') }}" wire:navigate class="btn-accent !py-4 text-base">Ücretsiz Seviye Testi</a>
                    <a href="{{ route('register') }}" wire:navigate class="btn-outline !py-4 text-base">Ön Başvuru Yap</a>
                </div>
            </div>
        </div>
    </div>
</section>

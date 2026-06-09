<x-layouts.public title="Ücretsiz Seviye Testi"
    description="Ücretsiz online seviye testi ile İngilizce seviyeni (A1-C1) keşfet ve sana özel ders paketi önerisi al.">
    <x-site.page-header
        eyebrow="🎯 Ücretsiz · 5 Dakika"
        title="Seviyeni Keşfet"
        subtitle="Birkaç soruyla CEFR seviyeni öğren, sana en uygun paketi önerelim. Hemen başla!" />

    <section class="py-16 sm:py-20">
        <div class="container-x">
            @livewire('level-test')

            <div class="mx-auto mt-16 grid max-w-3xl gap-6 sm:grid-cols-3">
                @foreach([
                    ['icon' => '⚡', 'title' => 'Hızlı', 'desc' => 'Sadece 5 dakika'],
                    ['icon' => '🎓', 'title' => 'CEFR Standardı', 'desc' => 'A1’den C1’e uluslararası seviye'],
                    ['icon' => '🎁', 'title' => 'Ücretsiz', 'desc' => 'Sonuç + paket önerisi'],
                ] as $item)
                    <div class="text-center">
                        <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-brand-50 text-2xl">{{ $item['icon'] }}</div>
                        <h3 class="mt-3 font-display font-bold text-slate-900">{{ $item['title'] }}</h3>
                        <p class="text-sm text-slate-500">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>

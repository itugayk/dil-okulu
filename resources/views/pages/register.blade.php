<x-layouts.public title="Kayıt / Ön Başvuru"
    description="Lingua Dil Akademisi ön başvuru formu. Dil ve paket seç, danışmanlarımız sana ulaşsın.">
    <x-site.page-header
        eyebrow="Kayıt / Ön Başvuru"
        title="Dil yolculuğuna başla"
        subtitle="Formu doldur, danışmanlarımız en kısa sürede seninle iletişime geçsin. Hiçbir zorunluluk yok." />

    <section class="py-16 sm:py-20">
        <div class="container-x">
            <div class="grid gap-10 lg:grid-cols-[1fr_1.4fr]">
                {{-- left: benefits --}}
                <div>
                    <h2 class="font-display text-2xl font-extrabold text-slate-900">Neden ön başvuru?</h2>
                    <ul class="mt-6 space-y-5">
                        @foreach([
                            ['🎯', 'Ücretsiz danışmanlık', 'Hedeflerine göre sana en uygun program ve paketi birlikte belirleriz.'],
                            ['📋', 'Ücretsiz seviye tespiti', 'Doğru seviyeden başlaman için ücretsiz değerlendirme.'],
                            ['💸', 'Erken kayıt avantajları', 'Ön başvuru yapanlara özel indirim ve esnek ödeme.'],
                            ['🤝', 'Bağlayıcı değil', 'Başvurun seni hiçbir şeye bağlamaz, sadece tanışırız.'],
                        ] as $item)
                            <li class="flex gap-4">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-50 text-xl">{{ $item[0] }}</span>
                                <div>
                                    <h3 class="font-semibold text-slate-900">{{ $item[1] }}</h3>
                                    <p class="mt-0.5 text-sm text-slate-600">{{ $item[2] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-8 rounded-3xl bg-brand-50 p-6">
                        <p class="text-sm text-slate-600">Seviyenden emin değil misin?</p>
                        <a href="{{ route('level-test') }}" wire:navigate class="mt-2 inline-flex font-semibold text-brand-700 hover:text-brand-800">🎯 Önce ücretsiz seviye testini çöz →</a>
                    </div>
                </div>

                {{-- right: form --}}
                <div>
                    @livewire('registration-form', array_filter(['language' => request('language'), 'package' => request('package')]))
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>

<x-layouts.public title="Ders Paketleri">
    <x-site.page-header
        eyebrow="Ders Paketleri"
        title="Bütçene ve hedefine uygun paket"
        subtitle="Bireysel, grup veya online. Tüm paketlerde ücretsiz seviye tespiti ve esnek başlangıç." />

    <section class="py-16 sm:py-20">
        <div class="container-x">
            <div class="grid items-stretch gap-6 lg:grid-cols-3">
                @foreach($packages as $package)
                    <x-site.package-card :package="$package" />
                @endforeach
            </div>

            {{-- comparison / guarantees --}}
            <div class="mt-16 grid gap-6 md:grid-cols-3">
                @foreach([
                    ['icon' => '🎯', 'title' => 'Ücretsiz Seviye Tespiti', 'desc' => 'Hangi paketi seçersen seç, doğru seviyeden başlaman için ücretsiz test.'],
                    ['icon' => '🔄', 'title' => 'Esnek Değişim', 'desc' => 'İhtiyacın değişirse paketini veya ders saatlerini kolayca güncelle.'],
                    ['icon' => '💬', 'title' => 'Konuşma Kulübü', 'desc' => 'Tüm paketlere dahil haftalık konuşma kulübüyle pratiğini artır.'],
                ] as $perk)
                    <div class="card p-6 text-center">
                        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-3xl">{{ $perk['icon'] }}</div>
                        <h3 class="mt-4 font-display text-lg font-bold text-slate-900">{{ $perk['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $perk['desc'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- FAQ --}}
            <div class="mx-auto mt-16 max-w-3xl" x-data="{ open: 0 }">
                <h3 class="text-center font-display text-2xl font-extrabold text-slate-900">Sık Sorulan Sorular</h3>
                <div class="mt-8 space-y-3">
                    @foreach([
                        ['Ödemeyi nasıl yapabilirim?', 'Kredi kartı, havale/EFT ve taksit seçenekleriyle ödeme yapabilirsin. Danışmanlarımız sürecte sana yardımcı olur.'],
                        ['Dersleri kaçırırsam ne olur?', 'Online derslerin kayıtları paketinde mevcuttur. Yüz yüze derslerde telafi imkânı sunulur.'],
                        ['Paketimi yükseltebilir miyim?', 'Evet, dilediğin zaman daha kapsamlı bir pakete geçiş yapabilirsin; fark hesaplanarak yansıtılır.'],
                        ['Seviyemi bilmiyorum, ne yapmalıyım?', 'Ücretsiz seviye testimizi çözerek başla. Sana en uygun seviye ve paketi birlikte belirleriz.'],
                    ] as $i => $faq)
                        <div class="card overflow-hidden">
                            <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left">
                                <span class="font-semibold text-slate-900">{{ $faq[0] }}</span>
                                <span class="text-brand-500 transition-transform" :class="open === {{ $i }} ? 'rotate-45' : ''">+</span>
                            </button>
                            <div x-show="open === {{ $i }}" x-collapse>
                                <p class="px-6 pb-5 text-sm leading-relaxed text-slate-600">{{ $faq[1] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-site.cta-banner />
</x-layouts.public>

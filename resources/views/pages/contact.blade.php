<x-layouts.public title="İletişim">
    <x-site.page-header
        eyebrow="İletişim"
        title="Bize ulaş"
        subtitle="Sorularını yanıtlamak ve sana yardımcı olmak için buradayız." />

    <section class="py-16 sm:py-20">
        <div class="container-x">
            <div class="grid gap-10 lg:grid-cols-[1fr_1.3fr]">
                {{-- info --}}
                <div class="space-y-6">
                    @foreach([
                        ['📍', 'Adres', 'Bağdat Caddesi No:123, Kadıköy / İstanbul'],
                        ['✉️', 'E-posta', 'merhaba@lingua-akademi.com'],
                        ['📞', 'Telefon', '+90 212 000 00 00'],
                        ['🕘', 'Çalışma Saatleri', 'Hafta içi 09:00 – 21:00 · Cumartesi 10:00 – 18:00'],
                    ] as $item)
                        <div class="card flex items-start gap-4 p-5">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-2xl">{{ $item[0] }}</span>
                            <div>
                                <h3 class="font-semibold text-slate-900">{{ $item[1] }}</h3>
                                <p class="mt-0.5 text-sm text-slate-600">{{ $item[2] }}</p>
                            </div>
                        </div>
                    @endforeach

                    <div class="overflow-hidden rounded-3xl border border-slate-100 shadow-sm">
                        <iframe
                            src="https://www.openstreetmap.org/export/embed.html?bbox=29.02%2C40.98%2C29.06%2C41.00&layer=mapnik"
                            class="h-56 w-full" loading="lazy" title="Harita"></iframe>
                    </div>
                </div>

                {{-- form --}}
                <div class="card p-6 sm:p-8">
                    <h2 class="font-display text-2xl font-bold text-slate-900">Mesaj gönder</h2>
                    <p class="mt-1 text-sm text-slate-500">Formu doldur, en kısa sürede dönüş yapalım.</p>
                    <div class="mt-6">
                        @livewire('contact-form')
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>

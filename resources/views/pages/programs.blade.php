<x-layouts.public title="Diller & Programlar">
    <x-site.page-header
        eyebrow="Diller & Programlar"
        title="Sana en uygun programı keşfet"
        subtitle="İngilizce, Almanca ve Fransızca; genel, iş ve sınav hazırlık seçenekleriyle." />

    <section class="py-16 sm:py-20">
        <div class="container-x space-y-16">
            @foreach($programs as $language => $items)
                <div>
                    <div class="mb-8 flex items-center gap-3">
                        <span class="text-3xl">{{ $items->first()->icon ?: '🌍' }}</span>
                        <h2 class="font-display text-2xl font-extrabold text-slate-900">{{ $language }}</h2>
                        <span class="h-px flex-1 bg-slate-200"></span>
                        <span class="badge-pill bg-brand-50 text-brand-600">{{ $items->count() }} program</span>
                    </div>
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($items as $program)
                            <x-site.program-card :program="$program" />
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <x-site.cta-banner />
</x-layouts.public>

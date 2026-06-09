<x-layouts.public title="Eğitmenler">
    <x-site.page-header
        eyebrow="Eğitmenler"
        title="Uzman kadromuzla tanış"
        subtitle="Anadili ve sertifikalı eğitmenlerimiz, seni hedefine ulaştırmak için burada." />

    <section class="py-16 sm:py-20">
        <div class="container-x">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($instructors as $instructor)
                    <x-site.instructor-card :instructor="$instructor" />
                @endforeach
            </div>
        </div>
    </section>

    <x-site.cta-banner
        title="Eğitmenlerimizle tanışmaya hazır mısın?"
        text="Ön başvurunu yap, sana en uygun eğitmen ve programı birlikte belirleyelim." />
</x-layouts.public>

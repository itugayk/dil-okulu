<x-layouts.public title="Başarı Hikayeleri">
    <x-site.page-header
        eyebrow="Başarı & Referanslar"
        title="Onlar başardı, sıra sende"
        subtitle="Öğrencilerimizin gerçek hikayeleri ve ulaştıkları başarılar." />

    <section class="py-16 sm:py-20">
        <div class="container-x">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($testimonials as $testimonial)
                    <x-site.testimonial-card :testimonial="$testimonial" />
                @endforeach
            </div>
        </div>
    </section>

    <x-site.cta-banner
        title="Bir sonraki başarı hikayesi senin olsun"
        text="Ücretsiz seviye testiyle başla, hedefine giden yolda ilk adımı at." />
</x-layouts.public>

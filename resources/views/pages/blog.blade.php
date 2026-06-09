<x-layouts.public title="Blog">
    <x-site.page-header
        eyebrow="Blog"
        title="Dil öğrenme rehberi"
        subtitle="İpuçları, sınav stratejileri, motivasyon ve daha fazlası." />

    <section class="py-16 sm:py-20">
        <div class="container-x">
            @if($posts->isEmpty())
                <p class="text-center text-slate-500">Henüz yazı eklenmedi.</p>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($posts as $post)
                        <x-site.blog-card :post="$post" />
                    @endforeach
                </div>
                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>

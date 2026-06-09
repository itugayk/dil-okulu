<x-layouts.public :title="$post->title" :description="$post->excerpt">
    <article>
        {{-- header --}}
        <header class="relative overflow-hidden bg-brand-950 pt-32 pb-16 text-white sm:pt-40">
            <div class="absolute -left-16 top-10 h-64 w-64 rounded-full bg-brand-600/30 blur-3xl"></div>
            <div class="absolute right-0 top-24 h-72 w-72 rounded-full bg-accent-400/10 blur-3xl"></div>
            <div class="container-x relative max-w-3xl">
                @if($post->category)
                    <span class="badge-pill bg-white/10 text-accent-300">{{ $post->category }}</span>
                @endif
                <h1 class="mt-4 font-display text-3xl font-extrabold leading-tight sm:text-4xl">{{ $post->title }}</h1>
                <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-brand-200">
                    <span>✍️ {{ $post->author }}</span>
                    <span>·</span>
                    <span>{{ optional($post->published_at)->translatedFormat('d F Y') }}</span>
                    <span>·</span>
                    <span>{{ $post->reading_minutes }} dk okuma</span>
                </div>
            </div>
        </header>

        <div class="container-x max-w-3xl py-14">
            @if($post->cover_image)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($post->cover_image) }}" alt="{{ $post->title }}"
                     class="mb-10 w-full rounded-3xl object-cover shadow-lg">
            @endif

            @if($post->excerpt)
                <p class="mb-8 border-l-4 border-brand-400 bg-brand-50/50 px-5 py-4 text-lg font-medium text-slate-700">{{ $post->excerpt }}</p>
            @endif

            <div class="article">
                {!! \Illuminate\Support\Str::markdown($post->body ?? '') !!}
            </div>

            <div class="mt-12 flex items-center justify-between border-t border-slate-100 pt-8">
                <a href="{{ route('blog') }}" wire:navigate class="btn-ghost">← Tüm yazılar</a>
                <a href="{{ route('level-test') }}" wire:navigate class="btn-primary">Seviye Testini Çöz</a>
            </div>
        </div>
    </article>

    @if($related->isNotEmpty())
        <section class="bg-slate-50 py-16">
            <div class="container-x">
                <h2 class="mb-8 font-display text-2xl font-extrabold text-slate-900">İlgini çekebilir</h2>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach($related as $rel)
                        <x-site.blog-card :post="$rel" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.public>

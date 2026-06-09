<x-layouts.public>
    {{-- ============ HERO ============ --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-brand-950 via-brand-900 to-brand-800 pt-28 pb-20 text-white sm:pt-36 sm:pb-28">
        <div class="absolute -left-20 top-20 h-72 w-72 rounded-full bg-brand-500/30 blur-3xl"></div>
        <div class="absolute right-0 top-40 h-80 w-80 rounded-full bg-accent-400/20 blur-3xl"></div>
        <div class="absolute inset-0 opacity-[0.06]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 32px 32px;"></div>

        {{-- floating language bubbles --}}
        <div class="pointer-events-none absolute inset-0 hidden lg:block">
            <span class="animate-float absolute left-[8%] top-[30%] rounded-2xl bg-white/10 px-4 py-2 text-sm font-semibold backdrop-blur" style="animation-delay: -1s">Hello 👋</span>
            <span class="animate-float absolute right-[10%] top-[24%] rounded-2xl bg-white/10 px-4 py-2 text-sm font-semibold backdrop-blur" style="animation-delay: -3s">Bonjour 🇫🇷</span>
            <span class="animate-float absolute right-[18%] bottom-[20%] rounded-2xl bg-white/10 px-4 py-2 text-sm font-semibold backdrop-blur" style="animation-delay: -2s">Hallo 🇩🇪</span>
        </div>

        <div class="container-x relative">
            <div class="mx-auto max-w-3xl text-center">
                <span class="badge-pill bg-white/10 text-accent-300">🌍 Türkiye’nin modern dil okulu</span>
                <h1 class="mt-5 font-display text-4xl font-extrabold leading-tight tracking-tight sm:text-6xl">
                    Yeni bir dil,<br><span class="bg-gradient-to-r from-accent-300 to-accent-400 bg-clip-text text-transparent">yeni bir dünya.</span>
                </h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg text-brand-100">
                    İngilizce, Almanca ve Fransızca; genel, iş ve sınav hazırlık (IELTS, TOEFL, YDS) programlarıyla
                    online ve yüz yüze. Önce seviyeni keşfet, sana özel yolculuğa başla.
                </p>
                <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('level-test') }}" wire:navigate class="btn-accent w-full !py-4 text-base sm:w-auto">🎯 Ücretsiz Seviye Testi</a>
                    <a href="{{ route('register') }}" wire:navigate class="btn-outline w-full !py-4 text-base sm:w-auto">Hemen Kayıt Ol</a>
                </div>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-brand-200">
                    <span>✓ Anadili eğitmenler</span>
                    <span>✓ Esnek saatler</span>
                    <span>✓ Sertifikalı programlar</span>
                </div>
            </div>
        </div>

        <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-white to-transparent"></div>
    </section>

    {{-- ============ STATS / COUNTERS ============ --}}
    <section class="relative -mt-2 bg-white">
        <div class="container-x">
            <div class="grid grid-cols-2 gap-4 rounded-3xl border border-slate-100 bg-white p-6 shadow-xl shadow-brand-600/5 sm:p-8 lg:grid-cols-4"
                 x-data="{ shown: false }" x-intersect.once="shown = true">
                @php
                    $stats = [
                        ['value' => 12000, 'suffix' => '+', 'label' => 'Mutlu öğrenci', 'icon' => '🎓'],
                        ['value' => 98, 'suffix' => '%', 'label' => 'Memnuniyet oranı', 'icon' => '⭐'],
                        ['value' => 45, 'suffix' => '+', 'label' => 'Uzman eğitmen', 'icon' => '👩‍🏫'],
                        ['value' => 3, 'suffix' => '', 'label' => 'Dil · Sınırsız fırsat', 'icon' => '🌍'],
                    ];
                @endphp
                @foreach($stats as $stat)
                    <div class="text-center">
                        <div class="text-3xl">{{ $stat['icon'] }}</div>
                        <div class="mt-2 font-display text-3xl font-extrabold text-brand-700 sm:text-4xl">
                            <span x-data="{ n: 0 }" x-init="$watch('shown', v => { if(v){ let t=setInterval(()=>{ n+=Math.ceil({{ $stat['value'] }}/40); if(n>={{ $stat['value'] }}){n={{ $stat['value'] }};clearInterval(t)} }, 30) } })" x-text="n.toLocaleString('tr-TR')">0</span>{{ $stat['suffix'] }}
                        </div>
                        <p class="mt-1 text-sm font-medium text-slate-500">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ DİLLER & PROGRAMLAR ============ --}}
    <section class="py-20 sm:py-24">
        <div class="container-x">
            <x-site.section-heading
                eyebrow="Diller & Programlar"
                title="Hedefine uygun programı seç"
                subtitle="Genel dil eğitiminden iş diline, uluslararası sınav hazırlığına kadar her ihtiyaca özel programlar." />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($featuredPrograms as $program)
                    <x-site.program-card :program="$program" />
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('programs') }}" wire:navigate class="btn-ghost">Tüm programları gör →</a>
            </div>
        </div>
    </section>

    {{-- ============ NEDEN BİZ ============ --}}
    <section class="bg-slate-50 py-20 sm:py-24">
        <div class="container-x">
            <x-site.section-heading
                eyebrow="Neden Lingua?"
                title="Çünkü öğrenmek keyifli olmalı"
                subtitle="Modern metodlar, motive edici ortam ve sana özel yaklaşımla dili gerçekten kullanmaya başla." />

            <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @php
                    $features = [
                        ['icon' => '🗣️', 'title' => 'Konuşma Odaklı', 'desc' => 'İlk dersten itibaren konuşmaya başla. Teoriden çok pratik, ezberden çok iletişim.'],
                        ['icon' => '👩‍🏫', 'title' => 'Uzman Eğitmenler', 'desc' => 'Anadili ve sertifikalı (CELTA, DELTA, Goethe) eğitmenlerle kaliteli eğitim.'],
                        ['icon' => '💻', 'title' => 'Online + Yüz Yüze', 'desc' => 'İster evinden ister sınıfta. Esnek saatler ve ders kayıtlarıyla kaçırma.'],
                        ['icon' => '📊', 'title' => 'Ölçülebilir İlerleme', 'desc' => 'Seviye testleri ve düzenli geri bildirimle gelişimini net olarak gör.'],
                    ];
                @endphp
                @foreach($features as $feature)
                    <div class="card card-hover p-6">
                        <div class="grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-3xl">{{ $feature['icon'] }}</div>
                        <h3 class="mt-5 font-display text-lg font-bold text-slate-900">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ DERS PAKETLERİ ============ --}}
    <section class="py-20 sm:py-24">
        <div class="container-x">
            <x-site.section-heading
                eyebrow="Ders Paketleri"
                title="Sana uygun bir paket mutlaka var"
                subtitle="Bireysel, grup veya online — bütçene ve hedefine göre seç. Tüm paketlerde ücretsiz seviye tespiti." />

            <div class="mt-14 grid items-stretch gap-6 lg:grid-cols-3">
                @foreach($packages as $package)
                    <x-site.package-card :package="$package" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ EĞİTMENLER ============ --}}
    <section class="bg-slate-50 py-20 sm:py-24">
        <div class="container-x">
            <x-site.section-heading
                eyebrow="Eğitmenler"
                title="Yolculuğunda yanında olacak ekip"
                subtitle="Alanında uzman, motive edici ve sana ilham verecek eğitmenlerle tanış." />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($instructors as $instructor)
                    <x-site.instructor-card :instructor="$instructor" />
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('instructors') }}" wire:navigate class="btn-ghost">Tüm eğitmenler →</a>
            </div>
        </div>
    </section>

    {{-- ============ ÖĞRENCİ BAŞARILARI ============ --}}
    @if($testimonials->isNotEmpty())
    <section class="py-20 sm:py-24">
        <div class="container-x">
            <x-site.section-heading
                eyebrow="Öğrenci Başarıları"
                title="Onlar başardı, sıra sende"
                subtitle="Hedeflerine ulaşan öğrencilerimizin gerçek hikayeleri." />

            <div class="mt-12 grid gap-6 lg:grid-cols-3">
                @foreach($testimonials as $testimonial)
                    <x-site.testimonial-card :testimonial="$testimonial" />
                @endforeach
            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('testimonials') }}" wire:navigate class="btn-ghost">Tüm başarı hikayeleri →</a>
            </div>
        </div>
    </section>
    @endif

    {{-- ============ BLOG ============ --}}
    @if($posts->isNotEmpty())
    <section class="bg-slate-50 py-20 sm:py-24">
        <div class="container-x">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <x-site.section-heading :center="false"
                    eyebrow="Blog"
                    title="Dil öğrenme rehberi"
                    subtitle="İpuçları, sınav stratejileri ve motivasyon yazıları." />
                <a href="{{ route('blog') }}" wire:navigate class="btn-ghost">Tüm yazılar →</a>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach($posts as $post)
                    <x-site.blog-card :post="$post" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ============ FINAL CTA ============ --}}
    <section class="py-20 sm:py-24">
        <div class="container-x">
            <div class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-brand-600 to-brand-800 px-8 py-14 text-center text-white sm:px-16 sm:py-20">
                <div class="absolute -left-10 -top-10 h-52 w-52 rounded-full bg-accent-400/20 blur-3xl"></div>
                <div class="absolute -bottom-16 right-0 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
                <div class="relative">
                    <h2 class="font-display text-3xl font-extrabold sm:text-4xl">Hayalindeki dile bugün başla 🚀</h2>
                    <p class="mx-auto mt-4 max-w-xl text-lg text-brand-100">
                        Ücretsiz seviye testini çöz, sana özel paket önerisini al ve ilk adımı at. Hiçbir zorunluluk yok.
                    </p>
                    <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <a href="{{ route('level-test') }}" wire:navigate class="btn-accent !py-4 text-base">Ücretsiz Seviye Testi</a>
                        <a href="{{ route('register') }}" wire:navigate class="btn-outline !py-4 text-base">Ön Başvuru Yap</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>

<div class="mx-auto w-full max-w-3xl">
    {{-- INTRO --}}
    @if($step === 'intro')
        <div class="card p-8 sm:p-10">
            <div class="mb-6 inline-flex items-center gap-2 rounded-full bg-brand-50 px-4 py-1.5 text-sm font-semibold text-brand-700">
                ⏱️ Yaklaşık 5 dakika · {{ $this->questions->count() }} soru
            </div>
            <h2 class="section-title">Ücretsiz Seviye Testine Başla</h2>
            <p class="mt-3 text-slate-600">
                Birkaç bilgiyle başlayalım. Test sonunda <strong class="text-brand-700">CEFR seviyeni (A1–C1)</strong> ve sana en uygun ders paketini öğreneceksin. Sonuç ayrıca e-postana gönderilecek.
            </p>

            <form wire:submit="start" class="mt-8 space-y-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Adın Soyadın</label>
                        <input type="text" wire:model="name" class="field-input" placeholder="Örn: Ayşe Yılmaz">
                        @error('name') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="field-label">E-posta</label>
                        <input type="email" wire:model="email" class="field-input" placeholder="ornek@eposta.com">
                        @error('email') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div>
                    <label class="field-label">Hangi dilde test çözmek istersin?</label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach(['İngilizce' => '🇬🇧', 'Almanca' => '🇩🇪', 'Fransızca' => '🇫🇷'] as $lang => $flag)
                            <button type="button" wire:click="$set('language', '{{ $lang }}')"
                                class="rounded-2xl border-2 px-4 py-4 text-center transition {{ $language === $lang ? 'border-brand-500 bg-brand-50 text-brand-700' : 'border-slate-200 text-slate-600 hover:border-brand-300' }}">
                                <span class="block text-2xl">{{ $flag }}</span>
                                <span class="mt-1 block text-sm font-semibold">{{ $lang }}</span>
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-2 text-xs text-slate-400">Not: Demo soruları İngilizce için hazırlanmıştır.</p>
                </div>
                <button type="submit" class="btn-primary w-full !py-4 text-base">
                    Teste Başla →
                </button>
            </form>
        </div>

    {{-- QUIZ --}}
    @elseif($step === 'quiz')
        @php
            $questions = $this->questions;
            $total = $questions->count();
            $q = $questions[$current];
            $progress = (int) round((($current) / max($total,1)) * 100);
            $answered = collect($answers)->keys()->count();
        @endphp
        <div class="card overflow-hidden">
            {{-- progress --}}
            <div class="border-b border-slate-100 bg-slate-50/60 px-6 py-4 sm:px-8">
                <div class="flex items-center justify-between text-sm font-medium text-slate-500">
                    <span>Soru {{ $current + 1 }} / {{ $total }}</span>
                    <span>{{ $answered }} cevaplandı</span>
                </div>
                <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                    <div class="h-full rounded-full bg-gradient-to-r from-brand-500 to-accent-400 transition-all duration-300" style="width: {{ max($progress, 4) }}%"></div>
                </div>
            </div>

            <div class="p-6 sm:p-10" wire:key="q-{{ $q->id }}">
                <span class="badge-pill bg-accent-100 text-accent-700">{{ $q->level }} seviyesi</span>
                <h3 class="mt-4 font-display text-2xl font-bold text-slate-900">{{ $q->question }}</h3>

                <div class="mt-6 space-y-3">
                    @foreach($q->options as $i => $option)
                        @php $selected = ($answers[$q->id] ?? null) === $i; @endphp
                        <button type="button" wire:click="choose({{ $q->id }}, {{ $i }})"
                            class="flex w-full items-center gap-4 rounded-2xl border-2 px-5 py-4 text-left transition {{ $selected ? 'border-brand-500 bg-brand-50' : 'border-slate-200 hover:border-brand-300 hover:bg-slate-50' }}">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border-2 text-sm font-bold {{ $selected ? 'border-brand-500 bg-brand-500 text-white' : 'border-slate-300 text-slate-500' }}">
                                {{ chr(65 + $i) }}
                            </span>
                            <span class="font-medium text-slate-800">{{ $option }}</span>
                        </button>
                    @endforeach
                </div>

                <div class="mt-8 flex items-center justify-between gap-3">
                    <button type="button" wire:click="prev" @disabled($current === 0)
                        class="btn-ghost {{ $current === 0 ? 'opacity-40' : '' }}">← Önceki</button>

                    @if($current < $total - 1)
                        <button type="button" wire:click="next" @disabled(!isset($answers[$q->id]))
                            class="btn-primary {{ !isset($answers[$q->id]) ? 'opacity-40' : '' }}">Sonraki →</button>
                    @else
                        <button type="button" wire:click="finish" wire:loading.attr="disabled" @disabled(!isset($answers[$q->id]))
                            class="btn-accent {{ !isset($answers[$q->id]) ? 'opacity-40' : '' }}">
                            <span wire:loading.remove wire:target="finish">Sonucu Gör 🎉</span>
                            <span wire:loading wire:target="finish">Hesaplanıyor…</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

    {{-- RESULT --}}
    @elseif($step === 'result' && $result)
        <div class="card overflow-hidden">
            <div class="relative bg-gradient-to-br from-brand-600 to-brand-800 p-8 text-center text-white sm:p-12">
                <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-accent-400/20 blur-2xl"></div>
                <p class="text-sm font-semibold uppercase tracking-widest text-brand-200">Seviyen</p>
                <div class="mt-2 font-display text-7xl font-extrabold">{{ $result['code'] }}</div>
                <p class="mt-1 text-xl font-semibold text-accent-300">{{ $result['label'] }}</p>
                <p class="mt-4 text-brand-100">{{ $result['correct'] }}/{{ $result['total'] }} doğru · %{{ $result['percentage'] }} başarı</p>
            </div>

            <div class="p-8 sm:p-10">
                <h3 class="font-display text-2xl font-bold text-slate-900">{{ $result['headline'] }}</h3>
                <p class="mt-3 text-slate-600">{{ $result['advice'] }}</p>

                @if($recommendedPackage)
                    <div class="mt-8 rounded-3xl border-2 border-brand-100 bg-brand-50/50 p-6">
                        <p class="text-sm font-semibold text-brand-600">SANA ÖNERDİĞİMİZ PAKET</p>
                        <div class="mt-2 flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <h4 class="font-display text-xl font-bold text-slate-900">{{ $recommendedPackage->name }}</h4>
                                <p class="mt-1 text-sm text-slate-600">{{ $recommendedPackage->lessons_info }}</p>
                            </div>
                            <div class="text-right">
                                <span class="font-display text-3xl font-extrabold text-brand-700">{{ $recommendedPackage->formatted_price }}</span>
                                <span class="text-sm text-slate-500">/{{ $recommendedPackage->price_period }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('register') }}{{ $recommendedPackage ? '?package='.$recommendedPackage->id.'&language='.urlencode($language) : '' }}"
                       wire:navigate class="btn-primary flex-1 !py-4">Hemen Kayıt Ol</a>
                    <button type="button" wire:click="restart" class="btn-ghost flex-1 !py-4">Testi Tekrarla</button>
                </div>

                <p class="mt-5 text-center text-sm text-slate-400">
                    📧 Sonucun <strong class="text-slate-600">{{ $email }}</strong> adresine de gönderildi.
                </p>
            </div>
        </div>
    @endif
</div>

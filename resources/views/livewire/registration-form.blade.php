<div>
    @if($submitted)
        <div class="card p-8 text-center sm:p-12">
            <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-green-100 text-3xl">✅</div>
            <h3 class="mt-5 font-display text-2xl font-bold text-slate-900">Başvurun alındı!</h3>
            <p class="mt-3 text-slate-600">Teşekkürler! Danışmanlarımız en kısa sürede seninle iletişime geçecek. Onay e-postanı kontrol etmeyi unutma.</p>
            <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('level-test') }}" wire:navigate class="btn-ghost">Bu arada seviye testini çöz</a>
                <button wire:click="$set('submitted', false)" class="btn-primary">Yeni Başvuru</button>
            </div>
        </div>
    @else
        <form wire:submit="submit" class="card p-6 sm:p-8">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="field-label">Ad Soyad *</label>
                    <input type="text" wire:model="name" class="field-input" placeholder="Ayşe Yılmaz">
                    @error('name') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="field-label">E-posta *</label>
                    <input type="email" wire:model="email" class="field-input" placeholder="ornek@eposta.com">
                    @error('email') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="field-label">Telefon *</label>
                    <input type="text" wire:model="phone" class="field-input" placeholder="0 5XX XXX XX XX">
                    @error('phone') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="field-label">İlgilendiğin Dil *</label>
                    <select wire:model.live="language" class="field-input">
                        <option value="">Seçiniz</option>
                        <option value="İngilizce">🇬🇧 İngilizce</option>
                        <option value="Almanca">🇩🇪 Almanca</option>
                        <option value="Fransızca">🇫🇷 Fransızca</option>
                    </select>
                    @error('language') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="field-label">Program</label>
                    <select wire:model="program_id" class="field-input">
                        <option value="">Fark etmez / Emin değilim</option>
                        @foreach($this->programs as $program)
                            <option value="{{ $program->id }}">{{ $program->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label">Paket</label>
                    <select wire:model="package_id" class="field-input">
                        <option value="">Danışmanla belirleyeceğim</option>
                        @foreach($this->packages as $package)
                            <option value="{{ $package->id }}">{{ $package->name }} — {{ $package->formatted_price }}/{{ $package->price_period }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="field-label">Ders Tercihi *</label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach(['Online','Yüz yüze','Karma'] as $mode)
                            <button type="button" wire:click="$set('preferred_mode', '{{ $mode }}')"
                                class="rounded-xl border-2 px-4 py-3 text-sm font-semibold transition {{ $preferred_mode === $mode ? 'border-brand-500 bg-brand-50 text-brand-700' : 'border-slate-200 text-slate-600 hover:border-brand-300' }}">
                                {{ $mode }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <label class="field-label">Mesajın (opsiyonel)</label>
                    <textarea wire:model="message" rows="3" class="field-input" placeholder="Hedeflerin, uygun saatlerin veya sorularını yazabilirsin."></textarea>
                </div>
            </div>

            <button type="submit" wire:loading.attr="disabled" class="btn-primary mt-7 w-full !py-4 text-base">
                <span wire:loading.remove wire:target="submit">Ön Başvurumu Gönder</span>
                <span wire:loading wire:target="submit">Gönderiliyor…</span>
            </button>
            <p class="mt-3 text-center text-xs text-slate-400">Başvurun seni hiçbir şeye bağlamaz; sadece doğru programı birlikte planlarız.</p>
        </form>
    @endif
</div>

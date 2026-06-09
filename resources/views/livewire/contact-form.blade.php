<div>
    @if($submitted)
        <div class="rounded-3xl bg-green-50 p-8 text-center">
            <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-green-100 text-2xl">✅</div>
            <h3 class="mt-4 font-display text-xl font-bold text-slate-900">Mesajın bize ulaştı!</h3>
            <p class="mt-2 text-slate-600">En kısa sürede sana dönüş yapacağız.</p>
            <button wire:click="$set('submitted', false)" class="btn-ghost mt-5">Yeni Mesaj Gönder</button>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="field-label">Ad Soyad *</label>
                    <input type="text" wire:model="name" class="field-input" placeholder="Adın Soyadın">
                    @error('name') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="field-label">E-posta *</label>
                    <input type="email" wire:model="email" class="field-input" placeholder="ornek@eposta.com">
                    @error('email') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            </div>
            <div>
                <label class="field-label">Telefon</label>
                <input type="text" wire:model="phone" class="field-input" placeholder="0 5XX XXX XX XX">
            </div>
            <div>
                <label class="field-label">Mesajın *</label>
                <textarea wire:model="message" rows="5" class="field-input" placeholder="Sormak istediğin her şeyi yazabilirsin."></textarea>
                @error('message') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
            <button type="submit" wire:loading.attr="disabled" class="btn-primary w-full !py-4">
                <span wire:loading.remove wire:target="submit">Mesaj Gönder</span>
                <span wire:loading wire:target="submit">Gönderiliyor…</span>
            </button>
        </form>
    @endif
</div>

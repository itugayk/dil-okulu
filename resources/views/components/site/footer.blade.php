<footer class="relative mt-24 overflow-hidden bg-brand-950 text-slate-300">
    <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-brand-600/20 blur-3xl"></div>
    <div class="absolute -bottom-24 left-10 h-72 w-72 rounded-full bg-accent-400/10 blur-3xl"></div>

    <div class="container-x relative py-16">
        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-600 text-lg font-extrabold text-white">L</span>
                    <span class="font-display text-xl font-extrabold text-white">Lingua<span class="text-accent-400">.</span></span>
                </a>
                <p class="mt-4 text-sm leading-relaxed text-slate-400">
                    Dil öğrenmeyi modern, motive edici ve uluslararası bir deneyime dönüştürüyoruz. İngilizce, Almanca, Fransızca.
                </p>
                <div class="mt-5 flex gap-3">
                    @foreach(['instagram','facebook','youtube'] as $social)
                        <a href="#" class="grid h-10 w-10 place-items-center rounded-xl bg-white/5 text-slate-300 transition hover:bg-brand-600 hover:text-white">
                            <span class="text-xs font-semibold uppercase">{{ substr($social,0,2) }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h4 class="font-display text-sm font-bold uppercase tracking-wider text-white">Programlar</h4>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('programs') }}" wire:navigate class="hover:text-accent-400">Genel Dil Eğitimi</a></li>
                    <li><a href="{{ route('programs') }}" wire:navigate class="hover:text-accent-400">İş İngilizcesi</a></li>
                    <li><a href="{{ route('programs') }}" wire:navigate class="hover:text-accent-400">IELTS / TOEFL / YDS</a></li>
                    <li><a href="{{ route('packages') }}" wire:navigate class="hover:text-accent-400">Ders Paketleri</a></li>
                    <li><a href="{{ route('level-test') }}" wire:navigate class="hover:text-accent-400">Ücretsiz Seviye Testi</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-display text-sm font-bold uppercase tracking-wider text-white">Kurumsal</h4>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('instructors') }}" wire:navigate class="hover:text-accent-400">Eğitmenlerimiz</a></li>
                    <li><a href="{{ route('testimonials') }}" wire:navigate class="hover:text-accent-400">Başarı Hikayeleri</a></li>
                    <li><a href="{{ route('blog') }}" wire:navigate class="hover:text-accent-400">Blog</a></li>
                    <li><a href="{{ route('register') }}" wire:navigate class="hover:text-accent-400">Ön Başvuru</a></li>
                    <li><a href="{{ route('contact') }}" wire:navigate class="hover:text-accent-400">İletişim</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-display text-sm font-bold uppercase tracking-wider text-white">İletişim</h4>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li>📍 Bağdat Caddesi No:123, İstanbul</li>
                    <li>✉️ <a href="mailto:merhaba@lingua-akademi.com" class="hover:text-accent-400">merhaba@lingua-akademi.com</a></li>
                    <li>📞 <a href="tel:+902120000000" class="hover:text-accent-400">+90 212 000 00 00</a></li>
                    <li class="pt-1">🕘 Hafta içi 09:00 – 21:00</li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 text-sm text-slate-400 sm:flex-row">
            <p>© {{ date('Y') }} Lingua Dil Akademisi. Tüm hakları saklıdır.</p>
            <p class="text-slate-500">Türkiye’nin modern dil okulu 🌍</p>
        </div>
    </div>
</footer>

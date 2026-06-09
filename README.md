# Lingua Dil Akademisi 🌍

Modern, enerjik bir **yabancı dil okulu** demo sitesi — İngilizce, Almanca, Fransızca;
genel / iş / sınav hazırlık (IELTS, TOEFL, YDS), online + yüz yüze.

**Stack:** Laravel 12 · Filament 3 · Livewire 3 · Tailwind CSS v4 · Alpine.js

🔗 **Demo:** https://dil-okulu.demo.dijifa.com  ·  **Panel:** `/admin`

---

## ✨ Öne Çıkanlar

- **İnteraktif Seviye Testi** (Livewire): DB'den gelen sorular → skor → CEFR seviyesi (A1–C1)
  → uygun paket önerisi → sonuç e-postası + kayıt yönlendirme.
- **Kayıt / Ön Başvuru formu** (Livewire): dil + program + paket seçimi → DB kaydı + onay e-postası.
- **İletişim formu** (Livewire) → DB kaydı.
- **Filament Admin Panel:** Seviye testi soruları, programlar, paketler (fiyat/kontenjan),
  eğitmenler, başvurular ve blog için tam CRUD + istatistik panosu.
- **Public sayfalar:** Ana Sayfa, Diller & Programlar, Ders Paketleri, Seviye Testi,
  Eğitmenler, Başarı/Referanslar, Blog, Kayıt, İletişim.
- **SEO:** `EducationalOrganization` / `LanguageSchool` JSON-LD.

## 🎨 Marka

- Palet: canlı mavi `#2563eb` + enerjik sarı/turuncu `#fbbf24` + beyaz
- Başlık fontu: Plus Jakarta Sans · Gövde: Inter

## 🚀 Yerel Kurulum

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build        # veya: npm run dev
php artisan serve
```

Admin: `admin@lingua.test` / `password`

## 🐳 Docker / Coolify

Tek container (PHP-FPM + Nginx + Supervisor). Ayrıntılar için [COOLIFY.md](COOLIFY.md).

```bash
docker compose up --build
# http://localhost:8080
```

## 🗂️ Veri Modeli

`Program` · `Package` · `Instructor` · `TestQuestion` · `Application` · `BlogPost` · `Testimonial`

Seviye testi puanlama mantığı: `app/Support/LevelResult.php`.

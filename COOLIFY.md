# Coolify Deploy — Lingua Dil Akademisi

Bu demo, **tek container** (PHP-FPM + Nginx + Supervisor) olarak Dockerfile ile dağıtılır.
Veritabanı varsayılan olarak **SQLite**'tır; migration ve demo verisi container ilk açılışta
otomatik yüklenir (`docker/entrypoint.sh`).

- **Repo:** `itugayk/dil-okulu`
- **Branch:** `demo/dil-okulu`
- **Domain:** `https://dil-okulu.demo.dijifa.com`

## 1. Coolify'da Uygulama Oluştur

1. Coolify panelinde ilgili proje/environment içinde **+ New Resource → Application**.
2. Kaynak: **Public/Private GitHub Repository** → `itugayk/dil-okulu`, branch **`demo/dil-okulu`**.
3. Build Pack: **Dockerfile** (kök dizindeki `Dockerfile` otomatik bulunur).
4. **Port:** `80` (container içi nginx 80 dinler).
5. Domain: `dil-okulu.demo.dijifa.com` (Coolify SSL'i otomatik alır).
6. Health Check Path: `/up`

## 2. Environment Değişkenleri

Coolify → Application → **Environment Variables** kısmına ekleyin:

```env
APP_NAME=Lingua Dil Akademisi
APP_ENV=production
APP_KEY=base64:SV1IL5OD4PGh60pU8o3nNvwa3rswJRvkb/qSjl4j8qE=
APP_DEBUG=false
APP_URL=https://dil-okulu.demo.dijifa.com
APP_LOCALE=tr
APP_TIMEZONE=Europe/Istanbul

LOG_CHANNEL=stderr
LOG_LEVEL=warning

DB_CONNECTION=sqlite

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public

MAIL_MAILER=log

RUN_MIGRATIONS=true
RUN_SEED=true
```

> `APP_KEY` üretmek isterseniz: `php artisan key:generate --show`

## 3. (Opsiyonel) Kalıcı Veri

Demo her redeploy'da temiz veriyle başlar. Verinin kalıcı olması için Coolify → **Storages**:

- `…/var/www/html/database` → SQLite dosyası kalıcı olur
- `…/var/www/html/storage/app/public` → yüklenen görseller kalıcı olur

## 4. Deploy

**Deploy** butonuna basın. İlk açılışta entrypoint:
`migrate --force` → boşsa `db:seed` → `config/route/view cache`.

## 5. Yönetim Paneli

- URL: `https://dil-okulu.demo.dijifa.com/admin`
- E-posta: `admin@lingua.test`
- Şifre: `password`

> Güvenlik için demo sonrası admin şifresini değiştirin.

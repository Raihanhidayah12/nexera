# NEXERA

Website company profile dan panel admin untuk mengelola tampilan landing page **NEXERA** — digital agency dengan fokus pada pengalaman digital yang premium, modern, dan mudah dirawat.

Landing page memakai dark theme dengan aksen violet/cyan, tipografi display, animasi scroll, form kontak, serta kontrol visibilitas section lewat database.

---

## Daftar isi

- [Fitur](#fitur)
- [Tech stack](#tech-stack)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Menjalankan development](#menjalankan-development)
- [Routes](#routes)
- [Landing page — section & UI](#landing-page--section--ui)
- [Form kontak](#form-kontak)
- [Design system](#design-system)
- [Admin panel](#admin-panel)
- [Struktur proyek](#struktur-proyek)
- [Konfigurasi environment](#konfigurasi-environment)
- [Kustomisasi](#kustomisasi)
- [Perintah berguna](#perintah-berguna)
- [Troubleshooting](#troubleshooting)
- [Lisensi](#lisensi)

---

## Fitur

### Landing page (publik)

| Area | Keterangan |
|------|------------|
| **Hero** | Layout 2 kolom (desktop), badge ketersediaan, headline gradient, CTA, statistik animasi (50+, 8+, 98%), strip industri |
| **Features** | Grid bento (kartu lebar + standar), glass cards dengan hover glow |
| **Services** | 6 layanan dengan nomor dekoratif (01–06) dan ikon |
| **Portfolio** | Grid proyek, filter kategori (Semua / UX / Web / Branding), overlay “Lihat studi kasus” |
| **Testimonials** | Carousel horizontal + snap di mobile, grid 3 kolom di desktop |
| **Kontak** | Form (nama, email, budget, pesan) + kartu email/telepon + tombol WhatsApp |
| **Footer** | Navigasi, layanan, sosial media |
| **WhatsApp FAB** | Tombol floating kanan bawah |

**Interaksi & aksesibilitas**

- Scroll reveal (`Intersection Observer`) dengan stagger
- Navbar sticky dengan blur; state `is-scrolled` saat scroll
- Menu mobile full-screen + backdrop
- Active nav link mengikuti section yang sedang terlihat
- Parallax halus pada hero mesh (dinonaktifkan jika `prefers-reduced-motion`)
- Filter portfolio dengan `aria-live` untuk pembaca layar
- Dukungan `prefers-reduced-motion` di CSS dan JavaScript

**Kontrol section**

- Setiap section bisa diaktif/nonaktif lewat model `HomeSetting` di database
- Jika belum ada record, default dibuat otomatis saat pertama kali membuka `/`

### Admin

| Fitur | Keterangan |
|-------|------------|
| Login / logout | Autentikasi user Laravel |
| Dashboard | `/admin` |
| Home settings | Toggle visibilitas section homepage |
| CMS (placeholder) | Halaman per-section untuk pengembangan konten dinamis |

---

## Tech stack

| Layer | Teknologi |
|-------|-----------|
| Backend | PHP 8.2+, Laravel 12 |
| Database | MySQL 8+ (default), SQLite untuk development lokal |
| Frontend | Blade, Tailwind CSS 4, Vite 7 |
| JavaScript | Vanilla ES modules (tanpa framework UI) |
| Font | [Instrument Sans](https://fonts.bunny.net) (body) + [Syne](https://fonts.bunny.net) (headline/display) via Bunny Fonts |

---

## Persyaratan

- PHP ≥ 8.2 dengan ekstensi: `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) ≥ 18 (untuk Vite & Tailwind)
- MySQL/MariaDB **atau** SQLite untuk database lokal

---

## Instalasi

### Instalasi cepat

```bash
git clone <url-repo> nexera
cd nexera
composer setup
```

Perintah `composer setup` menjalankan:

1. `composer install`
2. Menyalin `.env` dari `.env.example` (jika belum ada)
3. `php artisan key:generate`
4. `php artisan migrate --force`
5. `npm install`
6. `npm run build`

> **MySQL:** pastikan layanan MySQL berjalan dan database `nexera` sudah dibuat sebelum migrasi. Lihat [Konfigurasi environment](#konfigurasi-environment).

### Instalasi manual

**1. Buat database MySQL**

```sql
CREATE DATABASE nexera CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atau lewat CLI:

```bash
mysql -u root -p -e "CREATE DATABASE nexera CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

**2. Setup aplikasi**

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

**3. (Opsional) Seed user admin**

```bash
php artisan db:seed
```

Kredensial default setelah seed:

| Field | Nilai |
|-------|-------|
| Email | `admin@gmail.com` |
| Password | `admin123` |

> Ganti password segera setelah deploy ke production.

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env` jika MySQL memakai kredensial lain.

---

## Menjalankan development

### Opsi 1 — semua service sekaligus (disarankan)

```bash
composer dev
```

Menjalankan secara bersamaan:

- `php artisan serve` — server HTTP
- `php artisan queue:listen` — queue worker
- `php artisan pail` — log tail
- `npm run dev` — Vite HMR

Buka [http://127.0.0.1:8000](http://127.0.0.1:8000).

### Opsi 2 — terpisah (dua terminal)

```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

> Tanpa `npm run dev`, pastikan asset sudah di-build: `npm run build`, lalu hard-refresh browser (`Ctrl+Shift+R`).

---

## Routes

### Publik

| Method | URI | Nama route | Controller / view |
|--------|-----|------------|-------------------|
| `GET` | `/` | `home` | `HomeController@index` |
| `POST` | `/contact` | `contact.store` | `ContactController@store` |
| `GET` | `/login` | `login` | `auth.login` |

### Auth

| Method | URI | Nama route |
|--------|-----|------------|
| `POST` | `/login` | `login.post` |
| `POST` | `/logout` | `logout` |

### Admin

| Method | URI | Nama route | Keterangan |
|--------|-----|------------|------------|
| `GET` | `/admin` | `admin.dashboard` | Dashboard |
| `GET` | `/admin/home` | `admin.home.edit` | Toggle section homepage |
| `POST` | `/admin/home` | `admin.home.update` | Simpan pengaturan |
| `GET` | `/admin/cms/navbar` | `admin.cms.navbar` | CMS navbar |
| `GET` | `/admin/cms/hero` | `admin.cms.hero` | CMS hero |
| `GET` | `/admin/cms/features` | `admin.cms.features` | CMS features |
| `GET` | `/admin/cms/services` | `admin.cms.services` | CMS services |
| `GET` | `/admin/cms/projects` | `admin.cms.projects` | CMS portfolio |
| `GET` | `/admin/cms/testimonials` | `admin.cms.testimonials` | CMS testimonials |
| `GET` | `/admin/cms/footer` | `admin.cms.footer` | CMS footer |
| `GET` | `/admin/cms/contact` | `admin.cms.contact` | CMS kontak |
| `GET` | `/admin/cms/whatsapp` | `admin.cms.whatsapp` | CMS WhatsApp |

---

## Landing page — section & UI

File utama: `resources/views/home.blade.php` — me-render section berdasarkan `$settings` dari `HomeSetting`.

| Section | File komponen | ID anchor |
|---------|---------------|-----------|
| Navbar | `components/navbar.blade.php` | — |
| Hero | `components/hero.blade.php` | — |
| Features | `components/features.blade.php` | `#features` |
| Services | `components/services.blade.php` | `#services` |
| Projects | `components/projects.blade.php` | `#projects` |
| Testimonials | `components/testimonials.blade.php` | `#testimonials` |
| Contact | `components/contact.blade.php` | `#contact` |
| Footer | `components/footer.blade.php` | — |
| WhatsApp | `components/whatsapp-button.blade.php` | — |

Layout publik: `resources/views/layouts/public.blade.php`.

### Kolom `home_settings`

| Kolom | Default | Fungsi |
|-------|---------|--------|
| `show_navbar` | `true` | Tampilkan navbar |
| `show_hero` | `true` | Tampilkan hero |
| `show_features` | `true` | Tampilkan features |
| `show_services` | `true` | Tampilkan services |
| `show_projects` | `true` | Tampilkan portfolio |
| `show_testimonials` | `true` | Tampilkan testimonials |
| `show_contact` | `true` | Tampilkan kontak |
| `show_footer` | `true` | Tampilkan footer |
| `show_whatsapp` | `true` | Tampilkan FAB WhatsApp |

Kelola lewat **Admin → Home** (`/admin/home`).

---

## Form kontak

Endpoint: `POST /contact` (`contact.store`)

### Field & validasi

| Field | Aturan |
|-------|--------|
| `name` | Wajib, string, max 120 karakter |
| `email` | Wajib, format email, max 255 karakter |
| `budget` | Opsional (`under-10m`, `10-50m`, `50-100m`, `100m-plus`) |
| `message` | Wajib, max 5000 karakter |

### Perilaku saat ini

1. Data divalidasi oleh `ContactController`
2. Submission dicatat ke log Laravel: `storage/logs/laravel.log`
3. User diarahkan ke `/#contact` dengan flash `contact_success`

### Mengaktifkan email (opsional)

Konfigurasi SMTP di `.env` (`MAIL_*`), lalu tambahkan pengiriman di `app/Http/Controllers/ContactController.php`, misalnya:

```php
use Illuminate\Support\Facades\Mail;
// Mail::to(config('mail.from.address'))->send(new ContactInquiry($validated));
```

---

## Design system

Definisi utama ada di `resources/css/app.css` (Tailwind CSS 4 `@theme` + `@layer components`).

### Token warna

| Token | Nilai | Penggunaan |
|-------|-------|------------|
| `--color-surface` | `#070708` | Background utama |
| `--color-surface-muted` | `#141418` | Background section alternatif |
| `--color-accent` | `#a78bfa` | Aksen violet |
| `--color-accent-secondary` | `#22d3ee` | Aksen cyan |
| `--font-sans` | Instrument Sans | Body |
| `--font-display` | Syne | Headline |

### Kelas komponen utama

| Kelas | Fungsi |
|-------|--------|
| `.container-nexera` | Container max-width 6xl |
| `.section-pad` | Padding vertikal section |
| `.section-label` | Label pill di atas judul |
| `.section-title` | Judul section (font display) |
| `.text-gradient` | Gradient violet → zinc → cyan |
| `.card-glass` | Kartu glassmorphism + hover |
| `.btn-primary` / `.btn-secondary` | Tombol CTA |
| `.btn-filter` | Filter portfolio |
| `.navbar-shell` | Navbar blur + border |
| `.hero-mesh` | Gradient dekoratif hero/kontak |
| `.form-input` / `.form-label` | Elemen form kontak |

### JavaScript (`resources/js/app.js`)

| Fitur | Selector / atribut |
|-------|-------------------|
| Smooth scroll anchor | `a[href^="#"]` |
| Scroll reveal | `[data-reveal]` → class `is-visible` |
| Counter animasi | `[data-counter]`, `[data-counter-suffix]` |
| Navbar scroll | `[data-navbar-shell]` |
| Mobile menu | `[data-mobile-toggle]`, `[data-mobile-drawer]`, `[data-mobile-backdrop]` |
| Active nav | `[data-nav-link]` + `section[id]` |
| Filter portfolio | `#project-filters`, `#project-grid`, `.project-card` |
| Hero parallax | `[data-hero-mesh]` |

---

## Admin panel

1. Buka [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)
2. Login dengan user yang sudah di-seed (lihat [Instalasi](#instalasi))
3. Akses dashboard di `/admin`

> Halaman CMS (`/admin/cms/*`) saat ini berfungsi sebagai kerangka UI untuk pengembangan konten dinamis di iterasi berikutnya.

---

## Struktur proyek

```
nexera/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php          # Login / logout
│   │   ├── ContactController.php       # Form kontak publik
│   │   ├── HomeController.php          # Homepage
│   │   ├── HomeSettingController.php   # Toggle section
│   │   └── WebsiteCmsController.php    # Halaman CMS admin
│   └── Models/
│       ├── HomeSetting.php             # Visibilitas section
│       └── User.php
├── database/
│   ├── migrations/                     # users, home_settings, cache, jobs
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── UserSeeder.php              # admin@gmail.com / admin123
├── public/
│   ├── assets/                         # logo.png & aset statis
│   └── build/                          # Output Vite (production)
├── resources/
│   ├── css/
│   │   └── app.css                     # Design system + Tailwind
│   ├── js/
│   │   ├── app.js                      # Interaksi landing page
│   │   └── bootstrap.js
│   └── views/
│       ├── components/                 # Section landing page
│       │   ├── navbar.blade.php
│       │   ├── hero.blade.php
│       │   ├── features.blade.php
│       │   ├── services.blade.php
│       │   ├── projects.blade.php
│       │   ├── testimonials.blade.php
│       │   ├── contact.blade.php
│       │   ├── footer.blade.php
│       │   └── whatsapp-button.blade.php
│       ├── layouts/
│       │   └── public.blade.php
│       ├── admin/                      # Dashboard & CMS
│       ├── auth/
│       │   └── login.blade.php
│       └── home.blade.php
├── routes/
│   └── web.php
├── .env.example
├── composer.json                       # Script: setup, dev, test
├── package.json
└── vite.config.js
```

---

## Konfigurasi environment

Salin `.env.example` ke `.env`, lalu sesuaikan:

```env
APP_NAME=NEXERA
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nexera
DB_USERNAME=root
DB_PASSWORD=

# Opsional — untuk pengiriman email form kontak
# MAIL_MAILER=smtp
# MAIL_HOST=...
# MAIL_PORT=587
# MAIL_USERNAME=...
# MAIL_PASSWORD=...
# MAIL_FROM_ADDRESS=hello@nexera.com
```

Setelah database dibuat:

```bash
php artisan migrate
php artisan db:seed   # opsional
```

### SQLite (development tanpa MySQL)

```env
DB_CONNECTION=sqlite
# Hapus atau comment DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

Buat file database jika belum ada:

```bash
# Windows PowerShell
New-Item -Path database\database.sqlite -ItemType File -Force
php artisan migrate
```

---

## Kustomisasi

### Nomor & link WhatsApp

Edit URL di:

- `resources/views/components/whatsapp-button.blade.php`
- `resources/views/components/contact.blade.php` (tombol “Chat via WhatsApp”)

Format: `https://wa.me/62XXXXXXXXXX?text=...` (kode negara tanpa `+`).

### Logo

Letakkan file logo di `public/assets/logo.png` (digunakan navbar & footer).

### Mengubah warna aksen

Edit token di `resources/css/app.css` bagian `@theme`:

```css
--color-accent: #a78bfa;
--color-accent-secondary: #22d3ee;
```

Lalu jalankan `npm run build` atau biarkan `npm run dev` aktif.

### Konten section (sementara)

Konten masih hardcoded di file Blade di `resources/views/components/`. Untuk konten dinamis penuh, kembangkan halaman CMS admin dan model terkait.

### Gambar portfolio

URL gambar saat ini dari Unsplash di `projects.blade.php`. Ganti dengan path lokal (`/assets/projects/...`) untuk production.

---

## Perintah berguna

```bash
composer setup              # Instalasi lengkap (first-time)
composer dev                # Dev server + Vite + queue + logs
php artisan migrate         # Jalankan migrasi
php artisan migrate:fresh   # Reset DB (hapus semua data)
php artisan db:seed         # Seed user admin
php artisan test            # PHPUnit
php artisan route:list      # Daftar route
php artisan db:show         # Cek koneksi database
npm run dev                 # Vite development
npm run build               # Build asset production
./vendor/bin/pint           # Format kode PHP (Laravel Pint)
```

---

## Troubleshooting

### Error 500 di homepage

- Pastikan `.env` ada dan `APP_KEY` sudah di-generate (`php artisan key:generate`)
- Jalankan migrasi: `php artisan migrate`
- Cek log: `storage/logs/laravel.log`

### Koneksi MySQL gagal

- Pastikan MySQL/MariaDB berjalan (XAMPP, Laragon, WAMP, atau service Windows)
- Database `nexera` sudah dibuat
- Verifikasi `DB_*` di `.env`
- Uji: `php artisan db:show`

### Style / JS tidak berubah

- Jalankan `npm run dev` atau `npm run build`
- Hard-refresh: `Ctrl+Shift+R`
- Pastikan `@vite` di layout memuat asset terbaru

### Form kontak tidak mengirim email

Perilaku default hanya **log** ke `storage/logs/laravel.log`. Email memerlukan konfigurasi `MAIL_*` dan implementasi pengiriman di `ContactController` (lihat [Form kontak](#form-kontak)).

### Animasi terasa berlebihan

Browser dengan `prefers-reduced-motion: reduce` otomatis menonaktifkan animasi counter, parallax, dan scroll reveal.

---

## Lisensi

Proyek ini menggunakan [MIT License](LICENSE).

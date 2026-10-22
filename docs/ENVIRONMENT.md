# Fase 1 — Temuan Lingkungan (*Environment Audit*)

Tanggal audit: 22 Oktober 2026
Direktori kerja: `C:\Users\senoh\Herd\event-aldi`

---

## 1. Ringkasan Eksekutif

Workspace ini **bukan** proyek kosong. Isinya adalah **Laravel 12 Livewire Starter Kit** yang
masih dalam kondisi *pristine* (belum ada satu pun kode ClassMonitor). Hasil audit:

| Area | Status | Catatan |
|---|---|---|
| PHP 8.4 | ✅ Ada | 8.4.3 NTS x64 via Laravel Herd |
| Composer | ✅ Ada (terlalu lama) | 2.8.8 → ada 10 advisory keamanan, perlu `composer self-update` |
| Node.js | ✅ Ada (bukan LTS) | v23.6.1 → CI repo memakai Node 22 LTS |
| npm | ✅ Ada | 10.9.2 |
| Laravel | ✅ Ada | Framework 12.50.0 |
| MySQL Server | ❌ **Tidak ada** | Hanya driver PHP `pdo_mysql`; belum ada server MySQL |
| .NET SDK | ❌ **Tidak ada** | Wajib untuk Phase 6 (agent C# WPF) |
| Git | ❌ **Tidak ada** | Folder ini belum menjadi repository |
| Imagick | ❌ Tidak ada | Tidak diperlukan, GD sudah tersedia |

---

## 2. Inventaris Tooling

### 2.1 Runtime & Manajer Paket

| Tool | Versi | Lokasi / Sumber |
|---|---|---|
| PHP | 8.4.3 (NTS, x64, OPcache + Zend OPcache) | `C:\Users\senoh\.config\herd\bin\php84\php.exe` |
| Composer | 2.8.8 | `C:\Program Files (x86)\ComposerSetup` |
| Node.js | v23.6.1 | `C:\Program Files\nodejs\node.exe` |
| npm | 10.9.2 | `C:\Program Files\nodejs\npm.ps1` |
| Laravel Herd | terpasang (nginx + PHP-FPM) | `C:\Program Files\Herd` |
| Herd CLI | tersedia | `C:\Users\senoh\.config\herd\bin\herd.bat` |
| winget | tersedia | `WindowsApps\winget.exe` |
| Adminer (GUI DB) | tersedia via Herd | `http://database.herd.test` |

### 2.2 Ekstensi PHP yang Relevan

```
pdo_mysql   ✅   gd        ✅   sockets   ✅   intl       ✅
pdo_sqlite  ✅   mbstring  ✅   openssl   ✅   sodium     ✅
zip / curl / bcmath / exif / fileinfo ✅
imagick     ❌   (tidak dibutuhkan — GD cukup untuk pemrosesan gambar)
```

### 2.3 Stack Backend yang Terpasang (`composer.json`)

| Paket | Versi | Peran |
|---|---|---|
| `laravel/framework` | ^12.0 (12.50.0 terpasang) | Framework |
| `laravel/fortify` | ^1.30 | Autentikasi (starter kit auth) |
| `livewire/livewire` | ^4.0 (v4.1.3) | Reactive UI |
| `livewire/flux` | ^2.9 | Komponen UI (sidebar, header, modal, dsb.) |
| `laravel/tinker` | ^2.10 | REPL |
| `laravel/boost` (dev) | ^2.1 | MCP server + agents |
| `laravel/pail` (dev) | ^1.2 | Log viewer |
| `laravel/pint` (dev) | ^1.24 | Formatter |
| `pestphp/pest` (dev) | ^4.3 | Testing |

**Belum terpasang (perlu ditambahkan):** `laravel/sanctum`, `laravel/reverb`.

### 2.4 Stack Frontend yang Terpasang (`package.json`)

| Paket | Versi | Peran |
|---|---|---|
| `vite` | ^7.0.4 | Bundler |
| `tailwindcss` | ^4.0.7 (+ `@tailwindcss/vite`) | CSS |
| `laravel-vite-plugin` | ^2.0 | Integrasi Vite ↔ Laravel |
| `axios` | ^1.7.4 | HTTP client |
| `concurrently` | ^9.0.1 | Dev runner paralel |

**Belum terpasang:** `react`, `react-dom`, `typescript`, `@inertiajs/react`,
`laravel-echo`, `pusher-js`, `@tanstack/react-query`.

### 2.5 Infrastruktur & Driver

| Service | Driver saat ini | Catatan |
|---|---|---|
| Database | `sqlite` (`database/database.sqlite`) | Akan diganti ke MySQL |
| Session | `database` | Tabel `sessions` sudah ada |
| Cache | `database` | Tabel `cache` sudah ada |
| Queue | `database` | Tabel `jobs` sudah ada |
| Broadcasting | `log` | Akan diganti ke `reverb` |
| Mail | `log` | OK untuk dev |
| Filesystem | `local` | `public/storage` **belum** di-link (`storage:link`) |
| Locale | `en` | Akan diubah ke `id` |
| APP_URL | `http://event-aldi.test` | Situs Herd sudah diparkir di folder ini |

### 2.6 Koneksi Jaringan (terverifikasi)

```
repo.packagist.org     HTTP 200   ✅
registry.npmjs.org     HTTP 200   ✅
api.nuget.org          HTTP 200   ✅
```

Artinya `composer require`, `npm install`, dan `dotnet add package` semuanya bisa dilakukan.

---

## 3. Struktur Proyek Saat Ini

```
event-aldi/
├── app/
│   ├── Actions/Fortify/          CreateNewUser, ResetUserPassword
│   ├── Concerns/                 PasswordValidationRules, ProfileValidationRules
│   ├── Http/Controllers/         Controller.php (base)
│   ├── Livewire/Actions/         Logout
│   ├── Models/                   User.php
│   └── Providers/                AppServiceProvider, FortifyServiceProvider
├── bootstrap/app.php             Konfigurasi routing + middleware
├── config/                       app, auth, cache, database, filesystems, fortify,
│                                 logging, mail, queue, services, session
├── database/
│   ├── migrations/               4 migrasi (users, cache, jobs, 2FA columns)
│   ├── factories/UserFactory.php
│   ├── seeders/DatabaseSeeder.php
│   └── database.sqlite
├── resources/
│   ├── css/app.css               Tailwind v4 + token Flux
│   ├── js/app.js                 (kosong)
│   └── views/                    layouts (app, auth), pages (auth, settings),
│                                 components, flux icons
├── routes/                       web.php, settings.php, console.php
├── tests/                        33 test (Feature/Unit) — SEMUA LULUS
├── .github/workflows/            tests.yml, lint.yml
├── composer.json / composer.lock
├── package.json / package-lock.json
└── vite.config.js
```

### Route yang ada sekarang

```
GET  /                       → welcome (view statis)
GET  /dashboard               → auth + verified
GET/POST /login, /register, /logout, /forgot-password, /reset-password
GET  /email/verify, /two-factor-challenge, /user/confirm-password
GET  /settings/profile, /settings/password, /settings/appearance, /settings/two-factor
POST /_boost/browser-logs
```

---

## 4. Baseline Verifikasi

Perintah dan hasil yang dijalankan pada fase ini:

```powershell
php artisan test          # → Tests: 33 passed (75 assertions), Duration 98.97s
composer diagnose         # → connectivity OK; Composer 2.8.8 punya 10 advisory (butuh update)
php artisan about         # → Laravel 12.50.0, PHP 8.4.3, Livewire v4.1.3
php artisan route:list    # → 33 route terdaftar
```

**Status baseline: hijau (hijau/green).** Semua test yang ada harus tetap lulus pada
setiap milestone berikutnya.

---

## 5. Kesenjangan terhadap Spesifikasi

| Requirement Spesifikasi | Status Saat Ini | Rencana |
|---|---|---|
| Backend Laravel 12 / PHP 8.4 | ✅ Sudah ada | Pertahankan |
| Frontend React + TypeScript + Tailwind | ❌ Saat ini Livewire 4 + Blade | Ganti ke Inertia + React 19 + TS (disetujui user) |
| Database MySQL | ❌ Server MySQL belum ada | Install MySQL 8.4 via winget (disetujui user) |
| Auth web via starter kit | ✅ Fortify | Pertahankan + restyle + Bahasa Indonesia |
| API auth Sanctum / device token | ❌ Belum ada | `laravel/sanctum` + enrollment code |
| Realtime Reverb / authenticated WS | ❌ Belum ada (broadcast = log) | `laravel/reverb` + laravel-echo |
| Agent Windows C#/.NET WPF | ❌ .NET SDK belum ada | Install .NET 8 SDK + Desktop Runtime (disetujui user) |
| Version control Git | ❌ Git belum ada, bukan repo | Install Git, `git init`, baseline commit (disetujui user) |
| UI Bahasa Indonesia | ❌ `APP_LOCALE=en` | `lang/id/*`, locale `id` |
| Validasi pesan Bahasa Indonesia | ❌ | `lang/id/validation.php` + FormRequest |

---

## 6. Risiko & Mitigasi

| # | Risiko | Dampak | Mitigasi |
|---|---|---|---|
| R1 | Node v23 bukan LTS, CI memakai Node 22 | Perbedaan perilaku build | Pasang Node 22 LTS via `nvm` (Herd sudah menyediakan `nvm`) |
| R2 | Composer 2.8.8 punya advisory keamanan | Rantai pasok | `composer self-update` (perlu Elevated) |
| R3 | MySQL 8.4 butuh password root + service | Setup tidak otomatis | Install via winget → konfigurasi `root` via `--initialize-insecure` bila perlu → buat user `classmonitor` khusus |
| R4 | .NET SDK butuh dua paket (SDK + Desktop Runtime) | Agent WPF tidak bisa `dotnet run` | Pasang SDK 8.0 **dan** Desktop Runtime 8.0; `winget` hanya menyediakan scope machine → butuh UAC |
| R5 | Halaman `/settings/*` masih Livewire | Dua paradigm UI | Fase 3: pertahankan Livewire **khusus** untuk settings (2FA), dokumentasikan sebagai pengecualian sementara |
| R6 | `livewire/flux` butuh kredensial lisensi di CI | CI workflow lama | Edit `.github/workflows/*.yml` saat migrasi React (hapus langkah kredensial Flux) |
| R7 | Gambar layar = data sensitif | Kebocoran data | Frame hanya di cache file ber-TTL pendek; tidak pernah masuk DB; endpoint terautentikasi + terotorisasi |
| R8 | Folder bernama `event-aldi`, aplikasi akannamed `ClassMonitor` | Kebingungan | `APP_NAME=ClassMonitor`, `herd link classmonitor` agar `classmonitor.test` & `event-aldi.test` sama-sama jalan |

---

## 7. Installasi yang Dilakukan pada Fase 1

| Tool | Metode | Status |
|---|---|---|
| Git | `winget install Git.Git --scope user` | Dijalankan |
| .NET SDK 8.0 | `dotnet-install.ps1 -Channel 8.0` (per-user, tanpa admin) | Dijalankan |
| .NET Desktop Runtime 8.0 | `winget` (scope machine → butuh UAC) atau `dotnet-install.ps1 -Runtime windowsdesktop` | Dijalankan |
| MySQL Server 8.4 | `winget install Oracle.MySQL` (scope machine → butuh UAC) | Dijalankan |

> Catatan: shell ini **tidak berjalan sebagai Administrator**. Paket yang hanya tersedia
> dalam scope *machine* (MySQL, Desktop Runtime) memerlukan persetujuan UAC di layar.

---

## 8. Perintah Verifikasi (dapat diulang)

```powershell
php -v ; composer --version ; node -v ; npm -v ; git --version ; dotnet --list-sdks
php artisan about ; php artisan route:list
php artisan test
```

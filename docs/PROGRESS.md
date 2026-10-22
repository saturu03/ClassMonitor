# Progres Implementasi ClassMonitor

Dokumen ini mencatat status tiap milestone, berkas penting, dan perintah yang
dipakai. Rencana lengkap ada di [`ARCHITECTURE.md`](ARCHITECTURE.md); audit
lingkungan ada di [`ENVIRONMENT.md`](ENVIRONMENT.md).

---

## M1 — Fondasi Autentikasi, Skema Inti, dan Dasbor

**Status: selesai (22 Oktober 2026)**

### Yang sudah berjalan

- Autentikasi Fortify (login, register, reset kata sandi, verifikasi email,
  2FA) memakai Blade, sudah diterjemahkan ke Bahasa Indonesia dan memakai
  tema ClassMonitor (navy + latar netral).
- `/dashboard` adalah halaman Inertia + React 19 + TypeScript dengan:
  - kartu statistik (total, online, offline, sesi aktif),
  - peringatan perangkat menunggu persetujuan,
  - grid komputer dengan indikator online/offline dan "terakhir terlihat",
  - ringkasan kelas dengan progress bar,
  - empty state, error state, dan tombol segarkan.
- Data dasbor nyata dari database, dengan pembatasan akses:
  - `admin` melihat seluruh kelas dan perangkat,
  - `teacher` hanya melihat kelas tempat ia menjadi anggota.
- Skema inti sudah dimigrasikan: `users` (+`role`, `is_active`),
  `classrooms`, `classroom_user`, `devices`, `device_enrollment_codes`,
  `monitoring_sessions`, `audit_logs`, dan `personal_access_tokens`.
- Enum PHP: `UserRole`, `ClassroomRole`, `DeviceStatus`,
  `MonitoringSessionStatus`.
- Model Eloquent lengkap dengan relasi dan scope `online()` / `approved()`.
- Perintah pembuatan administrator tanpa kredensial di repository:

  ```powershell
  php artisan classmonitor:create-admin
  ```

### Berkas yang dibuat

| Area | Berkas |
|---|---|
| Enum | `app/Enums/{UserRole,ClassroomRole,DeviceStatus,MonitoringSessionStatus}.php` |
| Controller | `app/Http/Controllers/DashboardController.php` |
| Perintah | `app/Console/Commands/CreateAdminCommand.php` |
| Model | `app/Models/{Classroom,Device,DeviceEnrollmentCode,MonitoringSession,AuditLog}.php` |
| Migrasi | `database/migrations/2026_10_22_1600*.php` (7 berkas) |
| Factory | `database/factories/{ClassroomFactory,DeviceFactory}.php` |
| Halaman React | `resources/js/pages/Dashboard.tsx` |
| UI/layout | `resources/js/components/**`, `resources/js/lib/**`, `resources/js/types/index.ts` |
| Entrypoint | `resources/js/app.tsx`, `resources/views/app.blade.php` |
| Tes | `tests/Feature/DashboardTest.php` (4 tes) |
| Dokumentasi | `docs/PROGRESS.md` |

### Berkas utama yang diubah

- `app/Models/User.php` — `HasApiTokens`, cast enum, relasi kelas/sesi.
- `app/Http/Middleware/HandleInertiaRequests.php` — shared props
  `auth.user`, `flash`, `app`.
- `routes/web.php` — `/dashboard` memakai `DashboardController`.
- `resources/views/partials/head.blade.php` — entrypoint Vite `app.tsx`.
- `resources/views/layouts/auth/simple.blade.php` dan seluruh halaman
  `resources/views/pages/auth/*.blade.php` — tema + Bahasa Indonesia.
- `vite.config.ts`, `tsconfig.json`, `resources/css/app.css` — build React,
  alias `@`, token warna navy.

### Perintah verifikasi

```powershell
# 1. Migrasi database MySQL
php artisan migrate --force

# 2. Type-check TypeScript
npx tsc --noEmit

# 3. Build aset produksi
npm run build

# 4. Format + seluruh tes
vendor\bin\pint --parallel
php artisan test
```

Hasil M1: **35 tes lulus** (2 tes dasbor baru), `tsc` bersih, build Vite
berhasil.

### Akun pengembangan lokal

Dibuat di luar repository dengan kata sandi acak:

- Email: `admin@classmonitor.test`
- Kata sandi: `C:\Users\senoh\ClassMonitor\admin-password.txt`

Jangan menyalin kata sandi ini ke repository, dokumentasi publik, atau
`.env.example`.

### Catatan operasional

- MySQL dijalankan manual (bukan Windows service):

  ```powershell
  mysqld --defaults-file=C:\Users\senoh\ClassMonitor\mysql\my.ini
  ```

  Perlu skrip start otomatis sebelum digunakan sehari-hari.
- Herd saat ini menyajikan proyek di `http://event-aldi.test`, sedangkan
  `APP_URL` masih `http://classmonitor.test`. Samakan salah satunya sebelum
  pengujian berbasis URL absolut.
- Halaman `/settings/*` masih memakai Livewire/Flux sebagai pengecualian
  sementara (keputusan D3) sampai komponen 2FA selesai dipindahkan.
- `composer update` masih gagal di skrip `boost:update`; paket tetap
  terpasang. Jalankan `php artisan boost:install` atau hapus baris skrip itu.

---

## Berikutnya — M2

1. CRUD kelas (`/classrooms`) dengan policy dan validasi.
2. CRUD/dashboard perangkat (`/devices`) termasuk persetujuan perangkat.
3. Kode enrollment perangkat (hash + TTL) dan endpoint API agent.
4. Baru setelah itu: pengiriman frame dan pratinjau layar (M4).

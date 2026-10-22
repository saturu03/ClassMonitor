# Fase 2 — Arsitektur & Rencana Implementasi ClassMonitor

Versi: 1.0 · Tanggal: 22 Oktober 2026
Produk: **ClassMonitor** — Manajemen Komputer Laboratorium Kelas

---

## 1. Prinsip Arsitektur

1. **Kontrol di server.** Setiap keputusan penting (apakah boleh memantau, boleh melihat
   frame, boleh menyetujui perangkat) ditegakkan di server. Frontend hanya menampilkan.
2. **Kredensial tidak pernah plaintext.** Token perangkat disimpan sebagai hash SHA-256
   (Sanctum). Kredensial enrolling berupa kode sekali pakai ber-TTL.
3. **Minimal privilege.** Guru hanya bisa memantau classroom di mana ia menjadi anggota
   aktif. Peran `admin`/`owner` mengelola perangkat dan anggota classroom.
4. **Tidak adavie port terbuka.** Agent hanya melakukan *outbound* HTTPS ke server.
   Tidak ada listener inbound di komputer siswa.
5. **Data layar sensitif.** Frame tidak pernah masuk database, hanya cache file ber-TTL
   pendek, dihapus otomatis.
6. **Transparan & Consent.** Agent menampilkan indikator monitoring yang jelas, bisa
   dihentikan kapan saja, dan tidak pernah menjalankan perintah dari server.

---

## 2. Diagram Arsitektur Sistem

```
┌──────────────────────────────────────────────────────────────────────────────┐
│  LABORATORIUM KELAS (LAN)                                                   │
│                                                                              │
│   ┌─────────────────────────┐        ┌─────────────────────────┐             │
│   │  Komputer Guru (Browser)│        │  Komputer Siswa (Agent)  │             │
│   │  React 19 + TS + Tailwind│        │  C# / .NET 8 / WPF      │             │
│   └───────────┬─────────────┘        └────────────┬────────────┘             │
│               │ HTTPS (443)                      │ HTTPS (443) outbound only │
└───────────────┼───────────────────────────────────┼─────────────────────────┘
                │                                   │
                ▼                                   ▼
┌──────────────────────────────────────────────────────────────────────────────┐
│  SERVER ClassMonitor (Laravel 12 / PHP 8.4 / Nginx / PHP-FPM)               │
│                                                                              │
│  ┌──────────────┐  ┌───────────────┐  ┌────────────────────────────────┐    │
│  │ Fortify      │  │ Inertia SSR   │  │ REST API (routes/api.php)      │    │
│  │ (auth Blade) │→ │ + React SPA   │  │  /api/agent/*      (Sanctum)   │    │
│  └──────────────┘  └───────────────┘  │  /api/monitoring/* (session)   │    │
│                                        └────────────────────────────────┘    │
│  ┌──────────────────────────────────────────────────────────────────┐        │
│  │ Domain: DeviceCredentialService · MonitoringSessionService      │        │
│  │         AuditLogger · ScreenFrameStore                         │        │
│  └──────────────────────────────────────────────────────────────────┘        │
│         │ MySQL 8.4            │ Queue (DB)          │ Reverb (WS)          │
│         ▼                     ▼                     ▼                      │
│   ┌───────────┐        ┌───────────┐        ┌──────────────┐                │
│   │  MySQL    │        │  Worker   │        │  Reverb      │                │
│   │  8.4      │        │ (cleanup) │        │  :8080/8443  │                │
│   └───────────┘        └───────────┘        └──────────────┘                │
└──────────────────────────────────────────────────────────────────────────────┘
```

### 2.1 Pembagian Tanggung Jawab Agent ⇄ Server

| Kanal | Protokol | Arah | Isi |
|---|---|---|---|
| Enrollment | HTTPS POST | Agent → Server | Kode sekali pakai →-device token |
| Heartbeat | HTTPS POST | Agent → Server | `last_seen`, versi OS/agent, status |
| Command poll | HTTPS GET | Agent → Server | Ada/tidak permintaan tangkap layar |
| Frame upload | HTTPS POST | Agent → Server | JPEG (bukan base64), header `X-Frame-Session` |
| Realtime guru | WSS | Server → Browser | Status perangkat, status sesi,(frame dibuat) |

**Mengapa agent memakai polling HTTPS, bukan WebSocket?**
Reverb memakai protokol Pusher-compatible. Mengimplementasikan itu di C# menambah
kompleksitas dan kerentanan. Polling HTTPS mudah diaudit, otomatis lewat proxy, dan
cukup untuk heartbeat 10–30 detik. Reverb tetap dipakai untuk sisi browser (dorong
status perangkat secara real-time).

---

## 3. Struktur Folder Target

```
event-aldi/                          ← repo root = aplikasi Laravel (dibiarkan)
├── app/
│   ├── Enums/
│   │   ├── UserRole.php                    admin | teacher
│   │   ├── ClassroomRole.php               owner | teacher | observer
│   │   ├── DeviceStatus.php                pending | approved | disabled
│   │   └── MonitoringSessionStatus.php     pending | active | stopped | expired
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ClassroomController.php
│   │   │   ├── DeviceController.php
│   │   │   ├── MonitoringController.php
│   │   │   ├── AuditLogController.php
│   │   │   └── Api/
│   │   │       ├── EnrollmentController.php      POST /api/agent/enroll
│   │   │       ├── AgentHeartbeatController.php  POST /api/agent/heartbeat
│   │   │       ├── AgentCommandController.php    GET  /api/agent/commands
│   │   │       └── AgentFrameController.php      POST /api/agent/sessions/{s}/frames
│   │   ├── Middleware/
│   │   │   ├── EnsureUserIsActive.php
│   │   │   └── EnsureDeviceAbility.php
│   │   ├── Requests/                   FormRequest + pesan Bahasa Indonesia
│   │   │   ├── StoreClassroomRequest.php
│   │   │   ├── UpdateClassroomRequest.php
│   │   │   ├── StoreDeviceRequest.php
│   │   │   ├── UpdateDeviceRequest.php
│   │   │   ├── StartMonitoringRequest.php
│   │   │   └── EnrollDeviceRequest.php
│   │   └── Resources/                  DeviceResource, ClassroomResource, ...
│   ├── Models/
│   │   ├── User.php                    (+ role, is_active)
│   │   ├── Classroom.php
│   │   ├── Device.php
│   │   ├── MonitoringSession.php
│   │   ├── AuditLog.php
│   │   └── DeviceEnrollmentCode.php
│   ├── Policies/
│   │   ├── ClassroomPolicy.php
│   │   ├── DevicePolicy.php
│   │   └── MonitoringSessionPolicy.php
│   ├── Services/
│   │   ├── DeviceCredentialService.php    issuing/rotating token, hashing
│   │   ├── MonitoringSessionService.php    lifecycle sesi
│   │   ├── AuditLogger.php                pencatatan audit
│   │   └── ScreenFrameStore.php           cache file ber-TTL (bukan DB)
│   ├── Support/
│   │   └── DevicePresence.php             helper status online/offline
│   ├── Livewire/Actions/Logout.php        (tetap, dipakai halaman settings)
│   └── Providers/
│       ├── AppServiceProvider.php
│       └── FortifyServiceProvider.php
├── bootstrap/app.php                    + middleware & route api.php
├── config/
│   ├── classmonitor.php                  ← konfigurasi domain (TTL, ukuran, kualitas)
│   ├── sanctum.php                       (dari paket)
│   └── reverb.php                        (dari paket)
├── database/
│   ├── migrations/                       + 7 migrasi baru (lihat §4)
│   ├── factories/                        ClassroomFactory, DeviceFactory, ...
│   └── seeders/                          ClassroomSeeder, DeviceSeeder, UserSeeder
├── lang/
│   ├── en/  (default bawaan Laravel)
│   └── id/  validation.php, auth.php, passwords.php, classmonitor.php
├── resources/
│   ├── css/app.css                       Tailwind v4 + token ClassMonitor
│   ├── js/
│   │   ├── app.tsx                       entry point Inertia
│   │   ├── types/index.ts                tipe shared TS
│   │   ├── lib/                          api.ts, echo.ts, format.ts, cn.ts
│   │   ├── components/
│   │   │   ├── layout/                   AppShell, Sidebar, Header, PageHeader
│   │   │   ├── ui/                       Button, Card, Badge, Modal, Input, Table, …
│   │   │   ├── devices/                   DeviceCard, DeviceGrid, DeviceFilters, …
│   │   │   └── monitoring/                MonitoringView, SessionPanel, FrameViewer
│   │   └── pages/
│   │       ├── Dashboard.tsx
│   │       ├── Classrooms/{Index,Create,Edit,Show}.tsx
│   │       ├── Devices/{Index,Show,Create}.tsx
│   │       ├── Monitoring/{Index,Show}.tsx
│   │       └── AuditLogs/Index.tsx
│   └── views/
│       ├── app.blade.php                 shell Inertia (root div + @inertia)
│       └── pages/auth/*.blade.php        Fortify Blade, direstyle + Bahasa Indonesia
├── routes/
│   ├── web.php                           dashboard, classrooms, devices, monitoring
│   ├── api.php                           routes agent & monitoring (SANCTUM_STATEFUL_DOMAINS)
│   ├── settings.php                      (tetap Livewire, lihat catatan §7)
│   └── channels.php                      private channel teacher.{id}, device.{id}
├── tests/
│   ├── Feature/{Auth,Classroom,Device,Monitoring,Agent}/
│   ├── Feature/Http/Controllers/
│   ├── Unit/Services/
│   └── Pest.php
├── agent/                                ← solusi C# terpisah
│   ├── ClassMonitor.Agent.sln
│   ├── Directory.Build.props
│   ├── src/
│   │   ├── ClassMonitor.Agent.Core/      API client, model, capture, DPAPI storage
│   │   └── ClassMonitor.Agent/           WPF app (UI, tray, monitoring indicator)
│   └── tests/
│       └── ClassMonitor.Agent.Tests/     xUnit
├── docs/
│   ├── ENVIRONMENT.md                    (Fase 1)
│   ├── ARCHITECTURE.md                   (Fase 2 — dokumen ini)
│   ├── API.md                            kontrak endpoint agent
│   ├── SETUP.md                          cara menjalankan dev environment
│   └── DEPLOYMENT.md                     panduan jaringan laboratorium Windows
└── .github/workflows/                    tests.yml & lint.yml (diperbarui)
```

---

## 4. Desain Basis Data

### 4.1 `users` (diperluas)

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `name` | string | |
| `email` | string unique | |
| `email_verified_at` | timestamp null | |
| `password` | string | bcrypt (cast `hashed`) |
| `remember_token` | string null | |
| **`role`** | enum(`admin`,`teacher`) default `teacher` | **baru** |
| **`is_active`** | boolean default `true` | **baru** — nonaktif = tak bisa login |
| `created_at` / `updated_at` | timestamp | |

Index: `email` (unique), `role`, `is_active`.

### 4.2 `classrooms`

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `name` | string(120) | "Lab Komputer 1" |
| `code` | string(32) unique | "LAB-01" |
| `location` | string(160) null | "Gedung B Lantai 2" |
| `description` | text null | |
| `is_active` | boolean default `true` | |
| `created_at`/`updated_at` | timestamp | |

Index: `code` unique, `is_active`.

### 4.3 `classroom_user` (pivot izin guru)

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `classroom_id` | FK → classrooms | cascade delete |
| `user_id` | FK → users | cascade delete |
| `role` | enum(`owner`,`teacher`,`observer`) default `teacher` | |
| timestamps | | |

Unique: `(classroom_id, user_id)` · Index: `user_id`.

### 4.4 `devices`

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `uuid` | char(36) unique | identitas stabil dari agent |
| `name` | string(120) | "PC-LAB1-01" |
| `hostname` | string(160) null | |
| `ip_address` | string(45) null | dari heartbeat |
| `classroom_id` | FK → classrooms null | null = belum ditugaskan |
| `status` | enum(`pending`,`approved`,`disabled`) default `pending` | |
| `token_prefix` | string(16) | 8 karakter pertama, untuk display saja |
| `last_seen_at` | timestamp null | |
| `agent_version` | string(32) null | |
| `os_version` | string(120) null | |
| `os_info` | json null | |
| `metadata` | json null | |
| `approved_at` | timestamp null | |
| `approved_by` | FK → users null | |
| timestamps | | |

Index: `uuid` unique · `(classroom_id, status)` · `(status, last_seen_at)` · `token_prefix`.

> **Catatan keamanan:** kolom `token_prefix` hanya 8 karakter pertama token acak
> 64 karakter — bukan kredensial. Token penuh hanya tersedia saat issuance/rotasi.

### 4.5 `device_enrollment_codes`

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `code_hash` | char(64) unique | sha256(kode) |
| `classroom_id` | FK → classrooms null | classroom tujuan opsional |
| `created_by` | FK → users null | |
| `expires_at` | timestamp | default +30 menit |
| `used_at` | timestamp null | |
| `used_by_device_id` | FK → devices null | |
| `max_uses` | smallint default `1` | |
| `uses` | smallint default `0` | |
| timestamps | | |

Index: `code_hash` unique, `expires_at`.

### 4.6 `monitoring_sessions`

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `uuid` | char(36) unique | |
| `classroom_id` | FK → classrooms | |
| `device_id` | FK → devices | |
| `teacher_id` | FK → users | guru peminta |
| `status` | enum(`pending`,`active`,`stopped`,`expired`) default `pending` | |
| `started_at` | timestamp null | |
| `stopped_at` | timestamp null | |
| `duration_seconds` | int null | |
| `quality` | tinyint default `50` | 1–100 (JPEG quality) |
| `fps` | tinyint default `2` | 1–5 |
| `max_width` | smallint default `960` | px |
| `frames_count` | int default `0` | |
| timestamps | | |

Index: `uuid` unique · `(device_id, status)` · `(teacher_id, created_at)` · `(status, started_at)`.

### 4.7 `audit_logs`

| Kolom | Tipe | Catatan |
|---|---|---|
| `id` | bigint PK | |
| `actor_type` | enum(`user`,`device`,`system`) default `user` | |
| `actor_id` | bigint null | |
| `user_id` | FK → users null | shortcut untuk user |
| `action` | string(64) | `device.approved`, `monitoring.started`, … |
| `target_type` | string(64) null | |
| `target_id` | bigint null | |
| `ip_address` | string(45) null | |
| `user_agent` | string(512) null | |
| `context` | json null | metadata non-sensitif |
| `created_at` | timestamp | **tanpa** `updated_at` |

Index: `(actor_type, actor_id)` · `action` · `created_at` · `target_type, target_id`.

### 4.8 `personal_access_tokens` (Sanctum)

`id`, `tokenable` (morph), `name`, `token` (sha256 hash, unique), `abilities` (text),
`last_used_at`, `expires_at`, timestamps.

### 4.9 Relasi Eloquent

```
User        ──belongsToMany──▶ Classroom   (pivot: classroom_user.role)
User        ──hasMany────────▶ MonitoringSession  (teacher_id)
Classroom   ──hasMany────────▶ Device
Classroom   ──hasMany────────▶ MonitoringSession
Device      ──hasMany────────▶ MonitoringSession
Device      ──belongsTo──────▶ Classroom
MonitoringSession ──belongsTo▶ Device, Classroom, User(teacher)
Device      ──morphMany──────▶ PersonalAccessToken  (tokenable)
```

---

## 5. Model Keamanan

| Aspek | Implementasi |
|---|---|
| Hash password | bcrypt via cast `hashed`; policy produksi `min(12)+mixedCase+letters+numbers+symbols+uncompromised` (sudah ada di `AppServiceProvider`) |
| Token perangkat | Sanctum → SHA-256, **tidak pernah** plaintext di DB; ditampilkan sekali |
| Kode enrollment | SHA-256, TTL 30 menit, sekali pakai (atau `max_uses`) |
| CSRF | Middleware `web` bawaan Laravel; Inertia + axios mengirim `X-XSRF-TOKEN` otomatis |
| Rate limit login | Fortify: 5/menit per email+IP (sudah ada) |
| Rate limit enrollment | 10/menit per IP |
| Rate limit heartbeat | 120/menit per token |
| Rate limit frame | 120/menit per token |
| Otorisasi | Policy Laravel (`Gate::authorize`) di setiap controller + Inertia middleware `can:` |
| Anti-privilege-escalation | Guru tidak bisa更改 device status / classroom membership miliknya |
| Anti-IDOR | Semua query device/session difilter `classroom_id` milik user yang diminta |
| Mass assignment | `$fillable` eksplisit; `$guarded` untuk kolom sensitif |
| Rahasia | Hanya `.env`; `VITE_*` bersifat publik → tidak boleh berisi rahasia |
| Transport | HTTPS/WSS wajib di luar jaringan dev terisolasi (dokumen di `DEPLOYMENT.md`) |
| Port | Tidak ada listener inbound di PC siswa; Reverb hanya bind ke IP LAN |
| Log audit | Login/logout, CRUD classroom, approve/disable/rotate device, start/stop monitoring |
| Data layar | Tidak masuk DB; cache file TTL 120 detik; dihapus oleh job terjadwal |
| Error | `APP_DEBUG=false` di produksi; `bootstrap/app.php` tidak mengirim stack trace ke klien |

---

## 6. Alur Fitur Utama

### 6.1 Registrasi Perangkat (2 langkah, aman)

```
Guru (UI)                          Backend                        Agent (C#)
   │ "Buat kode enrolling"  ──────▶ buat DeviceEnrollmentCode
   │ ◀──── kode "CMR-XXXX-XXXX"    (hash sha256 disimpan)
   │
   │                                   ◀──── POST /api/agent/enroll
   │                                        {code, uuid, hostname, os}
   │                                   validasi kode + TTL + belum dipakai
   │                                   buat Device (status=pending)
   │                                   terbitkan Sanctum token (abilities:
   │                                     device:heartbeat, device:frame)
   │                                   ◀──── 201 {device_id, token, api_base}
   │                                   simpan token di DPAPI (Windows)
   │
   │ daftarkan device (pending)  ──────▶  device perlu di-approve guru/admin
```

### 6.2 Heartbeat & Status

```
Agent  ──POST /api/agent/heartbeat──▶  update last_seen_at, ip, os, versi
                                          status online bila last_seen < 60 dtk
Browser ◀──Reverb "device.status"──  broadcast event ke channel publik guru
```

### 6.3 Pratinjau Layar (Fase 7 — on-demand, frekuensi rendah)

```
Guru klik "Lihat Layar"
  └─▶ POST /api/monitoring/sessions {device_id, quality, fps}
        ├─ Otorisasi: role ∈ {admin,teacher} ∧ anggota classroom ∧ device approved
        ├─ Buat session (status=active) + audit log "monitoring.started"
        └─ Reverb publish → device.{id}: "capture.requested"
Agent (poll ≤5 dtk)  ──▶ GET /api/agent/commands
        └─▶ lihat capture.requested untuk session milik device ini
        └─▶ tangkap layar → resize max_width → encode JPEG(quality)
        └─▶ POST /api/agent/sessions/{uuid}/frames  (binary JPEG)
              └─▶ ScreenFrameStore::put() → cache file TTL 120 dtk
              └─▶ session frames_count++ ; Reverb publish ke teacher.{id}
Guru  ◀──Reverb "monitoring.frame"──  {frame_id, width, height, bytes}
  └─▶ GET /api/monitoring/sessions/{uuid}/frames/{frame_id}
        └─ auth session + policy check → 200 image/jpeg (no-store)
Guru klik "Hentikan"
  └─▶ POST /api/monitoring/sessions/{uuid}/stop
        └─ session=stopped ; audit "monitoring.stopped"
        └─ Agent polling melihat status → Agency menyembunyikan indikator
```

**Aturan keras:** Agent **hanya** menangkap layar bila ada `capture.requested` aktif
berlalu yang dibuat server setelah otorisasi. Tidak ada polling pasif, tidak ada
kiriman gambar tanpa diminta.

---

## 7. Catatan Keputusan Arsitektur

| # | Keputusan | Alasan |
|---|---|---|
| D1 | Inertia + React 19 + TS (bukan Livewire penuh) | Memenuhi spesifikasi; React diperlukan untuk grid perangkat real-time & viewer monitoring. |
| D2 | Halaman auth tetap **Blade/Fortify** | Fortify sudah handling 2FA, konfirmasi password, reset. Mencegah pekerjaan ulang yang rapuh. Diformat ulang dengan tema ClassMonitor + Bahasa Indonesia. |
| D3 | Halaman `/settings/*` tetap **Livewire** sementara | 2FA + recovery codes di React = effort besar & risiko regresi keamanan. Ditandai sebagai pengecualian sementara; Livewire bisa dihapus setelah settings dipindah ke React. |
| D4 | Agent memakai **polling HTTPS**, bukan WebSocket | Protokol Reverb (Pusher-compatible) sulit & rapuh diimplementasi di C#. Polling HTTPS otomatis aman lewat proxy/firewall, dan tetap *outbound only*. |
| D5 | Frame layar disimpan di **cache file**, bukan DB | Memenuhi syarat "jangan simpan screenshot secara default" & "jangan simpan konten layar sensitif di DB". TTL pendek + auto-cleanup. |
| D6 | Sanctum untuk token agent | Menyediakan hashing SHA-256 built-in, revocation, abilities, `last_used_at` — persis kebutuhan "jangan simpan token plaintext". |
| D7 | Enum database (`enum` MySQL) untuk role/status | Query lebih eksplisit & index-friendly; tetap string di layer PHP via Enum. |
| D8 | Bahasa Indonesia di UI + validasi | `APP_LOCALE=id`, `lang/id/validation.php` + pesan kustom per FormRequest. |

---

## 8. Dependency yang Akan Ditambahkan

### Composer (require)

```
laravel/sanctum ^4.0        # token API untuk agent
laravel/reverb  ^1.0        # server WebSocket realtime
```
(Dipakai: `laravel/fortify`, `laravel/tinker`, `laravel/pail`, `laravel/boost` — **tidak diubah**.)

### NPM (dependencies + devDependencies)

```
dependencies:
  react  react-dom  @inertiajs/react  @tanstack/react-query
  laravel-echo  pusher-js  axios  clsx  tailwind-merge  lucide-react
  @radix-ui/react-dialog  @radix-ui/react-dropdown-menu  @radix-ui/react-select
  @radix-ui/react-tooltip  @radix-ui/react-switch  @radix-ui/react-tabs
devDependencies:
  typescript  @types/react  @types/react-dom  @vitejs/plugin-react
```

### Dihapus (setelah migrasi React selesai & diverifikasi)

```
livewire/livewire   livewire/flux      (Halaman /settings/* masih butuh livewire —
                                          livewire ditunda penghapusan till Phase 9)
```

### .NET (Phase 6)

```
Microsoft.NET.Sdk          (net8.0-windows, UseWPF=true)
CommunityToolkit.Mvvm      (MVVM Toolkit — tanpa dependensi berat)
System.Drawing.Common     (Windows only, terkandung di WindowsDesktop SDK)
xunit / FluentAssertions   (testing)
Microsoft.Extensions.Http  (HttpClient + retry/resilience)
```

---

## 9. Milestone Implementasi (berurutan)

> Setiap milestone menghasilkan **aplikasi yang tetap jalan**, test lulus, dan commit git.

| Milestone | Fase | Cakupan | Keluaran yang Diverifikasi |
|---|---|---|---|
| **M0** | 1–2 | Audit lingkungan, arsitektur, instalasi tool (Git/MySQL/.NET), repo git | `docs/ENVIRONMENT.md`, `docs/ARCHITECTURE.md`, baseline commit |
| **M1** | 3 | **Fondasi**: migrasi MySQL, Inertia+React+TS+Tailwind, locale `id`, auth Fortify direstyle, app shell (sidebar/header), dashboard dengan statistik DB nyata | Teacher login → melihat dashboard dengan angka asli dari DB |
| **M2** | 4 | **Manajemen kelas & perangkat**: model/migrasi/policy, CRUD classroom, CRUD device, assign ke classroom, approve/disable, generate kredensial, revoke/rotate, halaman audit | Guru menambah classroom + mendaftarkan device, kredensial tampil sekali |
| **M3** | 5 | **Registrasi & heartbeat aman**: Sanctum, enrollment code, `/api/agent/enroll`, `/api/agent/heartbeat`, rate limit, last-seen, status online/offline | Enrollment code ditukar jadi token; heartbeat memperbarui last_seen |
| **M4** | 6 | **Agent C# WPF**: solusi .NET, UI agent, DPAPI token store, heartbeat loop, reconnect, indikator monitoring | Agent berjalan, register, heartbeat terlihat di dashboard |
| **M5** | 7 | **Pratinjau layar terotorisasi**: service sesi, endpoint frame, ScreenFrameStore, Reverb, viewer React | Guru melihat layar PC siswa yang sah; audit tercatat |
| **M6** | 8 | **Performa & keandalan**: antrean, retry/backoff, pagination, cache, timeout, reconnection agent, health check | Uji beban kecil & uji kegagalan koneksi |
| **M7** | 9 | **Test & dokumentasi**: Pest feature/unit, xUnit agent, `SETUP.md`, `API.md` | `php artisan test` & `dotnet test` hijau |
| **M8** | 10 | **Panduan deployment**: `DEPLOYMENT.md` untuk jaringan lab Windows, HTTPS/WSS, service, firewall, backup | Dokumen siap pakai untuk operator sekolah |

---

## 10. Perintah Menjalankan Dev Environment

### 10.1 Satu kali (setup)

```powershell
# Tooling sistem (butuh UAC untuk MySQL & .NET Desktop Runtime)
winget install --id Git.Git                     --exact --source winget
winget install --id Oracle.MySQL                --exact --source winget
winget install --id Microsoft.DotNet.SDK.8      --exact --source winget
winget install --id Microsoft.DotNet.DesktopRuntime.8 --exact --source winget

# Node 22 LTS via nvm (Herd sudah membawa nvm)
nvm install 22 ; nvm use 22

# Dependency aplikasi
composer install
npm install

# .env
Copy-Item .env.example .env
php artisan key:generate
```

### 10.2 Database MySQL

```powershell
# Buat database + user khusus aplikasi (JANGAN pakai root aplikasi)
mysql -u root -p -e "CREATE DATABASE classmonitor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p -e "CREATE USER 'classmonitor'@'localhost' IDENTIFIED BY '<password-kuat>';"
mysql -u root -p -e "GRANT ALL PRIVILEGES ON classmonitor.* TO 'classmonitor'@'localhost'; FLUSH PRIVILEGES;"

php artisan migrate --seed
```

### 10.3 Menjalankan

```powershell
# Semua service sekaligus (server + queue + reverb + vite)
composer dev
# atau manual:
php artisan serve            # http://127.0.0.1:8000
php artisan queue:work --tries=3
php artisan reverb:start    # WebSocket :8080
npm run dev                 # Vite HMR
```

### 10.4 Alias domain (Herd)

```powershell
herd link classmonitor       # → http://classmonitor.test
```

### 10.5 Verifikasi

```powershell
php artisan test             # feature + unit
composer lint                # Pint (PSR-12)
npm run build                # build aset produksi
dotnet test agent/tests/ClassMonitor.Agent.Tests/ClassMonitor.Agent.Tests.csproj
```

---

## 11. Matriks Manufacturer→Konsumen Endpoint

| Endpoint | Method | Auth | Rate Limit | Otorisasi |
|---|---|---|---|---|
| `/api/agent/enroll` | POST | kode enrolling | 10/menit/IP | kode valid + belum kedaluwarsa |
| `/api/agent/heartbeat` | POST | Sanctum `device:heartbeat` | 120/menit/token | token sah + device aktif |
| `/api/agent/commands` | GET | Sanctum `device:heartbeat` | 120/menit/token | hanya perintah untuk device itu |
| `/api/agent/sessions/{uuid}/frames` | POST | Sanctum `device:frame` | 120/menit/token | session aktif + device cocok |
| `/api/monitoring/sessions` | POST | session web | 30/menit/user | policy: anggota classroom + device approved |
| `/api/monitoring/sessions/{uuid}` | GET | session web | 60/menit/user | policy: pembuat atau admin |
| `/api/monitoring/sessions/{uuid}/frames/{frameId}` | GET | session web | 120/menit/user | policy: session milik user + device classroom |
| `/api/monitoring/sessions/{uuid}/stop` | POST | session web | 30/menit/user | policy: pembuat sesi |
| `/api/devices` (web) | GET/POST | session web | — | policy: admin/owner |
| `/api/classrooms` (web) | GET/POST | session web | — | policy: admin/owner |

---

## 12. Definition of Done (per milestone)

- [ ] `php artisan test` → semua lulus (tidak boleh turun dari 33 test baseline)
- [ ] `composer lint` → Pint bersih
- [ ] `npm run build` → sukses, tanpa error TypeScript
- [ ] Tidak ada kredensial hardcoded; semua lewat `.env`
- [ ] Migrasi baru memiliki test
- [ ] Semua endpoint terotorisasi server-side (bukan hanya UI)
- [ ] Pesan validasi Bahasa Indonesia
- [ ] Loading / kosong / error / disconnected state terlihat di UI
- [ ] Komentar Indonesia pada kode yang belum jelas
- [ ] `docs/` diperbarui bila arsitektur berubah

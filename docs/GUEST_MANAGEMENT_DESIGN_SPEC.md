# Guest Management System — Spesifikasi Desain UI/UX (Siap Figma)

Versi: 1.0 · Tanggal: 24 November 2026
Produk: **Guest Management System** — sistem manajemen kunjungan tamu berbasis web untuk sekolah/instansi.
Deliverable: **dokumen spesifikasi siap ditransfer ke Figma** (bukan file `.fig`).
Fokus putaran pertama: **fondasi desain + Login + Dashboard Admin + Dashboard Petugas + Scan QR**.

> Catatan: dokumen ini sengaja tidak membuat file Figma karena tidak ada integrasi Figma di
> lingkungan ini. Ikuti §1 untuk membuat file Figma baru bernama **Guest Management System**
> dan memindahkan token/komponen/frame yang dideskripsikan di bawah.

---

## 1. Cara pakai dokumen ini di Figma

1. Buat file Figma baru, beri nama **Guest Management System**.
2. Buat pages berikut (urutan ini penting kerapiannya):

   | Page | Isi |
   |---|---|
   | `00 — Cover` | Judul produk, versi 1.0, tanggal, daftar page, singkat arah desain |
   | `01 — Design System` | Variables, typography, spacing, radius, shadow, ikon, komponen |
   | `02 — Login` | Desktop 1440×900, Mobile 390×844, semua state |
   | `03 — Admin Dashboard` | Desktop, Mobile, semua state |
   | `04 — Petugas Dashboard` | Desktop, Mobile, semua state |
   | `05 — Scan QR` | Desktop, Mobile, modal verifikasi + modal error |
   | `06 — Flow & Handoff` | Peta alur, state matrix, mapping ke Tailwind/React/Laravel |

3. Di `01 — Design System`, buat **Figma Variables** dengan nama persis seperti di §2
   (mis. `color/primary/navy`, `radius/card`, `space/6`). Pakai variable untuk semua
   warna, jarak, dan radius agar perubahan global langsung merambat.
4. Buat komponen utama di page `01`, lalu **instance**-kan di halaman lain. Gunakan
   Auto Layout untuk setiap kartu, baris tabel, dan form.
5. Konvensi penamaan layer/frame: `Page/Section/Component–State`, contoh:
   `Admin/Stats/Card–Default`, `Scan/Modal-Verification–Success`,
   `Login/Form/Password–Visible`.
6. Tiap halaman desktop memakai artboard **1440×900**; artboard mobile **390×844**.
   Gunakan grid 12 kolom, margin 32px, gutter 24px.

---

## 2. Design System / Fondasi

### 2.1 Prinsip

1. **Tenang dan rapi**: banyak ruang kosong, sedikit warna, tidak ada dekorasi berlebih.
2. **Navy sebagai identitas**, **biru sebagai aksi**. Navy untuk struktur/sidebar, biru untuk CTA dan fokus.
3. **Satu bahasa visual**: radius, shadow, tinggi input, dan badge identik di semua halaman.
4. **Status selalu terlihat**: setiap tamu punya badge status yang konsisten (lihat §5).
5. **Desktop first**, tetapi frame mobile tetap dibuat untuk validasi responsivitas.

### 2.2 Warna

| Token Figma | Hex | Pemakaian |
|---|---|---|
| `color/primary/navy` | `#172554` | Sidebar, header teks kuat, panel login kiri |
| `color/primary/navy-hover` | `#1E3A6B` | Hover sidebar item, tombol navy |
| `color/primary/navy-soft` | `#E8EDF7` | Avatar fallback, latar ikon netral |
| `color/primary/navy-tint` | `#F4F7FC` | Latar tipis panel |
| `color/secondary/blue` | `#2563EB` | Tombol utama, link, fokus, grafik |
| `color/secondary/blue-hover` | `#1D4ED8` | Hover tombol utama |
| `color/secondary/blue-soft` | `#EFF6FF` | Latar kotak ikon, info box |
| `color/secondary/blue-ring` | `rgba(37,99,235,.25)` | Focus ring |
| `color/background` | `#F8FAFC` | Latar aplikasi |
| `color/surface` | `#FFFFFF` | Kartu, tabel, modal, input |
| `color/border` | `#E2E8F0` | Border kartu/input/tabel |
| `color/divider` | `#F1F5F9` | Pemisah baris |
| `color/text/strong` | `#0F172A` | Judul, angka statistik |
| `color/text/body` | `#334155` | Paragraf, isi tabel |
| `color/text/muted` | `#64748B` | Label, helper, meta |
| `color/text/subtle` | `#94A3B8` | Placeholder, kapasi rendah |
| `color/success/bg` / `text` / `solid` | `#DCFCE7` / `#166534` / `#16A34A` | Badge berhasil, tren naik |
| `color/warning/bg` / `text` / `solid` | `#FEF3C7` / `#92400E` / `#F59E0B` | Badge menunggu, VIP |
| `color/danger/bg` / `text` / `solid` | `#FEE2E2` / `#991B1B` / `#DC2626` | Error, QR tidak valid |
| `color/overlay` | `rgba(15,23,42,.45)` | Latar modal |

Turunan warna yang sering dipakai: `navy-100 #E8EDF7`, `blue-100 #DBEAFE`,
`slate-50 #F8FAFC`, `slate-100 #F1F5F9`, `slate-200 #E2E8F0`.

### 2.3 Tipografi

Font: **Inter** (Google Fonts / `@fontsource/inter`). Weight yang dipakai: 400, 500, 600, 700.

| Token | Ukuran/Line height | Weight | Letter spacing | Pemakaian |
|---|---|---|---|---|
| `type/display` | 36/44 | 700 | -0.02em | Headline panel login |
| `type/h1` | 30/38 | 700 | -0.02em | Judul halaman besar |
| `type/h2` | 24/32 | 600 | -0.01em | Judul halaman, judul card |
| `type/h3` | 18/28 | 600 | 0 | Subjudul card, nama tamu di modal |
| `type/h4` | 16/24 | 600 | 0 | Label kuat, tombol |
| `type/body-lg` | 16/24 | 400 | 0 | Paragraf intro |
| `type/body` | 14/20 | 400 | 0 | Isi tabel, form value |
| `type/body-sm` | 13/18 | 400 | 0 | Label field, meta |
| `type/caption` | 12/16 | 500 | 0 | Helper text, badge |
| `type/overline` | 11/14 | 600 | 0.08em, uppercase | Label menu sidebar |
| `type/mono` | 12/18 | 500 | 0.02em | Kode kunjungan / referensi |

### 2.4 Spacing, radius, shadow

- **Spacing (base 4px):** `space/0=0`, `1=4`, `2=8`, `3=12`, `4=16`, `5=20`, `6=24`, `8=32`, `10=40`, `12=48`, `16=64`.
- **Radius:** `radius/xs=6`, `radius/sm=8` (input, tombol), `radius/card=12` (kartu, tabel), `radius/lg=16` (modal, panel form), `radius/xl=20`, `radius/full=9999` (badge, avatar).
- **Shadow:**
  - `shadow/xs`: `0 1px 2px rgba(15,23,42,.05)`
  - `shadow/sm`: `0 1px 3px rgba(15,23,42,.08), 0 1px 2px rgba(15,23,42,.04)`
  - `shadow/md`: `0 4px 12px rgba(15,23,42,.08)`
  - `shadow/lg`: `0 12px 32px rgba(15,23,42,.12)`
  - `shadow/focus`: `0 0 0 3px rgba(37,99,235,.25)`

### 2.5 Layout & breakpoint

| Item | Ukuran |
|---|---|
| Sidebar desktop | 248px (collapsed 72px) |
| Header | 72px tinggi |
| Content padding | 32px semua sisi |
| Max content width | 1280px |
| Grid | 12 kolom, gutter 24px |
| Kartu statistik | span 3 kolom, tinggi 132px, padding 24px |
| Card umum | padding 24px, radius 12 |
| Input / button height | 40px (button CTA 44px) |
| Table row height | 64px |
| Modal width | 480px (verifikasi tamu 560px) |
| Breakpoint | Desktop ≥1280 · Tablet 768–1279 · Mobile <768 |

### 2.6 Ikon & motion

- Ikon: **Lucide**, stroke `1.75`, ukuran `16` (inline), `20` (menu/tombol), `24` (stat card).
- Ikon yang sering dipakai: `layout-dashboard`, `users`, `user-plus`, `qr-code`, `clipboard-list`,
  `file-bar-chart`, `settings`, `scan-line`, `bell`, `search`, `eye`, `eye-off`, `download`,
  `printer`, `mail`, `log-out`, `check-circle-2`, `alert-circle`, `clock`, `map-pin`,
  `building-2`, `calendar-days`, `arrow-up-right`.
- Motion: hover `150ms ease-out`, modal masuk `200ms ease-out`, garis scan berulang `2.4s linear`.
- Hindari animasi dekoratif lain; transisi hanya untuk umpan balik interaksi.

---

## 3. Pustaka komponen reusable

Buat komponen-komponen ini sebagai **Figma Component** dengan varian.

| Komponen | Varian | State wajib |
|---|---|---|
| `Button` | Primary, Secondary, Ghost, Danger, Icon-only | Default, Hover, Focus, Disabled, Loading |
| `Input` | Text, Email, Password, Number, Date, Textarea | Default, Focus, Error, Disabled, With leading/trailing icon |
| `Select` | Single, With label | Default, Open, Selected, Error |
| `Checkbox` | 16×16, radius 4 | Unchecked, Checked, Indeterminate, Disabled |
| `Card` | Stat, Content, Table wrapper | Default, Hover (jika clickable) |
| `Badge` | Success, Warning, Danger, Info, Neutral | With dot / without dot |
| `Avatar` | 36px, 40px, 56px | Image, Initials |
| `Table` | Header, Row, Empty row | Default, Hover, Selected |
| `Pagination` | Prev, Number, Next | Default, Active, Disabled |
| `Modal` | Small 480, Medium 560 | Default, Success, Warning, Error |
| `Toast` | Success, Warning, Error, Info | Default, With close |
| `SidebarItem` | With icon, With badge | Default, Active, Hover |
| `Header` | Admin, Petugas | Default, Notification open, User menu open |
| `EmptyState` | Table, List | Illustration + CTA |
| `Skeleton` | Card, Table row | Loading |
| `NoticeBanner` | Info, Error | Default, Dismissible |

### Spesifikasi komponen kunci

**Button Primary** — tinggi 44 (CTA) atau 40 (inline), padding 16 horizontal, radius 8,
background `#2563EB`, teks `#FFFFFF` `type/h4`, icon 16 di kiri dengan gap 8.
Hover `#1D4ED8`; disabled background `#CBD5E1`, teks `#F8FAFC`, cursor not-allowed;
loading: spinner 16 menggantikan icon, teks tetap.

**Input** — label `type/body-sm` 600 warna `#334155` di atas dengan gap 8; field tinggi 40,
radius 8, border `#E2E8F0`, background white, padding 12, placeholder `#94A3B8`.
Focus: border `#2563EB` + `shadow/focus`. Error: border `#DC2626`, helper `type/caption`
warna danger di bawah dengan gap 4. Password punya trailing icon `eye`/`eye-off` 20px.

**Badge status** — tinggi 24, radius full, padding horizontal 10, font `type/caption` 600,
dot 6px optional dengan gap 6. Lihat kosakata status di §5.

**Card** — background white, border `#E2E8F0`, radius 12, `shadow/sm`, padding 24.
Header kartu: judul `type/h3`/`type/h4` + aksi kanan berupa link `type/caption` biru.

**Modal** — overlay `color/overlay`, card white radius 16 `shadow/lg`, padding 24/28.
Header: icon circle 40 dengan latar sesuai state + judul `type/h2`; body `type/body`;
footer: tombol Secondary di kiri, Primary di kanan, gap 12, rata kanan.

**Toast** — posisi kanan atas 24px dari tepi, lebar 360, radius 12, `shadow/md`, padding 16,
icon 20 + teks `type/body`, tombol close 16.

---

## 4. Mock data untuk prototype

Data ini dipakai di semua frame. Field dengan tanda `†` **belum ada di skema DB sekarang**
dan perlu migrasi saat implementasi (lihat §8).

```json
{
  "admin": { "name": "Andi Pratama", "email": "admin@sekolah.test", "role": "Admin" },
  "officer": { "name": "Rina Wulandari", "email": "petugas@sekolah.test", "role": "Petugas" },
  "chart": [
    { "day": "Sen", "value": 12 }, { "day": "Sel", "value": 18 },
    { "day": "Rab", "value": 15 }, { "day": "Kam", "value": 22 },
    { "day": "Jum", "value": 9 },  { "day": "Sab", "value": 4 },
    { "day": "Min", "value": 2 }
  ],
  "guests": [
    {
      "id": 1, "name": "Budi Santoso", "email": "budi@mandiri.co.id",
      "phone": "0812-3456-7890", "institution": "PT Mandiri Jaya",
      "address": "Jl. Sudirman No. 12, Jakarta", "purpose": "Rapat kerja",
      "host": "Ibu Sari (Kepala Cabang)", "visit_date": "24 Nov 2026",
      "visit_time": "09:00", "notes": "Membawa dokumen proposal.",
      "qr_token": "GMS-2026-0001", "qr_status": "Terpakai",
      "visit_status": "Berkunjung", "email_status": "Terkirim",
      "checked_in_at": "09:04", "checked_out_at": null,
      "officer": "Rina Wulandari", "initials": "BS", "avatar_tone": "navy"
    },
    {
      "id": 2, "name": "Siti Aminah", "email": "siti@pendidikan.go.id",
      "phone": "0813-2222-1100", "institution": "Dinas Pendidikan Kota",
      "address": "Jl. Merdeka No. 5", "purpose": "Koordinasi program",
      "host": "Bapak Agus", "visit_date": "24 Nov 2026", "visit_time": "10:30",
      "notes": "", "qr_token": "GMS-2026-0002", "qr_status": "Aktif",
      "visit_status": "Terjadwal", "email_status": "Terkirim",
      "checked_in_at": null, "checked_out_at": null,
      "officer": "—", "initials": "SA", "avatar_tone": "blue"
    },
    {
      "id": 3, "name": "Rizky Pratama", "email": "rizky@teknologi.id",
      "phone": "0857-9000-1122", "institution": "PT Teknologi Nusantara",
      "address": "Jl. Gatot Subroto", "purpose": "Presentasi produk",
      "host": "Tim IT", "visit_date": "24 Nov 2026", "visit_time": "11:15",
      "notes": "Butuh akses wifi tamu.", "qr_token": "GMS-2026-0003",
      "qr_status": "Aktif", "visit_status": "Check-in", "email_status": "Terkirim",
      "checked_in_at": "11:10", "checked_out_at": null,
      "officer": "Rina Wulandari", "initials": "RP", "avatar_tone": "navy"
    },
    {
      "id": 4, "name": "Dewi Lestari", "email": "dewi@universitas.ac.id",
      "phone": "0811-7788-9001", "institution": "Universitas Nusantara",
      "address": "Kampus A, Lt. 3", "purpose": "Kunjungan riset",
      "host": "Ibu Ratna", "visit_date": "24 Nov 2026", "visit_time": "08:45",
      "notes": "", "qr_token": "GMS-2026-0004", "qr_status": "Terpakai",
      "visit_status": "Check-out", "email_status": "Terkirim",
      "checked_in_at": "08:42", "checked_out_at": "10:20",
      "officer": "Rina Wulandari", "initials": "DL", "avatar_tone": "blue"
    },
    {
      "id": 5, "name": "Fajar Hidayat", "email": "fajar@mitra.biz",
      "phone": "0821-4455-6677", "institution": "CV Mitra Abadi",
      "address": "Jl. Ahmad Yani", "purpose": "Serah terima dokumen",
      "host": "Bagian Umum", "visit_date": "24 Nov 2026", "visit_time": "13:00",
      "notes": "", "qr_token": "GMS-2026-0005", "qr_status": "Aktif",
      "visit_status": "Terjadwal", "email_status": "Menunggu",
      "checked_in_at": null, "checked_out_at": null,
      "officer": "—", "initials": "FH", "avatar_tone": "navy"
    },
    {
      "id": 6, "name": "Maya Kartika", "email": "maya@studio-kreatif.id",
      "phone": "0812-9988-7766", "institution": "Studio Kreatif",
      "address": "Jl. Melati No. 8", "purpose": "Diskusi desain",
      "host": "Tim Komunikasi", "visit_date": "23 Nov 2026", "visit_time": "14:30",
      "notes": "", "qr_token": "GMS-2026-0006", "qr_status": "Kedaluwarsa",
      "visit_status": "Tidak Hadir", "email_status": "Gagal",
      "checked_in_at": null, "checked_out_at": null,
      "officer": "—", "initials": "MK", "avatar_tone": "blue"
    },
    {
      "id": 7, "name": "Agus Setiawan", "email": "agus@kesehatan.go.id",
      "phone": "0813-5566-7788", "institution": "Dinas Kesehatan",
      "address": "Jl. Sehat No. 3", "purpose": "Audit fasilitas",
      "host": "Bapak Winarto", "visit_date": "23 Nov 2026", "visit_time": "09:15",
      "notes": "", "qr_token": "GMS-2026-0007", "qr_status": "Terpakai",
      "visit_status": "Check-out", "email_status": "Terkirim",
      "checked_in_at": "09:20", "checked_out_at": "11:45",
      "officer": "Rina Wulandari", "initials": "AS", "avatar_tone": "navy"
    },
    {
      "id": 8, "name": "Nadia Putri", "email": "nadia@hukum.ac.id",
      "phone": "0856-1122-3344", "institution": "Fakultas Hukum",
      "address": "Kampus B", "purpose": "Pengambilan data",
      "host": "Ibu Sari", "visit_date": "22 Nov 2026", "visit_time": "10:00",
      "notes": "", "qr_token": "GMS-2026-0008", "qr_status": "Terpakai",
      "visit_status": "Check-out", "email_status": "Terkirim",
      "checked_in_at": "10:02", "checked_out_at": "12:10",
      "officer": "Rina Wulandari", "initials": "NP", "avatar_tone": "blue"
    }
  ],
  "notifications": [
    { "title": "Tamu baru ditambahkan", "body": "Fajar Hidayat — 10 menit lalu", "tone": "info" },
    { "title": "Check-in berhasil", "body": "Rizky Pratama — 11:10", "tone": "success" },
    { "title": "Email gagal dikirim", "body": "Maya Kartika — kemarin", "tone": "danger" }
  ]
}
```

## 5. Kosakata status (pakai di semua halaman)

| Domain | Status | Badge |
|---|---|---|
| QR Code | `Aktif` | Success (dot hijau) |
| QR Code | `Terpakai` | Neutral (dot abu) |
| QR Code | `Kedaluwarsa` | Warning (dot kuning) |
| QR Code | `Tidak Valid` | Danger (dot merah) |
| Kunjungan | `Terjadwal` | Info/Blue |
| Kunjungan | `Check-in` | Success |
| Kunjungan | `Berkunjung` | Blue solid |
| Kunjungan | `Check-out` | Neutral |
| Kunjungan | `Tidak Hadir` | Danger/Warning |
| Email | `Terkirim` | Success |
| Email | `Menunggu` | Warning |
| Email | `Gagal` | Danger |

---

## 6. Spesifikasi halaman

### 6.1 Login — `02 — Login`

**Tujuan:** autentikasi untuk dua role, dengan visual penerimaan tamu.
**Route nanti:** `/login` (Fortify). Demo prototype: tombol role untuk simulasi.

**Desktop 1440×900 — komposisi:**

| Area | Ukuran | Spesifikasi |
|---|---|---|
| Panel kiri | 792×900 (55%) | Background `#172554`, padding 64 |
| Panel kanan | 648×900 | Background `#F8FAFC`, card form terpusat |

**Panel kiri (atas → bawah):**
1. Brand row: rounded square 40×40 `#2563EB` berisi ikon `scan-line` putih 20; jarak 12;
   teks “Guest Management System” `type/h4` 600 putih.
2. Spacer 48.
3. Headline `type/display`: “Kelola kunjungan tamu dengan rapi, cepat, dan profesional.”
   Putih, max width 520.
4. Subhead `type/body-lg`, putih opacity 80%: “Satu tempat untuk pendaftaran, undangan QR,
   check-in, dan pelaporan kunjungan sekolah Anda.”
5. Ilustrasi (sekitar 460×300, di tengah): kartu tamu mengambang dengan avatar, badge QR,
   dan tiga kartu kecil bertumpuk (Navy muda, Blue, white) dengan shadow lg. Tambahkan
   motif QR halus berupa kotak-kotak 4px opacity 8%. Bukan foto stock.
6. Footer panel: “Sistem Manajemen Kunjungan Sekolah & Instansi” `type/caption` putih 60% +
   “Versi 1.0” di kanan.

**Panel kanan — card form** (420×auto, radius 16, shadow md, background white, padding 40):
1. Small logo 32 + “Selamat datang kembali” `type/h2`.
2. Helper `type/body` muted: “Masuk untuk mengelola kunjungan tamu.”
3. Gap 32.
4. Field **Email**: label “Email”, placeholder `nama@instansi.go.id`, icon leading `mail`.
5. Field **Password**: label “Password”, trailing icon `eye`/`eye-off`, helper kanan “Lupa password?” biru 12.
6. Baris: Checkbox “Ingat saya” (kiri) + link “Lupa password?” (kanan) — pilih salah satu
   penempatan agar tidak duplikat; rekomendasi: checkbox di kiri, link di bawah field password.
7. Button **Masuk** full width, primary, h44, icon `log-in` opsional.
8. Divider tipis + teks “atau masuk sebagai (demo)” `type/caption` muted.
9. Dua tombol ghost berdampingan: “Admin” dan “Petugas” (untuk prototype; klik → dashboard sesuai role).
10. Footer card: “Belum punya akun? Hubungi administrator.” `type/caption` muted, tanggap.

**State yang dibuat:** `Default`, `Email-Error`, `Password-Error`, `Password-Visible`,
`Remember-Checked`, `Loading`, `Demo-Admin-Hover`, `Demo-Petugas-Hover`.

**Copy error:** “Email wajib diisi.” / “Format email tidak valid.” / “Password wajib diisi.”
**Mobile 390×844:** panel kiri jadi header 200px (logo + headline `type/h3`), card form
full width dengan margin 20, padding 24, ilustrasi disembunyikan.

**Interaksi:** klik “Masuk” dengan role Admin → `03 — Admin Dashboard`; role Petugas →
`04 — Petugas Dashboard`. Demo buttons melakukan hal sama tanpa validasi.

---

### 6.2 Admin Dashboard — `03 — Admin Dashboard`

**Tujuan:** ringkasan kunjungan + aksi cepat untuk admin.
**Route nanti:** `/admin` (redirect dari `/dashboard` untuk role admin).

**Shell (digunakan juga di halaman admin lain):**
- Sidebar 248×900, background `#172554`, fixed.
  - Brand row h72: logo 32 + “Guest MS” putih 16 600.
  - Label menu `type/overline` “MENU UTAMA” warna putih 45%, margin atas 24.
  - 8 item, tinggi 44, radius 8, gap 6, icon 20 + teks 14 500, warna putih 75%.
    Active: background `rgba(255,255,255,.12)`, teks putih, indicator kiri 3px `#2563EB`.
    Menu: **Dashboard** (active), Data Tamu, Tambah Tamu, QR Code Tamu, Data Petugas,
    Riwayat Kunjungan, Laporan, Pengaturan.
  - Bagian bawah: kartu profil 216×72, background `rgba(255,255,255,.08)`, radius 12,
    avatar 36 “AP”, nama “Andi Pratama”, “Administrator” caption, icon `log-out` kanan.
- Header 1192×72 di sebelah sidebar: background white, border-bottom `#E2E8F0`.
  - Kiri: breadcrumb “Dashboard” `type/body` muted.
  - Kanan: search 280×40 (icon `search`, placeholder “Cari tamu, kode kunjungan…”),
    bell 40 dengan dot biru 8, divider 1px, avatar 36 + “Andi Pratama” + chevron-down 16.

**Konten** (area x=280, y=104, lebar 1128, padding 32, background `#F8FAFC`):

1. **Page header** (h56):
   - Kiri: h1 `type/h2` “Ringkasan Kunjungan”; sub `type/body` muted
     “Pantau aktivitas tamu hari ini, Selasa 24 November 2026.”
   - Kanan: Button Primary “+ Tambah Tamu”.

2. **Stat cards** — grid 4 kolom (masing-masing span 3), gap 24, tinggi 132, radius 12,
   padding 24, `shadow/sm`:
   | Card | Icon | Value | Footer |
   |---|---|---|---|
   | Total Tamu | `users` | 248 | chip “↑ 12% dari bulan lalu” |
   | Tamu Hari Ini | `calendar-days` | 18 | chip “↑ 3 dari kemarin” |
   | Sedang Berkunjung | `clock` | 6 | teks muted “Update 1 menit lalu” |
   | Total Petugas | `user-check` | 12 | teks muted “2 aktif hari ini” |

   Struktur tiap card: icon box 40×40 radius 10 background `#EFF6FF`, icon 20 biru;
   label `type/body-sm` muted di bawah icon (gap 16); value `type/h1` navy; footer `type/caption`.

3. **Baris grafik** (gap 24, margin-top 24):
   - Card kiri span 8, tinggi 320: header “Grafik Kunjungan” + select “7 hari terakhir”.
     Bar chart 7 batang lebar 40, jarak merata, background batang `#2563EB` (hari ini `#172554`),
     radius atas 6, gridline `#F1F5F9`, label sumbu Y `0/10/20` caption muted, label X nama hari.
     Tooltip saat hover: “Rab — 15 tamu”.
   - Card kanan span 4, tinggi 320: “Status Kunjungan Hari Ini”. Empat baris progress:
     Terjadwal 6, Check-in 8, Berkunjung 6, Check-out 4; tiap baris label + nilai + progress bar
     6px radius full with warna sesuai status; total 18 tamu di header.

4. **Card tabel** (span 12, margin-top 24):
   - Header: “Aktivitas Kunjungan Terbaru” `type/h3` + link “Lihat semua →” biru.
   - Kolom: `Tamu` (avatar 36 + nama 14 600 + email 12 muted), `Instansi`, `Tujuan`,
     `Kode Kunjungan` (mono), `Check-in`, `Status` (badge), `Petugas`, `Aksi` (icon `eye` 16).
   - 5 baris dari mock data (id 1–5), tinggi 64, divider `#F1F5F9`, hover background `#F8FAFC`.
   - Footer: pagination “Menampilkan 1–5 dari 18” + tombol 1 2 3 ›.

**State:** `Default`, `Empty` (ilustrasi kotak masuk + “Belum ada kunjungan hari ini” + CTA
“Tambah Tamu”), `Loading` (skeleton 4 card + 5 baris), `Error` (banner merah “Gagal memuat data.
Coba lagi.” + tombol “Segarkan”).

**Interaksi:** klik kartu stat → halaman Data Tamu dengan filter terkait; bell → popover 360
berisi 3 notifikasi dari mock; avatar → menu “Profil / Pengaturan / Keluar”.

---

### 6.3 Petugas Dashboard — `04 — Petugas Dashboard`

**Tujuan:** ringkasan harian petugas + akses scan tercepat.
**Route nanti:** `/scan` sebagai landing, dashboard petugas bisa digabung di halaman yang sama
atau `/petugas` (lihat §8 catatan route).

**Shell:** sidebar 248 navy dengan 5 item: **Dashboard** (active), Scan QR Code, Tamu Hari Ini,
Riwayat Kunjungan, Profil Saya. Header serupa admin, tanpa search, kanan ada chip role
“Petugas” ber background `rgba(37,99,235,.12)` biru + avatar “RW”.

**Konten:**
1. Page header: h1 “Dashboard Petugas”, sub “Selamat pagi, Rina. Berikut ringkasan kunjungan
   hari ini.” Kanan: Button Primary dengan icon `scan-line` “Mulai Scan QR”.
2. 4 stat card (span 3, h132): **Total Tamu Hari Ini** 18, **Sudah Check-in** 12,
   **Belum Datang** 6, **Sudah Check-out** 4. Icon: `users`, `check-circle-2`, `clock-3`, `log-out`.
3. Grid:
   - Kiri span 8, card “Tamu Hari Ini” dengan tabs `Semua (18) / Belum Datang (6) /
     Sedang Berkunjung (6) / Selesai (4)`. Baris: avatar 36, nama + instansi, jam kunjungan,
     badge status, tombol akses: “Check-in” (biru) untuk `Terjadwal`, “Detail” (ghost) untuk lainnya.
     Tampilkan 5 baris dari mock.
   - Kanan span 4:
     - Card “Aksi Cepat”: ilustrasi QR mini 96×96, tombol full “Scan QR Code” primary,
       helper “Rata-rata check-in 8 detik.”
     - Card “Aktivitas Saya”: timeline 3 item dengan dot hijau/biru:
       “11:10 Check-in Rizky Pratama”, “09:04 Check-in Budi Santoso”,
       “08:42 Check-in Dewi Lestari”.

**State:** `Default`, `Empty` (“Belum ada tamu terjadwal hari ini”), `Loading`, `Error`.
**Interaksi:** tombol “Mulai Scan QR” dan tab aksi → `05 — Scan QR`.

---

### 6.4 Scan QR — `05 — Scan QR`

**Tujuan:** verifikasi tamu via kamera dengan modal konfirmasi.
**Route nanti:** `/scan` (role `admin,petugas`). Bisa diakses dari sidebar petugas.

**Desktop 1440×900:**
- Header halaman: h1 “Scan QR Code Tamu”, sub “Arahkan kamera ke QR code tamu untuk
  verifikasi check-in.” Kanan: Button Ghost “Input kode manual”.
- Grid konten: kiri span 8, kanan span 4, gap 24.

**Kiri — area kamera:**
1. Viewport 760×428, radius 16, background `#0F172A` (simulasi frame kamera lab:
   gradient navy + bentuk meja/pintu blur halus).
2. Overlay bingkai scan 260×260, centered: 4 corner bracket putih 3px, radius 12,
   panjang sisi 40px; garis horizontal biru `#2563EB` 2px beranimasi naik-turun.
3. Badge kiri atas “Kamera Depan” (pill hitam transparan, caption putih); badge kanan atas
   dot hijau + “Live”.
4. Bottom overlay (padding 16): Select “Kamera Utama (1080p)” lebar 220 + tombol
   Primary “Mulai Scan” (atau Secondary “Hentikan Scan” saat aktif).
5. Di bawah viewport (gap 16): baris icon `scan-line` + instruksi `type/body` muted:
   “Posisikan QR code di dalam bingkai hingga bunyi dering. Pastikan cahaya cukup.”

**Kanan:**
1. Card “Cara Check-In”: 3 langkah bernomor (lingkaran 24 biru-soft, angka biru):
   “Buka undangan tamu / Tunjukkan QR ke kamera / Konfirmasi data tamu”.
2. Card “Input Kode Manual”: input placeholder “GMS-2026-0000” + button “Cari Tamu”.
3. Card “Scan Terakhir”: 3 baris (avatar, nama, jam, badge status).

**Modal verifikasi (560×auto, overlay):**
- Header: icon circle 40 `#EFF6FF` + `qr-code` biru; judul “Verifikasi Tamu”; sub
  “Pastikan data tamu sesuai sebelum melakukan check-in.”
- Body atas: avatar 56 “BS” + nama `type/h3` “Budi Santoso” + instansi `type/body` muted.
- Grid detail 2 kolom, gap 16, tiap item label caption muted + value body 600:
  Tujuan kunjungan, Jadwal (24 Nov 2026 · 09:00), Kode kunjungan (mono #172554),
  Status QR (badge **Aktif** / **Terpakai**), Orang yang ditemui, No. referensi.
- Info box `#EFF6FF`, radius 8, padding 12: icon `check-circle-2` 16 biru + teks
  “QR code valid dan belum digunakan.”
- Footer: Secondary “Batal” + Primary “Konfirmasi Check-in”.

**State modal:**
| State | Judul | Warna icon | Pesan | Footer |
|---|---|---|---|---|
| `Verification` | Verifikasi Tamu | Biru | “QR code valid dan belum digunakan.” | Batal + Konfirmasi Check-in |
| `Success` | Check-in Berhasil | Hijau | “Budi Santoso berhasil check-in pukul 09:04.” | Selesai + Scan lagi |
| `AlreadyUsed` | Tamu Sudah Check-in | Kuning | “QR ini sudah dipakai pada 09:04. Tidak perlu check-in ulang.” | Tutup (confirm disabled) |
| `Invalid` | QR Code Tidak Valid | Merah | “Kode tidak ditemukan. Periksa kembali QR tamu.” | Coba Lagi |
| `Permission` | Izin Kamera Diperlukan | Biru | “Aktifkan izin kamera untuk memindai QR code.” | Aktifkan Kamera |

**Mobile 390×844:** viewport 342×192, modal jadi bottom sheet radius 20 atas,
tombol footer full width.

**Interaksi:** setelah “Konfirmasi Check-in”, status tamu berubah `Terjadwal → Check-in →
Berkunjung`, badge di dashboard dan daftar hari ikut berubah (state berbeda, sesuai permintaan).

---

## 7. Alur & state matrix

| Aksi | Dari | Ke | Perubahan state |
|---|---|---|---|
| Login Admin | Login | Admin Dashboard | role = `admin`, redirect `/admin` |
| Login Petugas | Login | Petugas Dashboard | role = `petugas`, redirect `/scan` |
| Tambah Tamu | Admin Dashboard | Form Tambah Tamu (roadmap) | tamu baru `Terjadwal`, QR `Aktif` |
| Preview QR | Data Tamu / QR Code Tamu | Modal QR (roadmap) | QR status terbaca |
| Kirim Email | QR Code Tamu | Halaman Kirim Email (roadmap) | email `Menunggu → Terkirim/Gagal` |
| Mulai Scan | Petugas Dashboard | Scan QR | kamera `Idle → Scanning` |
| Scan valid | Scan QR | Modal Verification | `Scanning → Found` |
| Konfirmasi | Modal Verification | Modal Success | `Terjadwal → Check-in → Berkunjung`, QR `Aktif → Terpakai` |
| Scan duplikat | Scan QR | Modal AlreadyUsed | tetap `Berkunjung`, tidak ada update |
| Scan invalid | Scan QR | Modal Invalid | tidak ada perubahan data |
| Check-out | Halaman Check-Out (roadmap) | Konfirmasi | `Berkunjung → Check-out` |

Aturan penting: **check-in hanya boleh sekali** (endpoint sudah mengembalikan 409 untuk
duplikat dan 404 untuk token tidak dikenal — selaras dengan mock state di atas).

---

## 8. Catatan handoff ke Laravel + React + Tailwind

### 8.1 Token → kode
- Tambahkan ke theme Tailwind (v4: `@theme` di `resources/css/app.css`):
  `--color-navy: #172554; --color-brand: #2563EB; --color-canvas: #F8FAFC;` dan turunannya.
- Font Inter: `font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;`
  (hapus ketergantungan Google Fonts CDN di layout; pakai font lokal/Vite).
- Ganti `font Plus Jakarta Sans` dan Tailwind CDN di `resources/views/layouts/event.blade.php`
  dengan build Vite jika halaman masih Blade.

### 8.2 Komponen → React
```
resources/js/components/layout/AppSidebar.tsx
resources/js/components/layout/AppHeader.tsx
resources/js/components/ui/{Button,Input,Badge,Card,Modal,Toast,Avatar,Table,Pagination}.tsx
resources/js/components/monitoring/...  (nanti: scanner)
resources/js/pages/auth/Login.tsx
resources/js/pages/admin/Dashboard.tsx
resources/js/pages/officer/Dashboard.tsx
resources/js/pages/officer/Scan.tsx
```
Gunakan `lucide-react` untuk ikon, `clsx` + `tailwind-merge` untuk kondisi kelas.

### 8.3 Field yang perlu ditambahkan ke migrasi `guests`
`phone`†, `institution`†, `address`†, `purpose`†, `host_name`†, `visit_date`†,
`visit_time`†, `notes`†, `check_out_at`†, `officer_id`† (FK users), `visit_status`†,
`qr_status`†, `email_status`†. Field lama yang dipertahankan: `name`, `email`, `category`,
`qr_token`, `email_sent_at`, `checked_in_at`.

### 8.4 Route/role
- `/login` (Fortify) → `DashboardController` sudah redirect: `admin → admin.dashboard`,
  `petugas → scan.index`.
- Jika ingin Petugas Dashboard terpisah dari `/scan`, tambahkan `petugas.dashboard` dan
  arahkan redirect petugas ke route itu; tombol “Mulai Scan” menuju `scan.index`.
- Middleware `role:admin,petugas` sudah ada (`app/Http/Middleware/RoleMiddleware.php`).

### 8.5 QR & email
- QR memakai `App\Support\QrCode` (BaconQrCode) → SVG 220 / PNG 300.
- Format kode visual di mock: `GMS-2026-0001`; di DB tetap `qr_token` UUID dari `Guest::booted()`.
- Nomor referensi email saat ini: `TRX-<10 karakter pertama token>`; untuk desain kartu
  undangan, tampilkan sebagai “No. Referensi”.

---

## 9. Roadmap halaman berikutnya (belum masuk putaran ini)

| Halaman | Ringkasan | Ketergantungan |
|---|---|---|
| Data Tamu | Tabel + avatar + search + filter tanggal/status + pagination | Field † di §8.3 |
| Tambah Tamu | Form 10 field + generate QR setelah simpan | Migrasi + `StoreGuestRequest` |
| QR Code Tamu | Daftar QR, preview, download, cetak, kirim undangan, kartu digital | `QrCode` + mailing |
| Kirim Email | Form email + preview + lampiran QR + status terkirim/menunggu/gagal | `email_status`† |
| Check-Out | Daftar tamu berkunjung + konfirmasi | `check_out_at`†, `officer_id`† |
| Riwayat Kunjungan | Tabel + search + filter tanggal | `visit_status`† |
| Laporan | Ringkasan & ekspor | Agregat kunjungan |
| Pengaturan / Profil | Akun, notifikasi, preferensi | — |

---

## 10. Definition of Done (Figma)

- [ ] File Figma bernama **Guest Management System** dengan 7 pages sesuai §1.
- [ ] Semua warna, typography, spacing, radius, shadow memakai **Variables** (bukan hardcode).
- [ ] Minimal 16 komponen reusable dari §3 dibuat sebagai Component, bukan copy-paste.
- [ ] Empat frame utama punya artboard Desktop 1440×900 **dan** Mobile 390×844.
- [ ] Setiap frame punya state lengkap: default, empty, error, loading, success.
- [ ] Modal Scan punya 5 state (Verification, Success, AlreadyUsed, Invalid, Permission).
- [ ] Semua copy Bahasa Indonesia, konsisten dengan §5 dan §6.
- [ ] Auto Layout digunakan pada kartu, baris tabel, dan form (tidak ada group statis).
- [ ] Page `06 — Flow & Handoff` berisi peta alur dan catatan mapping §8.
- [ ] Tidak ada teks “wireframe”, placeholder `lorem ipsum`, atau warna di luar token.

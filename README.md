# Lapas Kelas IIA Subang — Official Website & CMS

> **Note:** This is a real-world government institution website (an Indonesian correctional facility) built from scratch in native PHP + MySQL. The live content is in Indonesian (the target audience is the Indonesian public), but this summary is in English for international reviewers. For full technical documentation, see **[🇮🇩 Dokumentasi Lengkap (Bahasa Indonesia)](#1-persyaratan-server)** below.

A full-stack public institution website with a custom-built CMS — no framework, no page builder. Handles public-facing content, a digital visit-ticketing system with QR codes, a complaint/whistleblowing channel, and a full admin back office, deployed to standard shared hosting (Hostinger).

### Key features

- **Public site** — homepage, institution profile (officials, history, org chart), news/announcements with categories, photo/video/Instagram gallery, products made by inmates (SAE program), visit registration, complaint form (WBS/SP4N-LAPOR style), reintegration program tracker (parole/assimilation applications).
- **Digital visit ticketing** — visitors register online, get a QR-coded ticket, staff scan it on arrival to verify against the database (built on the `phpqrcode` library).
- **Custom CMS / admin panel** — role-based access control (admin/operator/PR staff, per-module permissions), news & gallery management with bulk actions, officials & org structure editor, site settings, letter template downloads, activity log.
- **Image pipeline** — uploads are automatically resized, compressed and converted to WebP, with auto-generated thumbnails (no external service, pure PHP GD).
- **Gallery flexibility** — supports native photo uploads, YouTube videos (any link format — `watch?v=`, `youtu.be/`, `shorts/` — is auto-converted to a proper embed URL), and Instagram post embeds, with URL validation on save.
- **Security basics covered**: CSRF tokens on every form, login rate-limiting/lockout, password reset via emailed token, role-based module access.

### Tech stack

| Layer | Choice |
|---|---|
| Backend | Native PHP 8.3 (no framework) |
| Database | MySQL (production) / SQLite (local dev, via a one-command mode switch) |
| Frontend | Tailwind CSS, vanilla JS (no SPA framework) |
| Image processing | PHP GD (resize, WebP conversion, thumbnails) |
| QR codes | `phpqrcode` (LGPL) |
| Testing | PHP CLI smoke tests + end-to-end HTTP flow tests (`scripts/*.php`), no PHPUnit — chosen to keep the stack dependency-free for shared hosting |

### Quick start (local)

```bash
git clone https://github.com/mochimamh21/website-lapas-subang.git
cd website-lapas-subang
npm install && npm run build:css      # compile Tailwind CSS
node scripts/mode.js local            # switch config to SQLite + localhost
php database/seed-sqlite.php          # create & seed the local database
php -S 127.0.0.1:8000                 # built-in PHP dev server
```
Then open `http://127.0.0.1:8000`. Default admin login: `admin` / `Admin#2025` (seeded, meant to be changed — this is sample data, not a real deployment's credentials).

For production deployment (Hostinger shared hosting) and the full module-by-module documentation, see the Indonesian section below.

### Screenshots

| | |
|---|---|
| **Homepage** | **Institution profile** |
| ![Homepage](docs/screenshots/01-beranda.png) | ![Profil](docs/screenshots/02-profil.png) |
| **Photo/video gallery** | **Admin dashboard** |
| ![Galeri](docs/screenshots/03-galeri.png) | ![Admin dashboard](docs/screenshots/06-admin-dashboard.png) |

---

# Website Resmi Lapas Kelas IIA Subang

Portal resmi Lembaga Pemasyarakatan Kelas IIA Subang — PHP native + MySQL, dirancang untuk shared hosting Hostinger.

---

## 1. Persyaratan Server

| Komponen | Versi minimum | Catatan |
|---|---|---|
| PHP | 8.0+ | Diuji PHP 8.3. Ekstensi: `pdo_mysql`, `mbstring`, `gd`, `fileinfo` |
| MySQL / MariaDB | 5.7 / 10.3+ | utf8mb4 |
| Apache / LiteSpeed | — | `.htaccess` disertakan |
| Node.js | 18+ | **Hanya untuk build CSS**, tidak perlu di server |

---

## 2. Struktur Direktori

```
lapas-subang/
├── index.php                  Beranda
├── profil.php                 Profil (sambutan, visi-misi, pejabat, sejarah, struktur, tupoksi)
├── berita.php                 Daftar berita + filter
├── berita-detail.php          Detail berita
├── galeri.php                 Galeri foto, video, produk SAE
├── kunjungan.php              Form pendaftaran kunjungan
├── tiket.php                  Tiket QR (printable)
├── lacak.php                  Lacak status pendaftaran
├── jadwal.php                 Jadwal & kuota
├── verifikasi-tiket.php       Verifikasi QR oleh petugas
├── program-integrasi.php      PB/CB/CMB/Asimilasi + tracker
├── pengaduan.php              Form pengaduan (WBS/SP4N/PPID)
├── sitemap.php, 404.php, robots.txt, .htaccess
│
├── config/
│   ├── config.php             ** KONFIGURASI UTAMA **
│   └── database.php           Koneksi PDO + helper query
│
├── includes/
│   ├── functions.php          Helper umum
│   ├── auth.php               Session, login, role
│   ├── queries.php            Query publik
│   ├── qr.php                 Generator QR (phpqrcode)
│   ├── header.php, nav.php, footer.php, flash.php, news-card.php
│   └── vendor/phpqrcode/      Library QR (LGPL)
│
├── admin/
│   ├── login.php, logout.php, index.php (dashboard)
│   ├── sambutan.php, pejabat.php, profil.php
│   ├── berita.php, kategori.php
│   ├── galeri.php, produk.php
│   ├── kunjungan.php, verifikasi.php, integrasi.php, pengaduan.php
│   ├── pengaturan.php, faq.php, pengguna.php
│   └── includes/              Layout & partial admin
│
├── database/
│   ├── schema.sql             22 tabel
│   ├── seed.sql               Data awal
│   └── migrate.php            Jalankan schema + seed via CLI
│
├── assets/
│   ├── css/app.css            Hasil build Tailwind
│   ├── js/app.js, admin.js
│   └── img/                   30 gambar lokal
│
├── uploads/{ktp,lampiran,media,qr}
├── src/input.css, tailwind.config.js, package.json
```

---

## 3. Instalasi di Hostinger

### Langkah 1 — Upload file

1. Login **hPanel** → **File Manager** → masuk `public_html`.
2. Upload seluruh **isi** folder `lapas-subang/`.
3. Pastikan `.htaccess` ikut (aktifkan *Show hidden files*).

### Langkah 2 — Database (sudah tersedia di hPanel)

| Item | Nilai |
|---|---|
| Database | `u123456789_knjp_lapas` |
| User | `u123456789_petugas_lp` |
| Password | *(isi sesuai hPanel)* |
| Host | `localhost` |

### Langkah 3 — Konfigurasi

Edit `config/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_knjp_lapas');
define('DB_USER', 'u123456789_petugas_lp');
define('DB_PASS', 'PASSWORD_DATABASE_ANDA');   // <-- WAJIB DIISI
define('BASE_URL', 'https://lpsubang.com');
```

Ganti juga `APP_SECRET` dengan string acak minimal 32 karakter.

### Langkah 4 — Import database

**Opsi A — phpMyAdmin (termudah)**

1. hPanel → **Databases** → **phpMyAdmin**.
2. Pilih database `u123456789_knjp_lapas`.
3. Tab **Import** → pilih `database/schema.sql` → **Go**.
4. Ulangi untuk `database/seed.sql`.

**Opsi B — CLI**

```bash
php database/migrate.php
```

### Langkah 5 — Permission

```bash
chmod 755 uploads uploads/ktp uploads/lampiran uploads/media uploads/qr
```

### Langkah 6 — Aktifkan HTTPS

1. hPanel → **SSL** → pasang Let's Encrypt (gratis).

---

## 4. Akun CMS Default

| Username | Password | Role |
|---|---|---|
| `admin` | `Admin#2025` | Administrator |
| `humas` | `Admin#2025` | Humas |
| `operator` | `Admin#2025` | Operator |

> **PENTING:** Login ke `/admin/login.php` lalu **segera ganti semua kata sandi** via menu *Manajemen Pengguna*.

---

## 5. Alur Kerja

### Pendaftaran kunjungan

1. Pengunjung buka `kunjungan.php` → isi data → upload KTP.
2. Sistem membuat tiket + QR otomatis (`tiket.php`).
3. Petugas memverifikasi di **CMS → Verifikasi Pendaftaran**.
4. Saat tiba, petugas scan QR (`verifikasi-tiket.php`) → **Check-in**.
5. Setelah selesai → **Tandai Selesai**.

### Menulis berita

1. CMS → **Warta & Berita** → **Tulis Berita**.
2. Isi judul, konten (HTML dasar), kategori, gambar.
3. Simpan **Draf** → ubah ke **Terbit** jika siap.

### Program integrasi

1. CMS → **Usulan Integrasi** → tambah data WBP.
2. Update status tahapan (Pemberkasan → Litmas → Kanwil → SK).
3. Publik dapat melacak via `program-integrasi.php`.

---

## 6. Build Ulang CSS

Hanya jika mengubah class Tailwind:

```bash
npm install
npm run build:css      # minified
npm run watch:css      # mode pantau
```

Hasil: `assets/css/app.css`.

---

## 7. Keamanan yang Diterapkan

- ✅ PDO prepared statement (anti SQL injection)
- ✅ `htmlspecialchars()` via helper `e()` (anti XSS)
- ✅ CSRF token pada semua form POST
- ✅ Password bcrypt
- ✅ Rate limiting login (5 percobaan / 15 menit)
- ✅ Session regeneration setelah login
- ✅ Validasi tipe & ukuran file upload
- ✅ `.htaccess` memblokir `config/`, `database/`, `includes/`, file `.sql`
- ✅ Folder upload tidak dapat mengeksekusi PHP
- ✅ Security headers (X-Frame-Options, X-Content-Type-Options, dll.)
- ✅ Audit log aktivitas CMS

---

## 8. Pemecahan Masalah

| Gejala | Penyebab | Solusi |
|---|---|---|
| "Layanan sedang tidak tersedia" | Kredensial DB salah | Periksa `DB_USER`, `DB_PASS`, `DB_NAME` |
| Halaman blank putih | Error tersembunyi | Set `APP_DEBUG = true` sementara, cek `error_log` |
| CSS tidak muncul | `BASE_URL` salah | Pastikan domain tanpa trailing slash |
| QR tidak muncul | `uploads/qr` tidak writable | `chmod 755 uploads/qr` |
| Upload gagal | Batas PHP | Tambah `.user.ini`: `upload_max_filesize = 4M` |
| Login gagal terus | Ter-lockout | Tunggu 15 menit |
| 404 di semua halaman | `DirectoryIndex` | Pastikan `.htaccess` terupload |

---

## 9. Pengujian Lokal

Sebelum deploy, seluruh aplikasi bisa diuji tanpa MySQL memakai SQLite.

```bash
# 1. Aktifkan ekstensi PHP: pdo_mysql, pdo_sqlite, gd, mbstring, curl, fileinfo
# 2. Jalankan verifikasi menyeluruh (otomatis ubah config, uji, lalu kembalikan)
set PHP_BIN=C:\path\to\php.exe     # Windows
export PHP_BIN=/usr/bin/php        # Linux/macOS

npm install
node scripts/verify-local.js
```

Skrip ini akan:

1. Sementara mengubah `config.php` ke `sqlite` + `127.0.0.1:8099`
2. Membangun `database/lapas.sqlite` + mengisi seed
3. Menjalankan PHP built-in server
4. Menguji **29 halaman** (10 publik + 18 CMS + login)
5. Menguji **alur fungsional**: pendaftaran → tiket QR → verifikasi → berita
6. **Mengembalikan config ke MySQL + domain produksi** secara otomatis

Hasil yang diharapkan:

```
LULUS : 29
GAGAL : 0
SEMUA ALUR LULUS
```

### Skrip individual

| Skrip | Fungsi |
|---|---|
| `node scripts/php-lint.js` | Cek sintaks semua file PHP |
| `node scripts/strip-bom.js` | Hapus BOM (penyebab "headers already sent") |
| `node scripts/make-hash.js "Password"` | Buat hash bcrypt kompatibel PHP |
| `node scripts/build-sqlite.js` | Bangun database SQLite dari skema |
| `php database/seed-sqlite.php` | Isi data contoh ke SQLite |
| `php scripts/smoke-test.php URL` | Uji semua halaman |
| `php scripts/flow-test.php URL` | Uji alur end-to-end |
| `php scripts/verify-delete.php URL` | Uji hapus massal & hapus satuan (berita + galeri) |
| `node scripts/verify-delete-js.js URL` | Uji tombol Hapus di sisi klien (jsdom) |

> **Catatan:** `schema.sqlite.sql` dan `seed-sqlite.php` **hanya untuk pengujian**.
> Produksi tetap memakai `schema.sql` + `seed.sql` (MySQL).

---

## 10. Pemeriksaan Sintaks PHP

Dengan PHP CLI:

```bash
find . -name "*.php" -not -path "./includes/vendor/*" -exec php -l {} \;
```

Tanpa PHP CLI (memakai Node):

```bash
npm install
node scripts/php-lint.js
```

---

## 12. Perubahan Versi 2 (v2)

Fitur yang ditambahkan pada pembaruan ini:

| # | Fitur | Lokasi |
|---|---|---|
| 1 | **Upload logo & favicon** | CMS → Pengaturan Situs → **Branding & Logo** |
| 2 | **Tata nilai PRIMA** (menggantikan PASTI) | Halaman Profil Lembaga |
| 3 | **Tracker integrasi dihapus** | Halaman Program Integrasi (publik) |
| 4 | **Template surat unduhan** | CMS → **Template Surat** + halaman Program Integrasi |
| 5 | **Hak akses per pengguna** (checkbox) | CMS → Manajemen Pengguna |
| 6 | **SEO berita lengkap** | Otomatis pada setiap artikel |

### 1. Branding & Logo

- Logo dipakai di: header, footer, sidebar CMS, halaman login
- Favicon dipakai di: `<link rel="icon">`, `apple-touch-icon`
- Format: PNG/JPG/WEBP/SVG/ICO, maks. 2 MB
- Tombol **Kembalikan ke Default** untuk menghapus kustom

### 2. Tata Nilai PRIMA

| Huruf | Nilai |
|---|---|
| **P** | Profesional |
| **R** | Responsif |
| **I** | Integritas |
| **M** | Modern |
| **A** | Akuntabel |

### 3. Tracker Integrasi

Form "Cek Status Usulan" dihapus dari halaman publik karena mekanismenya
terlalu rumit. Data WBP & usulan tetap tersimpan di CMS untuk keperluan internal.

### 4. Template Surat

- CMS → **Template Surat** → unggah PDF/DOC/DOCX
- Otomatis tampil di halaman **Program Integrasi** publik
- Pengunjung mengunduh via `unduh-surat.php?id=X` (penghitung unduhan otomatis)
- Kategori: Umum, PB, CB, CMB, Asimilasi

### 5. Hak Akses Pengguna

- 16 modul dengan checkbox per pengguna
- Tombol **Pilih semua** + indikator indeterminate
- Role **Administrator** otomatis akses penuh (checkbox dinonaktifkan)
- Menu sidebar otomatis tersaring sesuai izin
- Akses langsung ke URL tanpa izin → dialihkan ke dashboard

**Default per role:**

| Role | Modul |
|---|---|
| admin | semua (16) |
| humas | dashboard, berita, kategori, galeri, produk, surat |
| operator | dashboard, integrasi, pengaduan |

### 6. SEO Berita

Setiap artikel kini punya:

- `<title>` dari `meta_title` atau judul
- `meta description` (otomatis dipotong 158 karakter)
- `meta keywords` dari tagar artikel
- `canonical` URL
- Open Graph (`og:type=article`, `og:image`, `og:title`, `og:description`, `og:url`, `article:published_time`, `article:modified_time`)
- Twitter Card (`summary_large_image`)
- **JSON-LD `NewsArticle`** (schema.org) dengan headline, image, datePublished, dateModified, author, publisher, articleSection

Field `meta_title` & `meta_description` dapat diisi manual di CMS → Warta & Berita.
Jika dikosongkan, sistem mengisi otomatis.

---

## 13. Upgrade dari Versi Sebelumnya

Jika database sudah pernah di-import, jalankan `database/upgrade-v2.sql` di phpMyAdmin.
File ini menambahkan:

- `settings.site_favicon`, `settings.site_keywords`
- Tabel `letter_templates`
- Kolom `users.permissions`
- Permission default untuk 3 akun

Untuk instalasi baru, cukup `schema.sql` + `seed.sql` (semua sudah termasuk).

---

## 15. Perubahan Versi 3 (v3)

| # | Fitur | Lokasi |
|---|---|---|
| 1 | **WhatsApp Fonnte** | CMS → Pengaturan Situs → **Integrasi WA & Email** |
| 2 | **Lupa & reset password** | Halaman login CMS → "Lupa kata sandi?" |
| 3 | **CAPTCHA anti-spam** | Form pengaduan & lupa password |
| 4 | **Lacak pengaduan** | `lacak-pengaduan.php` (menu & footer) |
| 5 | **Tombol wa.me** | Halaman pengaduan (sidebar) |
| 6 | **Konsolidasi tabel** | `documents` digabung ke `letter_templates` |

### 1. WhatsApp Fonnte

**Setup:**

1. Daftar di [fonnte.com](https://fonnte.com), scan QR untuk hubungkan perangkat.
2. Salin **Token** dari menu Device.
3. CMS → **Integrasi WA & Email** → tempel token → aktifkan.
4. Isi **Nomor Admin** (penerima notifikasi pengaduan baru).
5. Klik **Uji** untuk memverifikasi.

**Notifikasi otomatis:**

| Kejadian | Penerima | Isi |
|---|---|---|
| Pengaduan baru | Pelapor | Kode laporan + tautan lacak |
| Pengaduan baru | Admin | Ringkasan + tautan CMS |
| Status diubah | Pelapor | Status baru + tanggapan + tautan |

### 2. Lupa & Reset Password

Alur: login → "Lupa kata sandi?" → masukkan username/email + captcha → email berisi tautan → buka tautan → isi password baru.

- Token **60 menit**, sekali pakai, disimpan sebagai SHA-256 (bukan plaintext).
- Pesan selalu sama (tidak membocorkan keberadaan akun).
- Butuh konfigurasi SMTP aktif.
- Mode `APP_DEBUG = true` menampilkan tautan langsung jika email belum dikonfigurasi.

**Konfigurasi SMTP Hostinger:**

| Field | Nilai |
|---|---|
| Host | `smtp.hostinger.com` |
| Port | `465` (SSL) atau `587` (TLS) |
| Username | email lengkap, mis. `lapas@lpsubang.com` |
| Password | password email dari hPanel |

### 3. CAPTCHA

Operasi hitung sederhana (`7 + 3 = ?`), berbasis sesi — **tanpa GD**, hemat resource.

- Dipasang di: form pengaduan, lupa password.
- Berlaku 10 menit, dihapus setelah diverifikasi.
- Fungsi: `captcha_field()` (render) dan `captcha_verify($input)`.

### 4. Lacak Pengaduan

`lacak-pengaduan.php?kode=WBS-xxxxxx-xxxx`

- Timeline 3 tahap: Diterima → Ditindaklanjuti → Selesai.
- Menampilkan tanggapan petugas beserta waktunya.
- Identitas pelapor tetap "Dirahasiakan" jika `is_rahasia = 1`.
- Tombol "Tanya via WhatsApp" langsung ke petugas.

### 5. Tombol wa.me

Nomor dan label diatur di **Integrasi WA & Email**. Tampil di sidebar halaman pengaduan dengan pesan terisi otomatis.

### 6. Konsolidasi Tabel

`documents` digabung ke `letter_templates` dengan kolom `grup`:

| Grup | Dipakai di |
|---|---|
| `surat` | Halaman Program Integrasi (template formulir) |
| `dokumen` | Sidebar berita & CMS (panduan/regulasi) |

Satu CRUD di CMS → **Template Surat**, dengan pilihan grup.

---

## 16. Upgrade v2 → v3

Jalankan `database/upgrade-v3.sql` di phpMyAdmin. Isinya:

- Tambah kolom `letter_templates.grup`, migrasi data dari `documents`, hapus tabel `documents`
- Tambah `complaints.token`, `wa_sent_at`, `wa_error`
- Tabel `password_resets`
- Setting Fonnte, SMTP, dan wa.me

Untuk instalasi baru, cukup `schema.sql` + `seed.sql`.

---

## 17. Perubahan Versi 4 (v4)

| # | Fitur | Keterangan |
|---|---|---|
| 1 | **Galeri Instagram** | Tipe media baru: `foto`, `video`, `instagram` |
| 2 | **Kompresi otomatis** | Resize maks 1600px + konversi WebP |
| 3 | **Thumbnail** | 480×480 px untuk grid, hemat bandwidth |
| 4 | **Tautan Instagram** | Diatur di CMS → Identitas & Kontak |

### 1. Tiga Tipe Media Galeri

| Tipe | Input di CMS | Storage |
|---|---|---|
| **Foto** | Upload file | Server (dikompres) |
| **Video** | URL YouTube embed | 0 (hanya URL) |
| **Instagram** | URL post IG | 0 (hanya URL) |

Di CMS → **Galeri Foto & Video**, pilih Tipe. Field yang tampil menyesuaikan otomatis.

**Format URL Instagram yang diterima:**

```
https://www.instagram.com/p/SHORTCODE/
https://www.instagram.com/reel/SHORTCODE/
https://instagram.com/p/SHORTCODE/?utm_source=ig_web
```

Query string otomatis dibersihkan. URL bukan Instagram ditolak dengan pesan error.

### 2. Kompresi Gambar Otomatis

Setiap foto yang diunggah diproses otomatis:

| Langkah | Detail |
|---|---|
| Resize | Sisi terpanjang maks **1600 px** |
| Format | JPEG/PNG → **WebP** (hemat ~30%) |
| Kualitas | 82 (seimbang kualitas & ukuran) |
| Transparansi | PNG/WEBP alpha dipertahankan |

**Contoh hasil:** 3000×2000 px (92 KB) → 1600×1067 px **3 KB**

Modul: `includes/image.php` — fungsi `img_compress()`, `img_thumbnail()`, `human_size()`.

> Memerlukan ekstensi **GD** (aktif di Hostinger paket Anda).

### 3. Thumbnail Otomatis

Setiap foto dibuatkan thumbnail **480×480 px** (crop tengah) untuk grid galeri.
Halaman galeri memuat thumbnail, bukan gambar penuh → lebih cepat.

### 4. Tautan Instagram

CMS → **Identitas & Kontak**:

| Field | Contoh |
|---|---|
| URL Profil Instagram | `https://www.instagram.com/lapassubang/` |
| Username Instagram | `@lapassubang` |

Tampil sebagai tombol di beranda (section galeri) dan tautan di footer.

---

## 18. Upgrade v3 → v4

Jalankan `database/upgrade-v4.sql` di phpMyAdmin:

- Tambah nilai `'instagram'` pada enum `gallery.tipe`
- Tambah kolom `gallery.thumb`
- Setting `instagram_url` & `instagram_handle`

Untuk instalasi baru, cukup `schema.sql` + `seed.sql`.

---

## 19. Perubahan Versi 5 (v5)

| # | Fitur | Keterangan |
|---|---|---|
| 1 | **Video YouTube otomatis** | Link `watch?v=`, `youtu.be/`, `shorts/` dikonversi otomatis ke format embed |

### 1. Konversi Otomatis Link YouTube

CMS → **Galeri Foto & Video** → Tipe **Video**. Admin boleh paste link YouTube
apa saja (bukan harus format embed), sistem otomatis mengubahnya sebelum disimpan:

```
https://www.youtube.com/watch?v=ABC123XYZ   -> https://www.youtube.com/embed/ABC123XYZ
https://youtu.be/ABC123XYZ                  -> https://www.youtube.com/embed/ABC123XYZ
https://www.youtube.com/shorts/ABC123XYZ    -> https://www.youtube.com/embed/ABC123XYZ
```

Link yang bukan URL YouTube yang dikenali akan ditolak dengan pesan error saat disimpan.

Modul: `includes/youtube.php` — fungsi `yt_is_valid()`, `yt_canonical()`.
Test: `php scripts/verify-youtube.php` (aktifkan mode lokal dulu — lihat bagian 13).

**Tidak ada perubahan skema database** pada versi ini — tidak perlu file upgrade SQL.

---

## 20. Upgrade v4 → v5

Tidak ada migrasi database. Cukup unggah ulang file PHP yang berubah (atau seluruh
`lapas-subang.zip` terbaru) — tidak perlu import SQL apapun.

---

## 21. Perubahan Versi 6 (v6)

| # | Fitur | Keterangan |
|---|---|---|
| 1 | **Pengaturan kartu Lokasi Unit Layanan** | Foto, badge, judul, subjudul, dan 2 item fasilitas di beranda kini diatur dari CMS |

### 1. Kartu "Lokasi Unit Layanan" via CMS

CMS → **Identitas & Kontak** → bagian **Fasilitas & Lokasi (Beranda)**. Mengatur
kartu lokasi yang tampil di halaman depan (foto fasilitas, badge kecil, judul di
atas foto, subjudul di bawah nama situs, dan 2 blok fasilitas dengan ikon dari
[Material Symbols](https://fonts.google.com/icons)). Sebelumnya semua ini
hardcode di `index.php`.

Setting baru (group `fasilitas`): `facility_image`, `facility_badge`,
`facility_caption`, `facility_subtitle`, `facility_1_icon`, `facility_1_title`,
`facility_1_desc`, `facility_2_icon`, `facility_2_title`, `facility_2_desc`.

---

## 22. Upgrade v5 → v6

Jalankan `database/upgrade-v6.sql` di phpMyAdmin (hanya menambah baris setting
baru, tidak ada perubahan struktur tabel). Untuk instalasi baru, cukup
`schema.sql` + `seed.sql` seperti biasa.

---

## 23. Lisensi & Kredit

- **Tailwind CSS** — MIT
- **PHP QR Code** — LGPL 3 (Dominik Dzienia)
- **Plus Jakarta Sans** — SIL OFL
- **Material Symbols** — Apache 2.0

Dibangun untuk Lembaga Pemasyarakatan Kelas IIA Subang, Kementerian Imigrasi dan Pemasyarakatan Republik Indonesia.

2. Buka `.htaccess`, hapus `#` pada blok *Paksa HTTPS*.

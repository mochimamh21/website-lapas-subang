# Panduan Deploy ke Hostinger

Panduan langkah demi langkah mengunggah website Lapas Kelas IIA Subang ke
Hostinger (**lpsubang.com**), dari nol sampai online.

---

## Ringkasan Cepat

| Langkah | Perkiraan waktu |
|---|---|
| 1. Ubah config ke mode produksi | 2 menit |
| 2. Siapkan file ZIP | 1 menit |
| 3. Upload ke `public_html` | 5–15 menit |
| 4. Buat database & import SQL | 5 menit |
| 5. Set permission folder | 2 menit |
| 6. Pasang SSL | 3 menit |
| 7. Uji & ganti password | 5 menit |

**Total: ± 25–35 menit**

---

## Langkah 1 — Ubah Config ke Mode Produksi

Buka `config/config.php`, ubah **3 baris** ini:

```php
define('DB_DRIVER', 'mysql');                    // sebelumnya 'sqlite'
define('DB_PASS', 'PASSWORD_DATABASE_ANDA');     // dari hPanel
define('BASE_URL', 'https://lpsubang.com');      // sebelumnya localhost
```

Pastikan juga:

```php
define('APP_DEBUG', false);
```

**Nilai yang sudah benar (jangan diubah):**

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_knjp_lapas');
define('DB_USER', 'u123456789_petugas_lp');
define('KUNJUNGAN_URL', 'https://kunjungan.lpsubang.com');
```

> **Cara cepat:** jalankan `node scripts/mode.js prod` untuk mengubah
> `DB_DRIVER` dan `BASE_URL` otomatis, lalu isi `DB_PASS` manual.

**Di mana password database?**
hPanel → **Databases** → **MySQL Databases** → **Manage** pada
`u123456789_knjp_lapas`. Kalau lupa, klik **Change Password**.

---

## Langkah 2 — Siapkan File ZIP

Folder/file yang **TIDAK perlu diunggah**:

```
node_modules/                      hanya untuk build CSS
database/lapas.sqlite              database lokal
database/schema.sqlite.sql
database/seed-sqlite.php
scripts/                           skrip uji lokal
src/                               sumber Tailwind
package.json
package-lock.json
tailwind.config.js
```

**Cara cepat membuat ZIP bersih:**


---

## Langkah 3 — Upload ke Hostinger

### Cara A — File Manager (paling mudah)

1. Login **hPanel** → **Files** → **File Manager**
2. Masuk folder **`public_html`**
3. Klik **Upload** → pilih `lapas-subang.zip`
4. Klik kanan file ZIP → **Extract**
5. Pastikan isinya **langsung** ada di `public_html` (bukan subfolder)

Struktur akhir yang benar:

```
public_html/
├── index.php
├── .htaccess
├── .user.ini
├── admin/
├── assets/
├── config/
├── database/
├── includes/
├── uploads/
└── ... (file PHP lainnya)
```

> ⚠️ Kalau hasil extract jadi `public_html/lapas-subang/index.php`,
> pindahkan semua isinya satu level ke atas.

### Cara B — FTP (FileZilla)

| Setting | Nilai |
|---|---|
| Host | `ftp.lpsubang.com` |
| Username | (hPanel → FTP Accounts) |
| Password | (password FTP) |
| Port | `21` |

Drag semua isi folder ke `public_html`.

---

## Langkah 4 — Import Database

Database **sudah ada** (`u123456789_knjp_lapas`), tinggal import tabel.

1. hPanel → **Databases** → **phpMyAdmin**
2. Pilih database **`u123456789_knjp_lapas`** di sidebar kiri
3. Tab **Import**
4. **Choose File** → pilih `database/schema.sql`
5. Klik **Import**
6. Ulangi untuk `database/seed.sql`

**Urutan wajib:** `schema.sql` **dulu**, baru `seed.sql`.

Setelah berhasil, sidebar kiri menampilkan **24 tabel**.

### Kalau database sudah pernah diisi

Jangan import ulang `schema.sql` (menghapus data). Jalankan upgrade sesuai versi:

| Dari versi | Jalankan |
|---|---|
| Sebelum v2 | `upgrade-v2.sql` → `upgrade-v3.sql` → `upgrade-v4.sql` |
| v2 | `upgrade-v3.sql` → `upgrade-v4.sql` |
| v3 | `upgrade-v4.sql` |
| Belum ada data | cukup `schema.sql` + `seed.sql` |

---

## Langkah 5 — Set Permission Folder

File Manager → klik kanan folder → **Permissions** → isi `755`:

```
uploads
uploads/media
uploads/ktp
uploads/lampiran
uploads/qr
uploads/surat
uploads/branding
```

Tanpa ini, upload gambar & pembuatan QR akan gagal.

---

## Langkah 6 — Pasang SSL (HTTPS)

1. hPanel → **Security** → **SSL**
2. Pilih `lpsubang.com` → **Install SSL** (Let's Encrypt, gratis)
3. Tunggu 5–15 menit sampai status **Active**
4. Buka `.htaccess`, hapus tanda `#` pada blok terakhir:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</IfModule>
```

5. Simpan. Semua akses otomatis dialihkan ke `https://`.

```powershell
$tmp = "$env:TEMP\lapas-deploy"
Remove-Item $tmp -Recurse -Force -ErrorAction SilentlyContinue
New-Item $tmp -ItemType Directory | Out-Null

robocopy . $tmp /E /XD node_modules scripts src .git /XF lapas.sqlite schema.sqlite.sql seed-sqlite.php package.json package-lock.json tailwind.config.js | Out-Null

Compress-Archive -Path "$tmp\*" -DestinationPath "lapas-subang.zip" -Force
```


---

## Langkah 7 — Uji Website

Buka di browser:

| URL | Harapan |
|---|---|
| `https://lpsubang.com` | Beranda tampil normal |
| `https://lpsubang.com/profil.php` | Profil + bagan struktur |
| `https://lpsubang.com/berita.php` | Daftar berita |
| `https://lpsubang.com/galeri.php` | Galeri + produk |
| `https://lpsubang.com/admin/login.php` | Halaman login CMS |

### Login pertama

```
Username : admin
Password : Admin#2025
```

> 🔴 **SEGERA ganti password!**
> CMS → **Manajemen Pengguna** → klik ✏️ tiap akun → isi password baru
> (minimal 8 karakter) → Simpan.

---

## Langkah 8 — Konfigurasi Tambahan

### A. Email SMTP (untuk lupa password)

hPanel → **Emails** → buat email `lapas@lpsubang.com`.

Lalu CMS → **Integrasi WA & Email**:

| Field | Nilai |
|---|---|
| Host | `smtp.hostinger.com` |
| Port | `465` |
| Enkripsi | SSL |
| Username | `lapas@lpsubang.com` |
| Password | password email tersebut |
| Email Pengirim | `lapas@lpsubang.com` |

Klik **Uji Kirim Email** untuk verifikasi.

### B. WhatsApp Fonnte

1. Daftar di [fonnte.com](https://fonnte.com), scan QR
2. Salin **Token** dari menu Device
3. CMS → **Integrasi WA & Email** → tempel token → aktifkan → isi nomor admin
4. Klik **Uji** untuk verifikasi

### C. Logo & Favicon

CMS → **Branding & Logo** → unggah logo resmi dan favicon.

### D. Subdomain Kunjungan

Kalau aplikasi kunjungan sudah siap:

1. hPanel → **Domains** → **Subdomains** → buat `kunjungan`
2. Upload aplikasi kunjungan ke folder subdomain tersebut
3. Pastikan `KUNJUNGAN_URL` di `config/config.php` sudah benar

---

## Pemecahan Masalah

| Gejala | Penyebab | Solusi |
|---|---|---|
| **500 Internal Server Error** | `.htaccess` bermasalah | Rename `.htaccess` → `.htaccess.bak`, cek apakah situs jalan |
| **"Layanan sedang tidak tersedia"** | Kredensial DB salah | Periksa `DB_NAME`, `DB_USER`, `DB_PASS` |
| **Halaman blank putih** | Error tersembunyi | Set `APP_DEBUG = true` sementara, baca pesan error, kembalikan `false` |
| **CSS tidak muncul** | `BASE_URL` salah | Pastikan `https://lpsubang.com` **tanpa** trailing slash |
| **404 di semua halaman** | `.htaccess` tidak terunggah | Aktifkan *Show hidden files*, pastikan `.htaccess` ada |
| **Gagal upload gambar** | Permission folder | Set `uploads/` dan subfolder ke `755` |
| **Gagal upload > 2 MB** | Batas PHP | Edit `.user.ini`: `upload_max_filesize = 8M`, `post_max_size = 10M` |
| **QR tiket tidak muncul** | Folder `uploads/qr` tidak writable | Set permission `755` |
| **Login gagal terus** | Ter-lockout | Tunggu 15 menit |
| **Email tidak terkirim** | SMTP belum diset | Konfigurasi di CMS → Integrasi WA & Email |
| **Kompresi gambar tidak jalan** | Ekstensi GD mati | hPanel → **Advanced** → **PHP Configuration** → aktifkan `gd` |

### Cek error log

hPanel → **Advanced** → **Error Logs**, atau cari file `error_log` di `public_html`.

---

## Checklist Sebelum Live

- [ ] `DB_DRIVER` = `mysql`
- [ ] `DB_PASS` sudah diisi
- [ ] `BASE_URL` = `https://lpsubang.com`
- [ ] `APP_DEBUG` = `false`
- [ ] `schema.sql` + `seed.sql` sudah diimport (24 tabel)
- [ ] Permission `uploads/` = 755
- [ ] SSL aktif & paksa HTTPS
- [ ] **Password admin sudah diganti** dari `Admin#2025`
- [ ] Logo & favicon sudah diunggah
- [ ] Kontak (telepon, WA, email, alamat) sudah benar
- [ ] SMTP & Fonnte dikonfigurasi
- [ ] Backup database pertama sudah dibuat

---

## Backup Berkala

**Manual (tiap minggu):**

1. phpMyAdmin → pilih database → tab **Export** → **Go**
2. File Manager → compress folder `uploads/` → download

**Otomatis:**
hPanel → **Files** → **Backups** → aktifkan backup harian.

---

## Struktur File di Server

```
public_html/
├── index.php                  Beranda
├── profil.php                 Profil lembaga
├── berita.php                 Daftar berita
├── berita-detail.php          Detail berita
├── galeri.php                 Galeri & produk
├── program-integrasi.php      Program integrasi
├── pengaduan.php              Form pengaduan
├── lacak-pengaduan.php        Lacak pengaduan
├── unduh-surat.php            Unduh template
├── sitemap.php                Sitemap XML
├── 404.php                    Halaman error
├── .htaccess                  Konfigurasi Apache
├── .user.ini                  Konfigurasi PHP
├── robots.txt
│
├── admin/                     CMS (17 halaman)
├── config/                    config.php, database.php
├── includes/                  Helper, layout, library
├── database/                  schema.sql, seed.sql, upgrade-*.sql
├── assets/                    css, js, img
└── uploads/                   media, ktp, lampiran, qr, surat, branding
```

**Total: ± 144 file, ± 2,7 MB** (tanpa `node_modules`).

Hasil: **`lapas-subang.zip`** (~2,5 MB).

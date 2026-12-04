-- Skema SQLite — HANYA untuk pengujian lokal.
-- Produksi memakai database/schema.sql (MySQL/MariaDB).

CREATE TABLE settings (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  setting_key TEXT NOT NULL UNIQUE,
  setting_value TEXT,
  setting_group TEXT NOT NULL DEFAULT 'umum',
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL,
  username TEXT NOT NULL UNIQUE,
  email TEXT,
  foto TEXT,
  password_hash TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'operator',
  permissions TEXT,
  is_active INTEGER NOT NULL DEFAULT 1,
  last_login_at DATETIME,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE activity_logs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  aksi TEXT NOT NULL,
  modul TEXT NOT NULL,
  ref_id INTEGER,
  keterangan TEXT,
  ip_address TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pejabat (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL,
  gelar TEXT,
  jabatan TEXT NOT NULL,
  eselon TEXT NOT NULL DEFAULT 'IV',
  nip TEXT,
  foto TEXT,
  pendidikan TEXT,
  kutipan TEXT,
  is_kalapas INTEGER NOT NULL DEFAULT 0,
  is_active INTEGER NOT NULL DEFAULT 1,
  urutan INTEGER NOT NULL DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pages (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  slug TEXT NOT NULL UNIQUE,
  judul TEXT NOT NULL,
  ringkasan TEXT,
  konten TEXT,
  meta_title TEXT,
  meta_description TEXT,
  is_active INTEGER NOT NULL DEFAULT 1,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE news_categories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL,
  slug TEXT NOT NULL UNIQUE,
  deskripsi TEXT,
  ikon TEXT NOT NULL DEFAULT 'newspaper',
  warna TEXT NOT NULL DEFAULT 'primary',
  urutan INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE news (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  category_id INTEGER REFERENCES news_categories(id) ON DELETE SET NULL,
  judul TEXT NOT NULL,
  slug TEXT NOT NULL UNIQUE,
  ringkasan TEXT,
  konten TEXT,
  gambar TEXT,
  penulis TEXT NOT NULL DEFAULT 'Humas Lapas Subang',
  tags TEXT,
  status TEXT NOT NULL DEFAULT 'draft',
  is_featured INTEGER NOT NULL DEFAULT 0,
  views INTEGER NOT NULL DEFAULT 0,
  meta_title TEXT,
  meta_description TEXT,
  published_at DATETIME,
  created_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE gallery_albums (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL,
  slug TEXT NOT NULL UNIQUE,
  deskripsi TEXT,
  urutan INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE gallery (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  album_id INTEGER REFERENCES gallery_albums(id) ON DELETE SET NULL,
  judul TEXT NOT NULL,
  deskripsi TEXT,
  tipe TEXT NOT NULL DEFAULT 'foto',
  file TEXT,
  video_url TEXT,
  thumb TEXT,
  tanggal_kegiatan TEXT,
  is_featured INTEGER NOT NULL DEFAULT 0,
  is_active INTEGER NOT NULL DEFAULT 1,
  urutan INTEGER NOT NULL DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL,
  kategori TEXT,
  deskripsi TEXT,
  harga REAL,
  satuan TEXT NOT NULL DEFAULT 'pcs',
  gambar TEXT,
  kontak_wa TEXT,
  is_active INTEGER NOT NULL DEFAULT 1,
  urutan INTEGER NOT NULL DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL,
  kategori TEXT NOT NULL DEFAULT 'Layanan Utama',
  deskripsi TEXT,
  ikon TEXT NOT NULL DEFAULT 'verified',
  link TEXT,
  label_jadwal TEXT,
  biaya TEXT NOT NULL DEFAULT 'Gratis / Rp 0',
  is_active INTEGER NOT NULL DEFAULT 1,
  urutan INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE integration_programs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  kode TEXT NOT NULL UNIQUE,
  nama TEXT NOT NULL,
  deskripsi TEXT,
  persyaratan TEXT,
  ikon TEXT NOT NULL DEFAULT 'assignment_turned_in',
  urutan INTEGER NOT NULL DEFAULT 0,
  is_active INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE integration_steps (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  urutan INTEGER NOT NULL DEFAULT 0,
  judul TEXT NOT NULL,
  deskripsi TEXT,
  ikon TEXT NOT NULL DEFAULT 'looks_one',
  durasi TEXT
);

CREATE TABLE wbp (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  no_register TEXT NOT NULL UNIQUE,
  nama TEXT NOT NULL,
  nama_samaran TEXT,
  blok TEXT,
  kamar TEXT,
  perkara TEXT,
  lama_pidana TEXT,
  ekspirasi TEXT,
  predikat_sppn TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE integration_applications (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  wbp_id INTEGER NOT NULL REFERENCES wbp(id) ON DELETE CASCADE,
  program_id INTEGER NOT NULL REFERENCES integration_programs(id) ON DELETE CASCADE,
  nomor_usulan TEXT,
  status TEXT NOT NULL DEFAULT 'berkas',
  progres INTEGER NOT NULL DEFAULT 0,
  tanggal_berkas TEXT,
  tanggal_litmas TEXT,
  tanggal_kanwil TEXT,
  tanggal_sk TEXT,
  catatan TEXT,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE visit_schedules (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  tanggal TEXT NOT NULL,
  sesi TEXT NOT NULL DEFAULT 'pagi',
  jam_mulai TEXT NOT NULL,
  jam_selesai TEXT NOT NULL,
  kuota INTEGER NOT NULL DEFAULT 40,
  is_open INTEGER NOT NULL DEFAULT 1,
  keterangan TEXT,
  UNIQUE (tanggal, sesi)
);

CREATE TABLE visits (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  kode_tiket TEXT NOT NULL UNIQUE,
  schedule_id INTEGER NOT NULL REFERENCES visit_schedules(id) ON DELETE CASCADE,
  nama_pengunjung TEXT NOT NULL,
  nik TEXT NOT NULL,
  no_hp TEXT NOT NULL,
  email TEXT,
  alamat TEXT,
  hubungan TEXT NOT NULL,
  nama_wbp TEXT NOT NULL,
  no_register_wbp TEXT,
  jumlah_pengunjung INTEGER NOT NULL DEFAULT 1,
  file_ktp TEXT,
  file_kk TEXT,
  file_sehat TEXT,
  catatan TEXT,
  status TEXT NOT NULL DEFAULT 'pending',
  alasan_penolakan TEXT,
  token TEXT NOT NULL UNIQUE,
  verified_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
  verified_at DATETIME,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE complaints (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  kode_laporan TEXT NOT NULL UNIQUE,
  token TEXT UNIQUE,
  tipe TEXT NOT NULL DEFAULT 'aspirasi',
  nama TEXT NOT NULL,
  nik TEXT,
  email TEXT,
  no_hp TEXT,
  alamat TEXT,
  terlapor TEXT,
  judul TEXT NOT NULL,
  isi TEXT NOT NULL,
  lampiran TEXT,
  is_rahasia INTEGER NOT NULL DEFAULT 1,
  status TEXT NOT NULL DEFAULT 'baru',
  tanggapan TEXT,
  ditangani_oleh INTEGER REFERENCES users(id) ON DELETE SET NULL,
  ditanggapi_at DATETIME,
  wa_sent_at DATETIME,
  wa_error TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE faqs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  kategori TEXT NOT NULL DEFAULT 'umum',
  pertanyaan TEXT NOT NULL,
  jawaban TEXT NOT NULL,
  urutan INTEGER NOT NULL DEFAULT 0,
  is_active INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE history_timeline (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  periode TEXT NOT NULL,
  judul TEXT NOT NULL,
  deskripsi TEXT,
  urutan INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE footer_links (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  grup TEXT NOT NULL DEFAULT 'layanan',
  label TEXT NOT NULL,
  url TEXT NOT NULL,
  is_external INTEGER NOT NULL DEFAULT 0,
  is_active INTEGER NOT NULL DEFAULT 1,
  urutan INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE letter_templates (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  grup TEXT NOT NULL DEFAULT 'surat',
  nama TEXT NOT NULL,
  deskripsi TEXT,
  kategori TEXT NOT NULL DEFAULT 'umum',
  file TEXT,
  ukuran TEXT,
  unduhan INTEGER NOT NULL DEFAULT 0,
  is_active INTEGER NOT NULL DEFAULT 1,
  urutan INTEGER NOT NULL DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE password_resets (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  token_hash TEXT NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  used_at DATETIME,
  ip_address TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE complaint_channels (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama TEXT NOT NULL,
  deskripsi TEXT,
  url TEXT NOT NULL,
  ikon TEXT NOT NULL DEFAULT 'open_in_new',
  urutan INTEGER NOT NULL DEFAULT 0
);

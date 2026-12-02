-- =============================================================================
-- Database Schema & Seed Data
-- Project Akhir PBF - Platform Penggalangan Dana & Donasi Online
-- Engine: SQLite
-- Cara import: sqlite3 database/database.sqlite < database/database_export.sql
-- =============================================================================

PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- -----------------------------------------------------------------------------
-- 1. Tabel Sistem Laravel (migrations, users, sessions, cache)
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS migrations (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    migration VARCHAR NOT NULL,
    batch INTEGER NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    name VARCHAR NOT NULL,
    email VARCHAR NOT NULL UNIQUE,
    email_verified_at DATETIME,
    password VARCHAR NOT NULL,
    remember_token VARCHAR,
    created_at DATETIME,
    updated_at DATETIME
);

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    email VARCHAR PRIMARY KEY NOT NULL,
    token VARCHAR NOT NULL,
    created_at DATETIME
);

CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR PRIMARY KEY NOT NULL,
    user_id INTEGER,
    ip_address VARCHAR,
    user_agent TEXT,
    payload TEXT NOT NULL,
    last_activity INTEGER NOT NULL
);

CREATE INDEX IF NOT EXISTS sessions_user_id_index ON sessions (user_id);
CREATE INDEX IF NOT EXISTS sessions_last_activity_index ON sessions (last_activity);

CREATE TABLE IF NOT EXISTS cache (
    key VARCHAR PRIMARY KEY NOT NULL,
    value TEXT NOT NULL,
    expiration INTEGER NOT NULL
);

CREATE INDEX IF NOT EXISTS cache_expiration_index ON cache (expiration);

CREATE TABLE IF NOT EXISTS cache_locks (
    key VARCHAR PRIMARY KEY NOT NULL,
    owner VARCHAR NOT NULL,
    expiration INTEGER NOT NULL
);

CREATE INDEX IF NOT EXISTS cache_locks_expiration_index ON cache_locks (expiration);

-- -----------------------------------------------------------------------------
-- 2. Tabel Utama Aplikasi (categories, campaigns, donations)
-- -----------------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    name VARCHAR NOT NULL,
    slug VARCHAR NOT NULL UNIQUE,
    badge_class VARCHAR NOT NULL DEFAULT 'bg-primary',
    created_at DATETIME,
    updated_at DATETIME
);

CREATE TABLE IF NOT EXISTS campaigns (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    category_id INTEGER NOT NULL,
    title VARCHAR NOT NULL,
    slug VARCHAR NOT NULL UNIQUE,
    summary TEXT NOT NULL,
    description TEXT NOT NULL,
    organizer_name VARCHAR NOT NULL,
    target_amount INTEGER NOT NULL,
    collected_amount INTEGER NOT NULL DEFAULT 0,
    image VARCHAR NOT NULL,
    deadline DATE NOT NULL,
    status VARCHAR NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'completed', 'closed')),
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS donations (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    campaign_id INTEGER NOT NULL,
    donor_name VARCHAR NOT NULL,
    donor_email VARCHAR NOT NULL,
    donor_phone VARCHAR,
    is_anonymous INTEGER NOT NULL DEFAULT 0,
    amount INTEGER NOT NULL,
    payment_method VARCHAR NOT NULL,
    notes TEXT,
    status VARCHAR NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'verified', 'rejected')),
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (campaign_id) REFERENCES campaigns (id) ON DELETE CASCADE
);

-- -----------------------------------------------------------------------------
-- 3. Data Awal (Seed Data)
-- -----------------------------------------------------------------------------

-- Riwayat migrasi Laravel
INSERT INTO migrations (id, migration, batch) VALUES
    (1, '0001_01_01_000000_create_users_table', 1),
    (2, '0001_01_01_000001_create_cache_table', 1),
    (3, '0001_01_01_000002_create_jobs_table', 1),
    (4, '2026_11_29_000001_create_categories_table', 2),
    (5, '2026_11_29_000002_create_campaigns_table', 2),
    (6, '2026_11_29_000003_create_donations_table', 2);

-- Akun Admin Default (email: admin@peduli.org | password: password)
INSERT INTO users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at) VALUES
    (1, 'Admin Galang Dana', 'admin@peduli.org', NULL, '$2y$12$ykqRPyn9R5Lb0nX/6kjeDOEC4ODjmOGaID/ih7G9l1ZHpgWIM53du', NULL, '2026-11-29 11:33:50', '2026-11-29 11:33:50');

-- Kategori Program Donasi
INSERT INTO categories (id, name, slug, badge_class, created_at, updated_at) VALUES
    (1, 'Medis & Kesehatan', 'medis-kesehatan', 'bg-danger', '2026-11-29 11:33:50', '2026-11-29 11:33:50'),
    (2, 'Pendidikan', 'pendidikan', 'bg-warning text-dark', '2026-11-29 11:33:50', '2026-11-29 11:33:50'),
    (3, 'Kemanusiaan', 'kemanusiaan', 'bg-info text-dark', '2026-11-29 11:33:50', '2026-11-29 11:33:50'),
    (4, 'Infrastruktur Sosial', 'infrastruktur-sosial', 'bg-primary', '2026-11-29 11:33:50', '2026-11-29 11:33:50');

-- Program Kampanye Donasi
INSERT INTO campaigns (id, category_id, title, slug, summary, description, organizer_name, target_amount, collected_amount, image, deadline, status, created_at, updated_at) VALUES
    (
        1,
        1,
        'Bantu Dek Alif Berjuang Melawan Kelainan Jantung Bawaan',
        'bantu-dek-alif-kelainan-jantung-bawaan',
        'Dek Alif (3 tahun) membutuhkan tindakan operasi katup jantung segera sebelum kondisinya semakin kritis.',
        'Halo para #OrangBaik, perkenalkan nama saya Rahmat, ayah dari Muhammad Alif (3 tahun). Sejak usia 6 bulan, Alif sering mengalami sesak napas berat dan bibir membiru saat menangis. Setelah pemeriksaan intensif di RSUP, dokter mendiagnosis Alif mengidap Tetralogy of Fallot (kelainan anatomi jantung bawaan).

Satu-satunya jalan bagi Alif untuk bisa tumbuh sehat seperti anak-anak lainnya adalah melalui operasi koreksi jantung total. Biaya yang dibutuhkan untuk operasi dan perawatan intensif PICU pasca-operasi mencapai puluhan juta rupiah di luar tanggungan BPJS.

Sebagai buruh harian lepas, tabungan kami sudah terkuras untuk biaya bolak-balik berobat dan obat non-BPJS. Oleh karena itu, kami memohon doa dan bantuan kebaikan dari teman-teman semua agar Alif bisa segera menjalani operasi.',
        'Rahmat Hidayat (Orang Tua)',
        60000000,
        45000000,
        'indian-child-2021-09-03-12-46-58-utc.jpg',
        '2026-12-05',
        'active',
        '2026-11-29 11:33:50',
        '2026-11-29 11:33:50'
    ),
    (
        2,
        2,
        'Renovasi Gedung Belajar SD Pelosok Negeri yang Nyaris Roboh',
        'renovasi-gedung-belajar-sd-pelosok-negeri',
        '70 siswa harus belajar bergantian karena plafon kelas ambruk terkena badai angin beberapa pekan lalu.',
        'Sekolah Dasar Negeri di pelosok daerah ini menampung 70 siswa dari tiga dusun sekitar. Beberapa pekan lalu, angin kencang merusak atap dan plafon dua ruang kelas utama sehingga kegiatan belajar mengajar terpaksa dilakukan secara bergantian.

Dana yang terkumpul akan digunakan untuk mengganti rangka atap baja ringan, memperbaiki dinding kelas, serta menyediakan meja dan kursi belajar baru yang layak dan aman bagi anak-anak.',
        'Komite Peduli Pendidikan Nusantara',
        50000000,
        21000000,
        'group-of-kids-using-tablet-in-school-2021-09-24-03-47-39-utc-e1752131460102.png',
        '2026-12-13',
        'active',
        '2026-11-29 11:33:50',
        '2026-11-29 11:33:50'
    ),
    (
        3,
        3,
        'Paket Pangan & Sembako untuk 500 Lansia Dhuafa Sebatang Kara',
        'paket-pangan-sembako-500-lansia-dhuafa',
        'Bantu para lansia tidak mampu agar dapat mencukupi kebutuhan makan sehat harian mereka dengan layak.',
        'Banyak lansia dhuafa di pinggiran kota dan pedesaan yang hidup sebatang kara tanpa penghasilan tetap. Untuk makan sehari-hari saja, mereka sering kali mengandalkan belas kasihan tetangga sekitar.

Melalui program ini, kami menyalurkan paket sembako bergizi berisi beras, minyak goreng, telur, susu lansia, dan kebutuhan pokok lainnya secara rutin setiap bulan.',
        'Yayasan Sahabat Lansia Indonesia',
        35000000,
        31150000,
        'glad-volunteer-in-a-face-mask-with-a-paper-bag-2021-09-03-14-17-58-utc.jpg',
        '2026-12-02',
        'active',
        '2026-11-29 11:33:50',
        '2026-11-29 11:33:50'
    ),
    (
        4,
        4,
        'Air Bersih untuk Warga Desa Kekeringan di Gunung Kidul',
        'air-bersih-warga-desa-kekeringan-gunung-kidul',
        'Pembangunan sumur bor dan pipanisasi demi menyediakan air bersih layak minum untuk 250 KK.',
        'Setiap musim kemarau tiba, lebih dari 250 kepala keluarga di desa ini kesulitan mendapatkan akses air bersih untuk minum, memasak, dan mandi. Warga harus membeli air tangki dengan harga tinggi atau berjalan jauh menuju sumber air.

Donasi Anda akan dialokasikan untuk pengeboran sumur dalam, pemasangan pompa submersible, tangki penampungan, serta jaringan pipa distribusi ke rumah warga.',
        'Relawan Aksi Air Bersih',
        40000000,
        18500000,
        'volunteer-with-garbage-outdoors-2021-08-28-11-56-56-utc.jpg',
        '2026-12-20',
        'active',
        '2026-11-29 11:33:50',
        '2026-11-29 11:33:50'
    ),
    (
        5,
        2,
        'Beasiswa Pendidikan Santri Yatim Penghafal Al-Quran',
        'beasiswa-pendidikan-santri-yatim',
        'Dukungan biaya hidup dan perlengkapan sekolah untuk santri yatim piatu berprestasi.',
        'Program beasiswa ini ditujukan untuk membantu 40 santri yatim piatu agar tetap dapat melanjutkan pendidikan formal sekaligus memperdalam hafalan Al-Quran tanpa terkendala biaya SPP, seragam, buku pelajaran, dan kebutuhan asrama.',
        'Dompet Peduli Pendidikan Yatim',
        25000000,
        12400000,
        'asian-beautiful-boy-charity-cheerful-child-childhood-children-color-cute-dress-education-emotion_t20_b6GeGV.jpg',
        '2026-12-17',
        'active',
        '2026-11-29 11:33:50',
        '2026-11-29 11:33:50'
    ),
    (
        6,
        1,
        'Bantuan Medis Balita Penderita Tumor Mata di Kupang',
        'bantuan-medis-balita-tumor-mata-kupang',
        'Biaya akomodasi dan kemoterapi lanjutan balita usia 2 tahun di rumah sakit rujukan provinsi.',
        'Adik kecil berusia 2 tahun asal Kupang ini harus menjalani rangkaian kemoterapi dan kontrol rutin di rumah sakit rujukan. Keluarga sangat membutuhkan dukungan untuk biaya transportasi, tempat tinggal sementara selama pengobatan, serta kebutuhan nutrisi khusus balita.',
        'Tim Medis Peduli Timur',
        30000000,
        28000000,
        'photorealistic-kid-refugee-camp.jpg',
        '2026-12-01',
        'active',
        '2026-11-29 11:33:50',
        '2026-11-29 11:33:50'
    );

-- Transaksi Donasi Awal
INSERT INTO donations (id, campaign_id, donor_name, donor_email, donor_phone, is_anonymous, amount, payment_method, notes, status, created_at, updated_at) VALUES
    (1, 1, 'Ahmad Fauzi', 'ahmad@example.com', '081234567890', 1, 200000, 'qris', 'Semoga operasinya lancar ya nak, lekas sehat dan tumbuh jadi anak yang sholeh.', 'verified', '2026-11-29 11:33:50', '2026-11-29 11:33:50'),
    (2, 1, 'Budi Santoso', 'budi@example.com', '081298765432', 0, 500000, 'bca', 'Semangat terus untuk orang tua dek Alif. Doa kami bersama kalian sekeluarga.', 'verified', '2026-11-29 11:33:50', '2026-11-29 11:33:50'),
    (3, 1, 'Siti Rahma', 'siti@example.com', '081345678901', 0, 50000, 'qris', 'Sedikit rezeki semoga bermanfaat dan berkah untuk kesembuhan dek Alif.', 'verified', '2026-11-29 11:33:50', '2026-11-29 11:33:50'),
    (4, 2, 'Rina Kartika', 'rina@example.com', '085612345678', 0, 250000, 'mandiri', 'Semoga anak-anak bisa segera belajar di kelas yang aman dan nyaman.', 'verified', '2026-11-29 11:33:50', '2026-11-29 11:33:50'),
    (5, 3, 'Dimas Pratama', 'dimas@example.com', '081987654321', 0, 150000, 'bri', 'Semoga menjadi amal jariyah dan membantu para lansia.', 'pending', '2026-11-29 11:33:50', '2026-11-29 11:33:50');

COMMIT;

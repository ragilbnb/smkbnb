-- Database: smk_bangun_nusa_bangsa
-- Website Resmi SMK Bangun Nusa Bangsa

CREATE DATABASE IF NOT EXISTS `smk_bangun_nusa_bangsa`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `smk_bangun_nusa_bangsa`;

-- Tabel Pengguna (Admin / Penulis)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `role` ENUM('admin', 'editor') NOT NULL DEFAULT 'admin',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Kategori Artikel
CREATE TABLE IF NOT EXISTS `kategori_artikel` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Artikel
CREATE TABLE IF NOT EXISTS `artikel` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL UNIQUE,
  `kategori_id` INT UNSIGNED NOT NULL,
  `ringkasan` TEXT NOT NULL,
  `isi` LONGTEXT NOT NULL,
  `gambar` VARCHAR(255) DEFAULT NULL,
  `penulis_id` INT UNSIGNED NOT NULL,
  `status` ENUM('published', 'draft') NOT NULL DEFAULT 'published',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_status_created` (`status`, `created_at`),
  CONSTRAINT `fk_artikel_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_artikel` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_artikel_penulis` FOREIGN KEY (`penulis_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Pesan Kontak
CREATE TABLE IF NOT EXISTS `pesan_kontak` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `subjek` VARCHAR(150) NOT NULL,
  `pesan` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Awal: Admin Default (username: admin, password: password)
INSERT INTO `users` (`username`, `password`, `nama_lengkap`, `role`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Sekolah', 'admin')
ON DUPLICATE KEY UPDATE `username` = `username`;

-- Data Awal: Kategori Artikel
INSERT INTO `kategori_artikel` (`nama`, `slug`) VALUES
('Berita Sekolah', 'berita-sekolah'),
('Prestasi', 'prestasi'),
('Pengumuman', 'pengumuman'),
('Kegiatan Siswa', 'kegiatan-siswa'),
('PPDB', 'ppdb')
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`);

-- Data Awal: Contoh Artikel
INSERT INTO `artikel` (`judul`, `slug`, `kategori_id`, `ringkasan`, `isi`, `gambar`, `penulis_id`, `status`, `views`) VALUES
(
  'Penerimaan Peserta Didik Baru (PPDB) SMK Bangun Nusa Bangsa Tahun Ajaran 2026/2027',
  'ppdb-smk-bangun-nusa-bangsa-2026-2027',
  5,
  'SMK Bangun Nusa Bangsa resmi membuka pendaftaran peserta didik baru gelombang pertama dengan berbagai program beasiswa prestasi.',
  'SMK Bangun Nusa Bangsa kembali membuka Penerimaan Peserta Didik Baru (PPDB) untuk Tahun Ajaran 2026/2027. Kami mengundang lulusan SMP/MTs sederajat yang bersemangat untuk mengembangkan kompetensi keahlian vokasi berstandar industri.\n\nProgram keahlian yang dibuka meliputi:\n1. Teknik Komputer dan Jaringan (TKJ)\n2. Rekayasa Perangkat Lunak (RPL)\n3. Akuntansi dan Keuangan Lembaga (AKL)\n4. Teknik Kendaraan Ringan Otomotif (TKRO)\n\nCalon siswa berprestasi di bidang akademik maupun non-akademik berkesempatan mendapatkan potongan biaya pendidikan hingga 100%. Pendaftaran dapat dilakukan secara langsung di sekretariat PPDB SMK Bangun Nusa Bangsa setiap hari kerja pukul 08.00 - 15.00 WIB.',
  NULL,
  1,
  'published',
  142
),
(
  'Siswa RPL SMK Bangun Nusa Bangsa Raih Juara 1 LKS Tingkat Provinsi',
  'siswa-rpl-raih-juara-1-lks-provinsi',
  2,
  'Tim Rekayasa Perangkat Lunak berhasil menyabet medali emas pada ajang Lomba Kompetensi Siswa (LKS) bidang Web Technologies.',
  'Kabar membanggakan datang dari ajang Lomba Kompetensi Siswa (LKS) SMK tingkat provinsi tahun ini. Siswa jurusan Rekayasa Perangkat Lunak (RPL) SMK Bangun Nusa Bangsa berhasil meraih Juara 1 pada mata lomba Web Technologies.\n\nSelama tiga hari kompetisi, peserta diuji kemampuannya dalam merancang antarmuka modern, membangun REST API, serta mengelola basis data secara aman dan efisien. Prestasi ini menjadi bukti nyata kualitas pembelajaran berbasis proyek (Teaching Factory) yang diterapkan di sekolah.\n\nKepala Sekolah menyampaikan apresiasi setinggi-tingginya kepada siswa dan guru pembimbing yang telah berlatih intensif selama empat bulan terakhir.',
  NULL,
  1,
  'published',
  98
),
(
  'Kunjungan Industri Jurusan TKJ ke Pusat Data Nasional & Perusahaan Telekomunikasi',
  'kunjungan-industri-tkj-pusat-data',
  4,
  'Sebanyak 72 siswa kelas XI TKJ mengikuti kunjungan industri untuk mengenal langsung infrastruktur jaringan dan keamanan siber.',
  'Dalam rangka menjembatani teori di kelas dengan praktik dunia kerja nyata, Program Keahlian Teknik Komputer dan Jaringan (TKJ) SMK Bangun Nusa Bangsa menyelenggarakan kegiatan Kunjungan Industri.\n\nPara siswa berkesempatan melihat langsung ruang server, sistem manajemen jaringan fiber optik, serta prosedur mitigasi serangan siber yang diterapkan oleh tim engineer profesional. Selain sesi tur fasilitas, siswa juga mengikuti diskusi interaktif mengenai sertifikasi kompetensi yang dibutuhkan industri IT saat ini.',
  NULL,
  1,
  'published',
  76
),
(
  'Workshop Kewirausahaan Digital dan Pengelolaan UMKM untuk Kelas XII',
  'workshop-kewirausahaan-digital-kelas-xii',
  1,
  'Membekali siswa tingkat akhir dengan keterampilan pemasaran digital dan pembukuan keuangan modern sebelum lulus.',
  'SMK Bangun Nusa Bangsa bekerja sama dengan praktisi bisnis lokal menggelar Workshop Kewirausahaan Digital bagi seluruh siswa kelas XII dari semua jurusan.\n\nMateri yang dibahas meliputi strategi branding produk di media sosial, optimalisasi toko daring, hingga penyusunan laporan arus kas sederhana menggunakan aplikasi akuntansi. Kegiatan ini diharapkan mampu menumbuhkan jiwa wirausaha mandiri bagi lulusan SMK Bangun Nusa Bangsa.',
  NULL,
  1,
  'published',
  64
),
(
  'Jadwal Pelaksanaan Uji Kompetensi Keahlian (UKK) Semester Genap',
  'jadwal-ukk-semester-genap',
  3,
  'Informasi penting bagi siswa kelas XII terkait jadwal verifikasi tempat uji kompetensi dan pelaksanaan UKK bersama asesor industri.',
  'Diberitahukan kepada seluruh siswa kelas XII SMK Bangun Nusa Bangsa bahwa pelaksanaan Uji Kompetensi Keahlian (UKK) akan diselenggarakan pada bulan depan bersama asesor eksternal dari dunia usaha dan dunia industri (DUDI).\n\nSetiap siswa wajib melengkapi portofolio proyek, memastikan kehadiran minimal 90%, serta mengikuti sesi pra-UKK sesuai jadwal yang telah ditetapkan oleh masing-masing Kepala Program Keahlian.',
  NULL,
  1,
  'published',
  115
)
ON DUPLICATE KEY UPDATE `judul` = VALUES(`judul`);

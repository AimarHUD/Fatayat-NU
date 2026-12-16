-- Import this file once in phpMyAdmin after selecting the Fatayat database.
-- Existing columns are detected, and matching roster rows are updated without replacing photos.

SET @migration_schema = DATABASE();

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = @migration_schema AND TABLE_NAME = 'pengurus' AND COLUMN_NAME = 'kategori') = 0,
  CONCAT('ALTER TABLE pengurus ADD COLUMN kategori VARCHAR(40) NOT NULL DEFAULT ', CHAR(39), 'lainnya', CHAR(39)),
  'SET @migration_noop = 1'
);
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = @migration_schema AND TABLE_NAME = 'pengurus' AND COLUMN_NAME = 'kelompok') = 0,
  CONCAT('ALTER TABLE pengurus ADD COLUMN kelompok VARCHAR(180) NOT NULL DEFAULT ', CHAR(39), CHAR(39)),
  'SET @migration_noop = 1'
);
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = @migration_schema AND TABLE_NAME = 'pengurus' AND COLUMN_NAME = 'urutan') = 0,
  'ALTER TABLE pengurus ADD COLUMN urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0',
  'SET @migration_noop = 1'
);
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

DROP TEMPORARY TABLE IF EXISTS migration_005_pengurus;
CREATE TEMPORARY TABLE migration_005_pengurus (
  nama VARCHAR(150) NOT NULL,
  jabatan VARCHAR(150) NOT NULL,
  bidang VARCHAR(150) NOT NULL DEFAULT '',
  kategori VARCHAR(40) NOT NULL,
  kelompok VARCHAR(180) NOT NULL DEFAULT '',
  urutan SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO migration_005_pengurus (nama, jabatan, bidang, kategori, kelompok, urutan) VALUES
('Verindah Novitasari, A. Md.', 'Bendahara', '', 'bendahara', '', 0),
('Lindaniati', 'Bendahara I', '', 'bendahara', '', 1),
('Nirwana Esta', 'Bendahara II', '', 'bendahara', '', 2),
('Rizka Amanda, S.Pd', 'Koordinator', 'Bidang Pengembangan Organisasi Dan Pengkaderan', 'bidang', 'Bidang Pengembangan Organisasi Dan Pengkaderan', 0),
('Nur Anjeli, S.Pd.', 'Anggota', 'Bidang Pengembangan Organisasi Dan Pengkaderan', 'bidang', 'Bidang Pengembangan Organisasi Dan Pengkaderan', 1),
('Nuryati, S.Pd.', 'Anggota', 'Bidang Pengembangan Organisasi Dan Pengkaderan', 'bidang', 'Bidang Pengembangan Organisasi Dan Pengkaderan', 2),
('Siti Munajah', 'Anggota', 'Bidang Pengembangan Organisasi Dan Pengkaderan', 'bidang', 'Bidang Pengembangan Organisasi Dan Pengkaderan', 3),
('Linda Yuvita Rachim', 'Anggota', 'Bidang Pengembangan Organisasi Dan Pengkaderan', 'bidang', 'Bidang Pengembangan Organisasi Dan Pengkaderan', 4),
('Silvia Mawaddah, S.Pd.', 'Koordinator', 'Bidang Pendidikan dan Dakwah', 'bidang', 'Bidang Pendidikan dan Dakwah', 5),
('Akmaliyah Fitri, S.Pd.I.', 'Anggota', 'Bidang Pendidikan dan Dakwah', 'bidang', 'Bidang Pendidikan dan Dakwah', 6),
('Mulyati, S.S.', 'Anggota', 'Bidang Pendidikan dan Dakwah', 'bidang', 'Bidang Pendidikan dan Dakwah', 7),
('Jecline Kurniati, SST', 'Anggota', 'Bidang Pendidikan dan Dakwah', 'bidang', 'Bidang Pendidikan dan Dakwah', 8),
('Lailin Nisrokhah', 'Anggota', 'Bidang Pendidikan dan Dakwah', 'bidang', 'Bidang Pendidikan dan Dakwah', 9),
('Nurul Muslimah', 'Koordinator', 'Bidang Sosial, Seni dan Budaya', 'bidang', 'Bidang Sosial, Seni dan Budaya', 10),
('Euis Muslihah, S.Th.I.', 'Anggota', 'Bidang Sosial, Seni dan Budaya', 'bidang', 'Bidang Sosial, Seni dan Budaya', 11),
('Shifa Husniah', 'Anggota', 'Bidang Sosial, Seni dan Budaya', 'bidang', 'Bidang Sosial, Seni dan Budaya', 12),
('Maya Rosita', 'Anggota', 'Bidang Sosial, Seni dan Budaya', 'bidang', 'Bidang Sosial, Seni dan Budaya', 13),
('Yuni Fitria Ningsih', 'Anggota', 'Bidang Sosial, Seni dan Budaya', 'bidang', 'Bidang Sosial, Seni dan Budaya', 14),
('Wardah Sa''adatul Hafazah', 'Koordinator', 'Bidang Kesehatan dan Lingkungan Hidup', 'bidang', 'Bidang Kesehatan dan Lingkungan Hidup', 15),
('Alvianita Ellyca Putri, S.Akt', 'Anggota', 'Bidang Kesehatan dan Lingkungan Hidup', 'bidang', 'Bidang Kesehatan dan Lingkungan Hidup', 16),
('Siti Afifah', 'Anggota', 'Bidang Kesehatan dan Lingkungan Hidup', 'bidang', 'Bidang Kesehatan dan Lingkungan Hidup', 17),
('Yani Maryani', 'Anggota', 'Bidang Kesehatan dan Lingkungan Hidup', 'bidang', 'Bidang Kesehatan dan Lingkungan Hidup', 18),
('Suaifah', 'Anggota', 'Bidang Kesehatan dan Lingkungan Hidup', 'bidang', 'Bidang Kesehatan dan Lingkungan Hidup', 19),
('Atikah Nur Fadhilah, S.H', 'Koordinator', 'Bidang Advokasi Hukum dan Politik', 'bidang', 'Bidang Advokasi Hukum dan Politik', 20),
('Ida Parida, S.H', 'Anggota', 'Bidang Advokasi Hukum dan Politik', 'bidang', 'Bidang Advokasi Hukum dan Politik', 21),
('Tania Melani, A. Md. A.B.', 'Anggota', 'Bidang Advokasi Hukum dan Politik', 'bidang', 'Bidang Advokasi Hukum dan Politik', 22),
('Marini', 'Anggota', 'Bidang Advokasi Hukum dan Politik', 'bidang', 'Bidang Advokasi Hukum dan Politik', 23),
('Dwi Putri Diyanti N', 'Koordinator', 'Bidang Ekonomi dan Koperasi', 'bidang', 'Bidang Ekonomi dan Koperasi', 24),
('Dewi Sintia Ningrum, S.M.', 'Anggota', 'Bidang Ekonomi dan Koperasi', 'bidang', 'Bidang Ekonomi dan Koperasi', 25),
('Dewi Purwanti, S.E.Sy.', 'Anggota', 'Bidang Ekonomi dan Koperasi', 'bidang', 'Bidang Ekonomi dan Koperasi', 26),
('Nurul Faizah', 'Anggota', 'Bidang Ekonomi dan Koperasi', 'bidang', 'Bidang Ekonomi dan Koperasi', 27),
('Hilda Safira', 'Koordinator', 'Bidang Penelitian dan Pengembangan', 'bidang', 'Bidang Penelitian dan Pengembangan', 28),
('Atika Sari, S.Kom.', 'Anggota', 'Bidang Penelitian dan Pengembangan', 'bidang', 'Bidang Penelitian dan Pengembangan', 29),
('Septi Arrianti, S.IP.', 'Anggota', 'Bidang Penelitian dan Pengembangan', 'bidang', 'Bidang Penelitian dan Pengembangan', 30),
('Neneng Kholisoh, S.Ag', 'Anggota', 'Bidang Penelitian dan Pengembangan', 'bidang', 'Bidang Penelitian dan Pengembangan', 31),
('Shifa Awalia', 'Anggota', 'Bidang Penelitian dan Pengembangan', 'bidang', 'Bidang Penelitian dan Pengembangan', 32),
('Hj. Rini Rizqiyya Maryono, S.H', 'Dewan Kehormatan', '', 'dewan_kehormatan', '', 0),
('Hj. Indri Eka Pratiwi, S.Pd., S.H., M.Kn', 'Dewan Kehormatan', '', 'dewan_kehormatan', '', 1),
('Menawati, S.HI.', 'Dewan Pembina', '', 'dewan_pembina', '', 0),
('Nyai Hj. Nur Eka Fatimatuzzahroh', 'Dewan Pembina', '', 'dewan_pembina', '', 1),
('Frida Amarilis, S.H.I.', 'Ketua', '', 'ketua', '', 0),
('Lina Marliana', 'Ketua', 'Koperasi Yasmin', 'lembaga', 'Koperasi Yasmin', 0),
('Siti Sopiah, S.Ak', 'Sekretaris', 'Koperasi Yasmin', 'lembaga', 'Koperasi Yasmin', 1),
('Irma Kusmiati', 'Bendahara', 'Koperasi Yasmin', 'lembaga', 'Koperasi Yasmin', 2),
('Busnainy', 'Bidang Pengembangan Pemasaran', 'Koperasi Yasmin', 'lembaga', 'Koperasi Yasmin', 3),
('Siti Umairoh, S.Pd.', 'Ketua', 'FORDAF', 'lembaga', 'FORDAF', 4),
('Alvina Nur Hana, S.Ag', 'Sekretaris', 'FORDAF', 'lembaga', 'FORDAF', 5),
('Yanti Asmawati S.Ag', 'Bendahara', 'FORDAF', 'lembaga', 'FORDAF', 6),
('Sri Nurmaliatul Haer, S.Pd.I', 'Ketua', 'LKP3A', 'lembaga', 'LKP3A', 7),
('Ulpah Assaadah S.Psi', 'Sekretaris', 'LKP3A', 'lembaga', 'LKP3A', 8),
('Ustadzah Dafiniyatul ‘Ulum', 'Ketua', 'IHF', 'lembaga', 'IHF', 9),
('Ustadzah Sholihah, S.Pd', 'Anggota', 'IHF', 'lembaga', 'IHF', 10),
('Ustadzah Rohmah', 'Anggota', 'IHF', 'lembaga', 'IHF', 11),
('Ketua PC NU Kota Tangerang', 'Penasehat', '', 'penasehat', '', 0),
('Ketua PC Muslimat NU Kota Tangerang', 'Penasehat', '', 'penasehat', '', 1),
('Siti Maliha, S.Th.I.', 'Sekretaris', '', 'sekretaris', '', 0),
('Wahyu Arianti Permatasari, S.H', 'Sekretaris I', '', 'sekretaris', '', 1),
('Friza Absari, S.Hum', 'Sekretaris II', '', 'sekretaris', '', 2),
('Ningrum Mudi Pertami, SS, MM', 'Wakil Ketua I', '', 'wakil_ketua', '', 0),
('Liliyana, S.Sos, M.I.Kom', 'Wakil Ketua II', '', 'wakil_ketua', '', 1),
('Een Irianti, S.Sos., M.Sos', 'Wakil Ketua III', '', 'wakil_ketua', '', 2),
('Elsa Salsabilah S.Sos', 'Wakil Ketua IV', '', 'wakil_ketua', '', 3);

UPDATE pengurus AS existing
INNER JOIN migration_005_pengurus AS seed
  ON existing.nama = seed.nama
  AND existing.jabatan = seed.jabatan
  AND COALESCE(existing.bidang, '') = seed.bidang
SET existing.bidang = seed.bidang,
    existing.kategori = seed.kategori,
    existing.kelompok = seed.kelompok,
    existing.urutan = seed.urutan;

INSERT INTO pengurus (nama, jabatan, bidang, kategori, kelompok, urutan)
SELECT seed.nama, seed.jabatan, seed.bidang, seed.kategori, seed.kelompok, seed.urutan
FROM migration_005_pengurus AS seed
WHERE NOT EXISTS (
  SELECT 1
  FROM pengurus AS existing
  WHERE existing.nama = seed.nama
    AND existing.jabatan = seed.jabatan
    AND COALESCE(existing.bidang, '') = seed.bidang
);

DROP TEMPORARY TABLE migration_005_pengurus;

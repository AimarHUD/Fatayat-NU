CREATE DATABASE IF NOT EXISTS fatayat_nu_tangerang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fatayat_nu_tangerang;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(150) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori_berita (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE berita (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT UNSIGNED NULL,
  judul VARCHAR(255) NOT NULL,
  slug VARCHAR(280) NOT NULL UNIQUE,
  ringkasan TEXT,
  isi LONGTEXT NOT NULL,
  thumbnail VARCHAR(255),
  penulis VARCHAR(150) DEFAULT 'Admin',
  status ENUM('draft','publikasi') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_berita_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_berita(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE produk_koperasi (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  deskripsi TEXT,
  harga DECIMAL(12,2) NOT NULL DEFAULT 0,
  pemilik VARCHAR(150),
  whatsapp VARCHAR(30),
  gambar VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE mitra (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  deskripsi TEXT,
  logo VARCHAR(255),
  website VARCHAR(255),
  slug VARCHAR(120) NULL UNIQUE,
  subjudul VARCHAR(255),
  urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  tentang LONGTEXT,
  judul_tentang VARCHAR(150),
  judul_pencapaian VARCHAR(150),
  judul_tujuan VARCHAR(150),
  judul_program VARCHAR(150),
  judul_keunggulan VARCHAR(150),
  judul_struktur VARCHAR(150),
  judul_pencapaian_penting VARCHAR(150),
  judul_visi VARCHAR(150),
  visi_masa_depan LONGTEXT,
  judul_kerjasama VARCHAR(150),
  judul_kontak VARCHAR(150),
  kontak_pengantar TEXT,
  kontak_hotline VARCHAR(100),
  kontak_email VARCHAR(180),
  kontak_alamat TEXT,
  kutipan TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_mitra_aktif_urutan (aktif, urutan)
) ENGINE=InnoDB;

CREATE TABLE mitra_item (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  mitra_id INT UNSIGNED NOT NULL,
  jenis VARCHAR(40) NOT NULL,
  judul VARCHAR(255) NOT NULL DEFAULT '',
  isi LONGTEXT,
  gambar VARCHAR(255),
  urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_mitra_item_mitra FOREIGN KEY (mitra_id) REFERENCES mitra(id) ON DELETE CASCADE,
  INDEX idx_mitra_item_urutan (mitra_id, jenis, urutan)
) ENGINE=InnoDB;

INSERT INTO mitra (
  nama, slug, subjudul, urutan, aktif, deskripsi, tentang, judul_tentang,
  judul_pencapaian, judul_tujuan, judul_program, judul_keunggulan, judul_struktur,
  judul_pencapaian_penting, judul_visi, visi_masa_depan, judul_kerjasama,
  judul_kontak, kontak_pengantar, kutipan
) VALUES
(
  'Ikatan Hafidzah Fatayat (IHF)', 'ihf', 'Wadah Penghafal Al-Qur''an Perempuan Muslimah di PC Kota Tangerang', 1, 1,
  'Ikatan Hafidzah Fatayat (IHF) adalah lembaga di bawah naungan Fatayat NU PC Kota Tangerang yang berfungsi sebagai wadah bagi perempuan Muslimah penghafal Al-Qur''an. Lembaga ini bertujuan untuk membina, memberdayakan, dan mempererat silaturahmi para hafidzah agar dapat berkontribusi aktif dalam dakwah Islam, pendidikan, dan pemberdayaan masyarakat. IHF menjadi ruang bagi perempuan muda Muslimah untuk terus menjaga hafalan Al-Qur''an sekaligus mengembangkan potensi diri sesuai dengan nilai-nilai Islam Ahlussunnah wal Jama''ah.',
  'Ikatan Hafidzah Fatayat (IHF) adalah lembaga di bawah naungan Fatayat NU PC Kota Tangerang yang berfungsi sebagai wadah bagi perempuan Muslimah penghafal Al-Qur''an. Lembaga ini bertujuan untuk membina, memberdayakan, dan mempererat silaturahmi para hafidzah agar dapat berkontribusi aktif dalam dakwah Islam, pendidikan, dan pemberdayaan masyarakat. IHF menjadi ruang bagi perempuan muda Muslimah untuk terus menjaga hafalan Al-Qur''an sekaligus mengembangkan potensi diri sesuai dengan nilai-nilai Islam Ahlussunnah wal Jama''ah.',
  'Tentang IHF', 'Pencapaian', 'Tujuan Utama', 'Program Unggulan', 'Keunggulan IHF PC Kota Tangerang', 'Struktur Organisasi',
  'Pencapaian Penting', 'Visi Masa Depan',
  'Ikatan Hafidzah Fatayat (IHF) PC Kota Tangerang bercita-cita menjadi lembaga terdepan dalam membina perempuan Muslimah penghafal Al-Qur''an yang tidak hanya istiqamah menjaga hafalan tetapi juga mampu berkontribusi aktif dalam pembangunan masyarakat melalui dakwah Islam yang damai dan inklusif.',
  'Kerjasama Strategis', 'Kontak', NULL,
  'Ikatan Hafidzah Fatayat (IHF) PC Kota Tangerang berkomitmen untuk terus menjadi wadah pembinaan hafidzah perempuan Muslimah yang berdaya guna bagi agama, keluarga, dan masyarakat luas.'
),
(
  'LKP3A Fatayat NU', 'lkp3a', 'Lembaga Konsultasi Pemberdayaan Perempuan dan Perlindungan Anak di PC Kota Tangerang', 2, 1,
  'LKP3A Fatayat NU PC Kota Tangerang adalah lembaga yang berkomitmen untuk memberikan pendampingan hukum dan psikologis bagi perempuan serta anak-anak korban kekerasan di wilayah PC Kota Tangerang. Sebagai bagian dari Fatayat NU, LKP3A menjadi garda terdepan dalam upaya perlindungan dan pemberdayaan perempuan serta anak melalui berbagai program unggulan.',
  'LKP3A Fatayat NU PC Kota Tangerang adalah lembaga yang berkomitmen untuk memberikan pendampingan hukum dan psikologis bagi perempuan serta anak-anak korban kekerasan di wilayah PC Kota Tangerang. Sebagai bagian dari Fatayat NU, LKP3A menjadi garda terdepan dalam upaya perlindungan dan pemberdayaan perempuan serta anak melalui berbagai program unggulan.',
  'Tentang LKP3A', 'Pencapaian', 'Tujuan Utama', 'Program Unggulan', 'Keunggulan LKP3A', 'Struktur Organisasi',
  'Pencapaian Penting', 'Visi Masa Depan', NULL, 'Kerjasama Strategis', 'Kontak',
  'Untuk layanan konsultasi atau pelaporan kasus, silakan hubungi:',
  'LKP3A Fatayat NU PC Kota Tangerang berkomitmen untuk terus menjadi wadah yang aman dan terpercaya bagi perempuan dan anak-anak korban kekerasan di PC Kota Tangerang, sesuai dengan nilai-nilai Islam Ahlussunnah wal Jama''ah yang menjunjung tinggi kemanusiaan dan keadilan.'
),
(
  'FORDAF Fatayat NU', 'fordaf', 'Forum Daiyah: Wadah Pengembangan Daiyah Perempuan Muslimah', 3, 1,
  'FORDAF (Forum Daiyah) Fatayat NU PC Kota Tangerang adalah lembaga di bawah naungan Fatayat NU yang berfungsi sebagai wadah pembinaan, pengembangan, dan pemberdayaan para daiyah perempuan. Forum ini bertujuan untuk mencetak daiyah yang tangguh, berwawasan kebangsaan, dan mampu menyampaikan dakwah Islam rahmatan lil ''alamin dengan pendekatan yang hikmah dan relevan. Selain menjadi ruang silaturahmi antar daiyah, FORDAF juga mempererat komunikasi antar pengurus dan kader dalam mendukung misi dakwah berbasis nilai-nilai Ahlussunnah wal Jama''ah.',
  'FORDAF (Forum Daiyah) Fatayat NU PC Kota Tangerang adalah lembaga di bawah naungan Fatayat NU yang berfungsi sebagai wadah pembinaan, pengembangan, dan pemberdayaan para daiyah perempuan. Forum ini bertujuan untuk mencetak daiyah yang tangguh, berwawasan kebangsaan, dan mampu menyampaikan dakwah Islam rahmatan lil ''alamin dengan pendekatan yang hikmah dan relevan. Selain menjadi ruang silaturahmi antar daiyah, FORDAF juga mempererat komunikasi antar pengurus dan kader dalam mendukung misi dakwah berbasis nilai-nilai Ahlussunnah wal Jama''ah.',
  'Tentang FORDAF', 'Pencapaian', 'Tujuan Utama', 'Program Unggulan', 'Keunggulan FORDAF', 'Struktur Organisasi',
  'Pencapaian Penting', 'Visi Masa Depan',
  'FORDAF Fatayat NU PC Kota Tangerang bercita-cita menjadi lembaga terdepan dalam mencetak daiyah perempuan Muslimah yang progresif, inklusif, dan berdampak luas bagi masyarakat. Dengan program-program inovatif serta pendekatan dakwah berbasis teknologi modern, FORDAF berkomitmen untuk terus menyebarkan Islam moderat yang membawa rahmat bagi seluruh alam.',
  'Kerjasama Strategis', 'Kontak', NULL,
  'FORDAF Fatayat NU PC Kota Tangerang berkomitmen untuk terus mencetak daiyah perempuan Muslimah yang tangguh, berwawasan kebangsaan, dan mampu menyampaikan dakwah Islam rahmatan lil ''alamin dengan pendekatan yang hikmah dan relevan dengan tantangan zaman.'
),
(
  'Koperasi Yasmin', 'koperasi-yasmin', 'Lembaga Ekonomi Pemberdayaan Perempuan Muslimah di PC Kota Tangerang', 4, 1,
  'Koperasi Yasmin adalah lembaga ekonomi di bawah naungan Fatayat NU PC Kota Tangerang yang berfokus pada pemberdayaan ekonomi perempuan Muslimah. Didirikan dengan semangat gotong royong dan kemandirian, Koperasi Yasmin menyediakan layanan keuangan mikro, pelatihan kewirausahaan, dan pendampingan usaha bagi anggotanya. Nama ''Yasmin'' diambil dari nama bunga melati dalam bahasa Arab yang melambangkan kesucian dan keharuman, mencerminkan harapan agar koperasi ini dapat memberikan manfaat yang menyebar luas bagi masyarakat, khususnya perempuan muda Muslimah di PC Kota Tangerang.',
  'Koperasi Yasmin adalah lembaga ekonomi di bawah naungan Fatayat NU PC Kota Tangerang yang berfokus pada pemberdayaan ekonomi perempuan Muslimah. Didirikan dengan semangat gotong royong dan kemandirian, Koperasi Yasmin menyediakan layanan keuangan mikro, pelatihan kewirausahaan, dan pendampingan usaha bagi anggotanya. Nama ''Yasmin'' diambil dari nama bunga melati dalam bahasa Arab yang melambangkan kesucian dan keharuman, mencerminkan harapan agar koperasi ini dapat memberikan manfaat yang menyebar luas bagi masyarakat, khususnya perempuan muda Muslimah di PC Kota Tangerang.',
  'Tentang Koperasi Yasmin', 'Pencapaian', 'Tujuan Utama', 'Layanan Unggulan', 'Keunggulan Koperasi Yasmin', 'Struktur Organisasi',
  'Pencapaian Penting', 'Visi Masa Depan',
  'Koperasi Yasmin bercita-cita menjadi lembaga ekonomi syariah terdepan yang memberdayakan perempuan muda Muslimah di PC Kota Tangerang. Dengan pendekatan yang inovatif dan inklusif, Koperasi Yasmin berkomitmen untuk terus mengembangkan program-program yang mendukung kemandirian ekonomi anggotanya, serta berkontribusi dalam membangun ekonomi umat yang tangguh dan berkelanjutan.',
  'Kerjasama Strategis', 'Kontak', NULL,
  'Koperasi Yasmin berkomitmen untuk menjadi motor penggerak ekonomi perempuan muda Muslimah melalui layanan keuangan syariah, pelatihan kewirausahaan, dan pendampingan usaha yang berkelanjutan.'
);

INSERT INTO mitra_item (mitra_id, jenis, judul, isi, urutan)
SELECT p.id, seed.jenis, seed.judul, seed.isi, seed.urutan
FROM mitra p
JOIN (
  SELECT 'ihf' AS slug, 'pencapaian' AS jenis, 'Hafidzah aktif' AS judul, '' AS isi, 1 AS urutan
  UNION ALL SELECT 'ihf', 'pencapaian', 'Majelis muraja''ah', '', 2
  UNION ALL SELECT 'ihf', 'pencapaian', 'Pelatihan dai', '', 3
  UNION ALL SELECT 'ihf', 'tujuan', '', 'Membina hafidzah perempuan Muslimah agar tetap istiqamah dalam menjaga hafalan Al-Qur''an.', 1
  UNION ALL SELECT 'ihf', 'tujuan', '', 'Memberikan pelatihan kepada hafidzah untuk berperan aktif dalam dakwah Islam berbasis Al-Qur''an.', 2
  UNION ALL SELECT 'ihf', 'tujuan', '', 'Membangun jaringan hafidzah di PC Kota Tangerang untuk mendukung program-program keagamaan dan sosial.', 3
  UNION ALL SELECT 'ihf', 'program', 'Majelis Hafalan dan Muraja''ah Rutin', 'Mengadakan pertemuan rutin untuk muraja''ah (mengulang hafalan) di tingkat cabang dan ranting.
Memberikan bimbingan intensif kepada hafidzah agar dapat menyelesaikan hafalan secara sistematis.', 1
  UNION ALL SELECT 'ihf', 'program', 'Pelatihan Daiyah Hafidzah', 'Membekali para hafidzah dengan kemampuan berdakwah berbasis Al-Qur''an.
Pelatihan public speaking dan pengelolaan majelis taklim.', 2
  UNION ALL SELECT 'ihf', 'program', 'Seminar Al-Qur''an Berbasis Perempuan', 'Menyelenggarakan seminar tentang peran perempuan dalam menjaga nilai-nilai Al-Qur''an.
Fokus pada implementasi nilai Al-Qur''an di keluarga dan masyarakat.', 3
  UNION ALL SELECT 'ihf', 'program', 'Kampanye Cinta Al-Qur''an', 'Mengadakan kegiatan untuk meningkatkan kecintaan masyarakat terhadap Al-Qur''an.
Lomba tahfidz, tadarrus massal, dan edukasi tentang keutamaan menghafal Al-Qur''an.', 4
  UNION ALL SELECT 'ihf', 'keunggulan', 'Pembinaan Berkelanjutan', 'Program muraja''ah rutin memastikan kualitas hafalan para anggota tetap terjaga dengan baik.', 1
  UNION ALL SELECT 'ihf', 'keunggulan', 'Pendekatan Inklusif', 'IHF membuka peluang bagi perempuan Muslimah dari berbagai usia untuk bergabung dan belajar menghafal Al-Qur''an secara bertahap.', 2
  UNION ALL SELECT 'ihf', 'keunggulan', 'Jaringan Luas', 'Dengan dukungan Fatayat NU PC Kota Tangerang, IHF memiliki jaringan yang kuat di tingkat PAC (Pimpinan Anak Cabang) hingga ranting.', 3
  UNION ALL SELECT 'ihf', 'struktur', 'Ketua', '', 1
  UNION ALL SELECT 'ihf', 'struktur', 'Sekretaris', '', 2
  UNION ALL SELECT 'ihf', 'struktur', 'Koordinator Program', '', 3
  UNION ALL SELECT 'ihf', 'pencapaian_penting', '', 'Majelis muraja''ah rutin menjadi ruang pembinaan hafalan bagi anggota.', 1
  UNION ALL SELECT 'ihf', 'pencapaian_penting', '', 'Pelatihan dai hafidzah dilaksanakan untuk membekali kader dengan kemampuan berdakwah berbasis Al-Qur''an.', 2
  UNION ALL SELECT 'ihf', 'pencapaian_penting', '', 'Majelis hafalan mempererat silaturahmi dan kontribusi anggota dalam kegiatan sosial-keagamaan.', 3
  UNION ALL SELECT 'lkp3a', 'pencapaian', 'Kasus ditangani', '', 1
  UNION ALL SELECT 'lkp3a', 'pencapaian', 'Kader terlatih', '', 2
  UNION ALL SELECT 'lkp3a', 'pencapaian', 'Sesi edukasi', '', 3
  UNION ALL SELECT 'lkp3a', 'program', 'Konsultasi Hukum dan Psikologis', 'Layanan konsultasi gratis.
Tim ahli hukum dan psikolog.
Jaminan kerahasiaan korban.', 1
  UNION ALL SELECT 'lkp3a', 'program', 'Pendampingan Korban Kekerasan', 'Pendampingan intensif kasus.
Shelter sementara bagi korban.
Koordinasi dengan pihak berwajib.', 2
  UNION ALL SELECT 'lkp3a', 'program', 'Edukasi Pencegahan KDRT', 'Seminar dan workshop pencegahan.
Kelompok diskusi rutin.
Materi edukasi digital.', 3
  UNION ALL SELECT 'fordaf', 'pencapaian', 'Daiyah terlatih', '', 1
  UNION ALL SELECT 'fordaf', 'pencapaian', 'Sesi edukasi', '', 2
  UNION ALL SELECT 'fordaf', 'pencapaian', 'Daiyah digital', '', 3
  UNION ALL SELECT 'fordaf', 'tujuan', '', 'Meningkatkan kapasitas intelektual dan spiritual para daiyah perempuan Muslimah di PC Kota Tangerang.', 1
  UNION ALL SELECT 'fordaf', 'tujuan', '', 'Menyediakan platform untuk berbagi ilmu, pengalaman, dan metode dakwah yang efektif.', 2
  UNION ALL SELECT 'fordaf', 'tujuan', '', 'Memperkuat peran perempuan dalam menyebarkan Islam moderat yang inklusif dan damai.', 3
  UNION ALL SELECT 'fordaf', 'program', 'Kampanye Dakwah Berbasis Keluarga', 'Membina keluarga sebagai unit utama dalam menyebarkan nilai-nilai Islam.
Pengajian keluarga dan pelatihan parenting Islami.
Membentuk generasi nasionalis-religius.', 1
  UNION ALL SELECT 'fordaf', 'program', 'Pelatihan Dasar Daiyah', 'Public speaking dan penulisan materi dakwah.
Wawasan kebangsaan untuk daiyah.
Mencetak daiyah yang percaya diri dan kompeten.', 2
  UNION ALL SELECT 'fordaf', 'program', 'TOT (Training of Trainer) Daiyah', 'Program pelatihan lanjutan untuk fasilitator.
Pendampingan kader-kader baru di tingkat lokal.
Pengembangan metode dakwah yang efektif.', 3
  UNION ALL SELECT 'fordaf', 'program', 'Edukasi Kesetaraan Gender Berbasis Islam', 'Seminar dan lokakarya tentang peran perempuan dalam dakwah Islam.
Pendekatan sesuai nilai-nilai Ahlussunnah wal Jama''ah.
Pemberdayaan perempuan dalam dakwah.', 4
  UNION ALL SELECT 'fordaf', 'program', 'Nyantri Keren', 'Kajian kitab kuning dan wawasan kebangsaan.
Metode dakwah kekinian untuk daiyah modern.
Relevan dengan tantangan zaman.', 5
  UNION ALL SELECT 'fordaf', 'keunggulan', 'Pendekatan Inklusif', 'FORDAF merangkul semua lapisan masyarakat untuk bersama-sama membangun komunitas dakwah yang damai dan toleran.', 1
  UNION ALL SELECT 'fordaf', 'keunggulan', 'Metode Dakwah Kekinian', 'Menggunakan pendekatan modern seperti media sosial, video dakwah pendek, dan podcast untuk menjangkau audiens muda.', 2
  UNION ALL SELECT 'fordaf', 'keunggulan', 'Jaringan Luas', 'FORDAF memiliki jaringan di setiap Pimpinan Anak Cabang (PAC) Fatayat NU PC Kota Tangerang sehingga kegiatan dakwah dapat dilakukan secara merata di seluruh wilayah.', 3
  UNION ALL SELECT 'fordaf', 'struktur', 'Ketua', '', 1
  UNION ALL SELECT 'fordaf', 'struktur', 'Sekretaris', '', 2
  UNION ALL SELECT 'fordaf', 'struktur', 'Koordinator Program', '', 3
  UNION ALL SELECT 'fordaf', 'pencapaian_penting', '', 'Pelaksanaan program Nyantri Keren secara rutin untuk meningkatkan kapasitas para daiyah di PC Kota Tangerang.', 1
  UNION ALL SELECT 'fordaf', 'pencapaian_penting', '', 'Kolaborasi dalam kampanye anti-radikalisme melalui dakwah berbasis keluarga.', 2
  UNION ALL SELECT 'fordaf', 'pencapaian_penting', '', 'Pembentukan jaringan daiyah di tingkat PAC Fatayat NU PC Kota Tangerang.', 3
  UNION ALL SELECT 'koperasi-yasmin', 'pencapaian', 'Anggota aktif', '', 1
  UNION ALL SELECT 'koperasi-yasmin', 'pencapaian', 'UMKM binaan', '', 2
  UNION ALL SELECT 'koperasi-yasmin', 'pencapaian', 'Perputaran dana', '', 3
  UNION ALL SELECT 'koperasi-yasmin', 'tujuan', '', 'Meningkatkan kesejahteraan ekonomi anggota melalui layanan keuangan mikro yang sesuai dengan prinsip syariah.', 1
  UNION ALL SELECT 'koperasi-yasmin', 'tujuan', '', 'Mengembangkan kapasitas kewirausahaan perempuan muda Muslimah melalui pelatihan dan pendampingan usaha.', 2
  UNION ALL SELECT 'koperasi-yasmin', 'tujuan', '', 'Membangun jaringan ekonomi yang kuat di antara anggota Fatayat NU dan masyarakat luas di PC Kota Tangerang.', 3
  UNION ALL SELECT 'koperasi-yasmin', 'program', 'Simpan Pinjam Syariah', 'Layanan simpanan dengan bagi hasil yang kompetitif.
Pembiayaan usaha mikro dengan akad syariah.
Sistem angsuran yang fleksibel dan terjangkau.', 1
  UNION ALL SELECT 'koperasi-yasmin', 'program', 'Pemasaran Produk UMKM', 'Fasilitasi pemasaran produk anggota melalui bazar dan pameran.
Platform digital untuk mempromosikan produk UMKM binaan.
Jaringan pemasaran yang luas melalui kerja sama dengan berbagai pihak.', 2
  UNION ALL SELECT 'koperasi-yasmin', 'program', 'Pelatihan Kewirausahaan', 'Program Santripreneur untuk mengembangkan jiwa wirausaha.
Pelatihan manajemen usaha dan keuangan.
Workshop pengembangan produk dan inovasi.', 3
  UNION ALL SELECT 'koperasi-yasmin', 'program', 'Pendampingan Usaha', 'Konsultasi bisnis dan strategi pengembangan usaha.
Pendampingan legalitas usaha dan sertifikasi produk.
Monitoring dan evaluasi perkembangan usaha anggota.', 4
  UNION ALL SELECT 'koperasi-yasmin', 'keunggulan', 'Berbasis Syariah', 'Seluruh transaksi dan layanan keuangan dijalankan sesuai dengan prinsip ekonomi syariah, memberikan ketenangan bagi anggota dalam bermuamalah.', 1
  UNION ALL SELECT 'koperasi-yasmin', 'keunggulan', 'Pendekatan Komunitas', 'Koperasi Yasmin membangun ekosistem ekonomi berbasis komunitas yang saling mendukung, tidak hanya fokus pada aspek finansial tetapi juga sosial.', 2
  UNION ALL SELECT 'koperasi-yasmin', 'keunggulan', 'Pendampingan Intensif', 'Memberikan pendampingan intensif bagi anggota yang memiliki usaha, mulai dari perencanaan hingga pengembangan usaha.', 3
  UNION ALL SELECT 'koperasi-yasmin', 'struktur', 'Ketua', '', 1
  UNION ALL SELECT 'koperasi-yasmin', 'struktur', 'Sekretaris', '', 2
  UNION ALL SELECT 'koperasi-yasmin', 'struktur', 'Bendahara', '', 3
  UNION ALL SELECT 'koperasi-yasmin', 'pencapaian_penting', '', 'UMKM anggota dibina melalui pendampingan usaha.', 1
  UNION ALL SELECT 'koperasi-yasmin', 'pencapaian_penting', '', 'Pelatihan kewirausahaan diselenggarakan untuk memperkuat kapasitas anggota.', 2
  UNION ALL SELECT 'koperasi-yasmin', 'pencapaian_penting', '', 'Pembiayaan usaha mikro difasilitasi bagi anggota sesuai prinsip syariah.', 3
) AS seed ON seed.slug = p.slug;

CREATE TABLE pengurus (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  jabatan VARCHAR(150) NOT NULL,
  bidang VARCHAR(150),
  foto VARCHAR(255),
  kategori VARCHAR(40) NOT NULL DEFAULT 'lainnya',
  kelompok VARCHAR(180) NOT NULL DEFAULT '',
  urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE galeri (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(180) NOT NULL,
  keterangan TEXT,
  foto VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE agenda (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(180) NOT NULL,
  deskripsi TEXT NOT NULL,
  location_type ENUM('online','offline') NOT NULL DEFAULT 'offline',
  zoom_link VARCHAR(500),
  zoom_meeting_id VARCHAR(100),
  zoom_passcode VARCHAR(100),
  venue_name VARCHAR(180),
  address TEXT,
  poster VARCHAR(255),
  kategori ENUM('Ekonomi','Keagamaan','Sosial','Pendidikan','Kesehatan','Lainnya') NOT NULL DEFAULT 'Lainnya',
  tanggal DATE NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME,
  registration_url VARCHAR(1000),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_agenda_tanggal_mulai (tanggal, jam_mulai)
) ENGINE=InnoDB;

CREATE TABLE agenda_tokoh (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  agenda_id INT UNSIGNED NOT NULL,
  nama VARCHAR(180) NOT NULL,
  jabatan VARCHAR(180),
  foto VARCHAR(255),
  urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_agenda_tokoh_agenda FOREIGN KEY (agenda_id) REFERENCES agenda(id) ON DELETE CASCADE,
  INDEX idx_agenda_tokoh_agenda_urutan (agenda_id, urutan)
) ENGINE=InnoDB;

CREATE TABLE pengajuan_kemitraan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_organisasi VARCHAR(180) NOT NULL,
  nama_penanggung_jawab VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  whatsapp VARCHAR(30) NOT NULL,
  jenis_kerja_sama VARCHAR(150) NOT NULL,
  deskripsi TEXT NOT NULL,
  status ENUM('baru','diproses','selesai') DEFAULT 'baru',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pesan_kontak (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  email VARCHAR(150),
  whatsapp VARCHAR(30),
  subjek VARCHAR(180),
  pesan TEXT NOT NULL,
  status ENUM('baru','dibaca','selesai') DEFAULT 'baru',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pengaturan_website (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE musik_latar (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(180) NOT NULL,
  file_path VARCHAR(255) NOT NULL UNIQUE,
  urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_musik_latar_urutan (urutan, id)
) ENGINE=InnoDB;

INSERT INTO users (username, email, password, nama_lengkap) VALUES
('admin', 'admin@fatayat-tangerang.or.id', '$2y$10$nfYXMDQfFIFkXUFQS1.df.pFnSdn7YT1Y.eXEsntWIgdpIit4b7ZG', 'Administrator');

INSERT INTO kategori_berita (nama, slug) VALUES
('Kegiatan', 'kegiatan'),
('Pengembangan', 'pengembangan'),
('Pengumuman', 'pengumuman');

INSERT INTO pengaturan_website (setting_key, setting_value) VALUES
('nama_organisasi', 'FATAYAT NU PC KOTA TANGERANG'),
('public_url', ''),
('logo_path', ''),
('alamat', 'Jln.Mayjen Sutoyo, Lapangan Ahmad Yani Kelurahan Sukarasa Kota Tangerang'),
('email', 'fatayatnukotangerang@gmail.com'),
('whatsapp', ''),
('instagram', ''),
('facebook', ''),
('youtube', ''),
('tiktok', ''),
('ketua_nama', 'Frida Amarilis, S.H.I'),
('ketua_jabatan', 'Ketua PC Fatayat NU Kota Tangerang'),
('ketua_periode', 'TODO: isi periode kepengurusan'),
('ketua_foto', 'assets/images/ketua-frida-amarilis.png'),
('ketua_sambutan', 'Assalamu''alaikum Warahmatullahi Wabarakatuh.\n\nSelamat datang di website resmi Fatayat NU PC Kota Tangerang. Website ini menjadi ruang informasi dan silaturahmi bagi kader serta masyarakat.\n\nDengan semangat perempuan muda berdaya, kami berikhtiar menguatkan pengkaderan, pendidikan, kepedulian sosial, dan kemandirian perempuan. Draf sambutan ini perlu ditinjau dan disahkan oleh ketua.\n\nMari berkolaborasi untuk menghadirkan manfaat bagi umat dan bangsa. Wassalamu''alaikum Warahmatullahi Wabarakatuh.'),
('statistik_pac', ''),
('statistik_ranting', ''),
('statistik_anggota', ''),
('statistik_kegiatan', ''),
('tentang_singkat', 'Fatayat Nahdlatul Ulama PC Kota Tangerang berkomitmen melayani, memberdayakan, dan mendampingi perempuan muda melalui pengkaderan, pendidikan, sosial, ekonomi, dan kemitraan.');

INSERT INTO musik_latar (judul, file_path, urutan) VALUES
('Mars Fatayat NU', 'uploads/music/a31d801d81ad78846df9a598.mp4', 0);

INSERT INTO berita (kategori_id, judul, slug, ringkasan, isi, penulis, status) VALUES
(1, 'Fatayat NU Kota Tangerang Melaksanakan Penguatan Kader', 'fatayat-nu-kota-tangerang-melaksanakan-penguatan-kader',
 'Penguatan wawasan dan kepemimpinan bagi kader perempuan muda.',
 '<p>Kegiatan penguatan kader menjadi sarana untuk meningkatkan wawasan kebangsaan, kepemimpinan, dan kontribusi perempuan muda bagi masyarakat.</p>',
 'Admin', 'draft'),
(2, 'Gerakan Pemberdayaan Ekonomi Perempuan', 'gerakan-pemberdayaan-ekonomi-perempuan',
 'Mendorong UMKM kader agar tumbuh mandiri dan berkelanjutan.',
 '<p>Program pemberdayaan ekonomi menghadirkan pendampingan, pelatihan, dan penguatan jejaring bagi UMKM yang dikelola oleh kader perempuan.</p>',
 'Admin', 'draft'),
(3, 'Pengumuman Kegiatan Organisasi', 'pengumuman-kegiatan-organisasi',
 'Informasi resmi mengenai agenda dan kegiatan organisasi.',
 '<p>Pengunjung dapat memantau agenda terbaru melalui situs resmi ini. Informasi resmi akan diperbarui oleh administrator organisasi.</p>',
 'Admin', 'draft');

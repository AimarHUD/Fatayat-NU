ALTER TABLE mitra
  ADD COLUMN slug VARCHAR(120) NULL,
  ADD COLUMN subjudul VARCHAR(255) NULL,
  ADD COLUMN urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  ADD COLUMN aktif TINYINT(1) NOT NULL DEFAULT 1,
  ADD COLUMN tentang LONGTEXT NULL,
  ADD COLUMN judul_tentang VARCHAR(150) NULL,
  ADD COLUMN judul_pencapaian VARCHAR(150) NULL,
  ADD COLUMN judul_tujuan VARCHAR(150) NULL,
  ADD COLUMN judul_program VARCHAR(150) NULL,
  ADD COLUMN judul_keunggulan VARCHAR(150) NULL,
  ADD COLUMN judul_struktur VARCHAR(150) NULL,
  ADD COLUMN judul_pencapaian_penting VARCHAR(150) NULL,
  ADD COLUMN judul_visi VARCHAR(150) NULL,
  ADD COLUMN visi_masa_depan LONGTEXT NULL,
  ADD COLUMN judul_kerjasama VARCHAR(150) NULL,
  ADD COLUMN judul_kontak VARCHAR(150) NULL,
  ADD COLUMN kontak_pengantar TEXT NULL,
  ADD COLUMN kontak_hotline VARCHAR(100) NULL,
  ADD COLUMN kontak_email VARCHAR(180) NULL,
  ADD COLUMN kontak_alamat TEXT NULL,
  ADD COLUMN kutipan TEXT NULL,
  ADD UNIQUE KEY uq_mitra_slug (slug),
  ADD KEY idx_mitra_aktif_urutan (aktif, urutan);

UPDATE mitra
SET slug = 'ihf',
    subjudul = 'Wadah Penghafal Al-Qur''an Perempuan Muslimah di PC Kota Tangerang',
    tentang = 'Ikatan Hafidzah Fatayat (IHF) adalah lembaga di bawah naungan Fatayat NU PC Kota Tangerang yang berfungsi sebagai wadah bagi perempuan Muslimah penghafal Al-Qur''an. Lembaga ini bertujuan untuk membina, memberdayakan, dan mempererat silaturahmi para hafidzah agar dapat berkontribusi aktif dalam dakwah Islam, pendidikan, dan pemberdayaan masyarakat. IHF menjadi ruang bagi perempuan muda Muslimah untuk terus menjaga hafalan Al-Qur''an sekaligus mengembangkan potensi diri sesuai dengan nilai-nilai Islam Ahlussunnah wal Jama''ah.',
    judul_tentang = 'Tentang IHF', judul_pencapaian = 'Pencapaian', judul_tujuan = 'Tujuan Utama',
    judul_program = 'Program Unggulan', judul_keunggulan = 'Keunggulan IHF PC Kota Tangerang',
    judul_struktur = 'Struktur Organisasi', judul_pencapaian_penting = 'Pencapaian Penting',
    judul_visi = 'Visi Masa Depan',
    visi_masa_depan = 'Ikatan Hafidzah Fatayat (IHF) PC Kota Tangerang bercita-cita menjadi lembaga terdepan dalam membina perempuan Muslimah penghafal Al-Qur''an yang tidak hanya istiqamah menjaga hafalan tetapi juga mampu berkontribusi aktif dalam pembangunan masyarakat melalui dakwah Islam yang damai dan inklusif.',
    judul_kerjasama = 'Kerjasama Strategis', judul_kontak = 'Kontak',
    kutipan = 'Ikatan Hafidzah Fatayat (IHF) PC Kota Tangerang berkomitmen untuk terus menjadi wadah pembinaan hafidzah perempuan Muslimah yang berdaya guna bagi agama, keluarga, dan masyarakat luas.'
WHERE id = (SELECT id FROM (SELECT id FROM mitra WHERE slug IS NULL AND LOWER(TRIM(nama)) IN ('ihf', 'ikatan hafidzah fatayat (ihf)') ORDER BY id LIMIT 1) AS match_ihf);

UPDATE mitra
SET slug = 'lkp3a',
    subjudul = 'Lembaga Konsultasi Pemberdayaan Perempuan dan Perlindungan Anak di PC Kota Tangerang',
    tentang = 'LKP3A Fatayat NU PC Kota Tangerang adalah lembaga yang berkomitmen untuk memberikan pendampingan hukum dan psikologis bagi perempuan serta anak-anak korban kekerasan di wilayah PC Kota Tangerang. Sebagai bagian dari Fatayat NU, LKP3A menjadi garda terdepan dalam upaya perlindungan dan pemberdayaan perempuan serta anak melalui berbagai program unggulan.',
    judul_tentang = 'Tentang LKP3A', judul_pencapaian = 'Pencapaian', judul_tujuan = 'Tujuan Utama',
    judul_program = 'Program Unggulan', judul_keunggulan = 'Keunggulan LKP3A',
    judul_struktur = 'Struktur Organisasi', judul_pencapaian_penting = 'Pencapaian Penting',
    judul_visi = 'Visi Masa Depan', judul_kerjasama = 'Kerjasama Strategis', judul_kontak = 'Kontak',
    kontak_pengantar = 'Untuk layanan konsultasi atau pelaporan kasus, silakan hubungi:',
    kutipan = 'LKP3A Fatayat NU PC Kota Tangerang berkomitmen untuk terus menjadi wadah yang aman dan terpercaya bagi perempuan dan anak-anak korban kekerasan di PC Kota Tangerang, sesuai dengan nilai-nilai Islam Ahlussunnah wal Jama''ah yang menjunjung tinggi kemanusiaan dan keadilan.'
WHERE id = (SELECT id FROM (SELECT id FROM mitra WHERE slug IS NULL AND LOWER(TRIM(nama)) IN ('lkp3a', 'lkp3a fatayat nu') ORDER BY id LIMIT 1) AS match_lkp3a);

UPDATE mitra
SET slug = 'fordaf',
    subjudul = 'Forum Daiyah: Wadah Pengembangan Daiyah Perempuan Muslimah',
    tentang = 'FORDAF (Forum Daiyah) Fatayat NU PC Kota Tangerang adalah lembaga di bawah naungan Fatayat NU yang berfungsi sebagai wadah pembinaan, pengembangan, dan pemberdayaan para daiyah perempuan. Forum ini bertujuan untuk mencetak daiyah yang tangguh, berwawasan kebangsaan, dan mampu menyampaikan dakwah Islam rahmatan lil ''alamin dengan pendekatan yang hikmah dan relevan. Selain menjadi ruang silaturahmi antar daiyah, FORDAF juga mempererat komunikasi antar pengurus dan kader dalam mendukung misi dakwah berbasis nilai-nilai Ahlussunnah wal Jama''ah.',
    judul_tentang = 'Tentang FORDAF', judul_pencapaian = 'Pencapaian', judul_tujuan = 'Tujuan Utama',
    judul_program = 'Program Unggulan', judul_keunggulan = 'Keunggulan FORDAF',
    judul_struktur = 'Struktur Organisasi', judul_pencapaian_penting = 'Pencapaian Penting',
    judul_visi = 'Visi Masa Depan',
    visi_masa_depan = 'FORDAF Fatayat NU PC Kota Tangerang bercita-cita menjadi lembaga terdepan dalam mencetak daiyah perempuan Muslimah yang progresif, inklusif, dan berdampak luas bagi masyarakat. Dengan program-program inovatif serta pendekatan dakwah berbasis teknologi modern, FORDAF berkomitmen untuk terus menyebarkan Islam moderat yang membawa rahmat bagi seluruh alam.',
    judul_kerjasama = 'Kerjasama Strategis', judul_kontak = 'Kontak',
    kutipan = 'FORDAF Fatayat NU PC Kota Tangerang berkomitmen untuk terus mencetak daiyah perempuan Muslimah yang tangguh, berwawasan kebangsaan, dan mampu menyampaikan dakwah Islam rahmatan lil ''alamin dengan pendekatan yang hikmah dan relevan dengan tantangan zaman.'
WHERE id = (SELECT id FROM (SELECT id FROM mitra WHERE slug IS NULL AND LOWER(TRIM(nama)) IN ('fordaf', 'fordaf fatayat nu') ORDER BY id LIMIT 1) AS match_fordaf);

UPDATE mitra
SET slug = 'koperasi-yasmin',
    subjudul = 'Lembaga Ekonomi Pemberdayaan Perempuan Muslimah di PC Kota Tangerang',
    tentang = 'Koperasi Yasmin adalah lembaga ekonomi di bawah naungan Fatayat NU PC Kota Tangerang yang berfokus pada pemberdayaan ekonomi perempuan Muslimah. Didirikan dengan semangat gotong royong dan kemandirian, Koperasi Yasmin menyediakan layanan keuangan mikro, pelatihan kewirausahaan, dan pendampingan usaha bagi anggotanya. Nama ''Yasmin'' diambil dari nama bunga melati dalam bahasa Arab yang melambangkan kesucian dan keharuman, mencerminkan harapan agar koperasi ini dapat memberikan manfaat yang menyebar luas bagi masyarakat, khususnya perempuan muda Muslimah di PC Kota Tangerang.',
    judul_tentang = 'Tentang Koperasi Yasmin', judul_pencapaian = 'Pencapaian', judul_tujuan = 'Tujuan Utama',
    judul_program = 'Layanan Unggulan', judul_keunggulan = 'Keunggulan Koperasi Yasmin',
    judul_struktur = 'Struktur Organisasi', judul_pencapaian_penting = 'Pencapaian Penting',
    judul_visi = 'Visi Masa Depan',
    visi_masa_depan = 'Koperasi Yasmin bercita-cita menjadi lembaga ekonomi syariah terdepan yang memberdayakan perempuan muda Muslimah di PC Kota Tangerang. Dengan pendekatan yang inovatif dan inklusif, Koperasi Yasmin berkomitmen untuk terus mengembangkan program-program yang mendukung kemandirian ekonomi anggotanya, serta berkontribusi dalam membangun ekonomi umat yang tangguh dan berkelanjutan.',
    judul_kerjasama = 'Kerjasama Strategis', judul_kontak = 'Kontak',
    kutipan = 'Koperasi Yasmin berkomitmen untuk menjadi motor penggerak ekonomi perempuan muda Muslimah melalui layanan keuangan syariah, pelatihan kewirausahaan, dan pendampingan usaha yang berkelanjutan.'
WHERE id = (SELECT id FROM (SELECT id FROM mitra WHERE slug IS NULL AND LOWER(TRIM(nama)) = 'koperasi yasmin' ORDER BY id LIMIT 1) AS match_yasmin);

CREATE TABLE mitra_item (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  mitra_id INT UNSIGNED NOT NULL,
  jenis VARCHAR(40) NOT NULL,
  judul VARCHAR(255) NOT NULL DEFAULT '',
  isi LONGTEXT NULL,
  gambar VARCHAR(255) NULL,
  urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_mitra_item_mitra FOREIGN KEY (mitra_id) REFERENCES mitra(id) ON DELETE CASCADE,
  INDEX idx_mitra_item_urutan (mitra_id, jenis, urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO mitra (
  nama, slug, subjudul, urutan, aktif, deskripsi,
  tentang, judul_tentang, judul_pencapaian, judul_tujuan, judul_program,
  judul_keunggulan, judul_struktur, judul_pencapaian_penting, judul_visi,
  visi_masa_depan, judul_kerjasama, judul_kontak, kontak_pengantar, kutipan
)
SELECT
  seed.nama, seed.slug, seed.subjudul, seed.urutan, 1, seed.tentang,
  seed.tentang, seed.judul_tentang, 'Pencapaian', seed.judul_tujuan, seed.judul_program,
  seed.judul_keunggulan, 'Struktur Organisasi', 'Pencapaian Penting', 'Visi Masa Depan',
  seed.visi_masa_depan, 'Kerjasama Strategis', 'Kontak', seed.kontak_pengantar, seed.kutipan
FROM (
  SELECT
    'Ikatan Hafidzah Fatayat (IHF)' AS nama,
    'ihf' AS slug,
    'Wadah Penghafal Al-Qur''an Perempuan Muslimah di PC Kota Tangerang' AS subjudul,
    1 AS urutan,
    'Ikatan Hafidzah Fatayat (IHF) adalah lembaga di bawah naungan Fatayat NU PC Kota Tangerang yang berfungsi sebagai wadah bagi perempuan Muslimah penghafal Al-Qur''an. Lembaga ini bertujuan untuk membina, memberdayakan, dan mempererat silaturahmi para hafidzah agar dapat berkontribusi aktif dalam dakwah Islam, pendidikan, dan pemberdayaan masyarakat. IHF menjadi ruang bagi perempuan muda Muslimah untuk terus menjaga hafalan Al-Qur''an sekaligus mengembangkan potensi diri sesuai dengan nilai-nilai Islam Ahlussunnah wal Jama''ah.' AS tentang,
    'Tentang IHF' AS judul_tentang,
    'Tujuan Utama' AS judul_tujuan,
    'Program Unggulan' AS judul_program,
    'Keunggulan IHF PC Kota Tangerang' AS judul_keunggulan,
    NULL AS kontak_pengantar,
    'Ikatan Hafidzah Fatayat (IHF) PC Kota Tangerang berkomitmen untuk terus menjadi wadah pembinaan hafidzah perempuan Muslimah yang berdaya guna bagi agama, keluarga, dan masyarakat luas.' AS kutipan,
    'Ikatan Hafidzah Fatayat (IHF) PC Kota Tangerang bercita-cita menjadi lembaga terdepan dalam membina perempuan Muslimah penghafal Al-Qur''an yang tidak hanya istiqamah menjaga hafalan tetapi juga mampu berkontribusi aktif dalam pembangunan masyarakat melalui dakwah Islam yang damai dan inklusif.' AS visi_masa_depan
  UNION ALL
  SELECT
    'LKP3A Fatayat NU', 'lkp3a', 'Lembaga Konsultasi Pemberdayaan Perempuan dan Perlindungan Anak di PC Kota Tangerang',
    2,
    'LKP3A Fatayat NU PC Kota Tangerang adalah lembaga yang berkomitmen untuk memberikan pendampingan hukum dan psikologis bagi perempuan serta anak-anak korban kekerasan di wilayah PC Kota Tangerang. Sebagai bagian dari Fatayat NU, LKP3A menjadi garda terdepan dalam upaya perlindungan dan pemberdayaan perempuan serta anak melalui berbagai program unggulan.',
    'Tentang LKP3A', 'Tujuan Utama', 'Program Unggulan', 'Keunggulan LKP3A',
    'Untuk layanan konsultasi atau pelaporan kasus, silakan hubungi:',
    'LKP3A Fatayat NU PC Kota Tangerang berkomitmen untuk terus menjadi wadah yang aman dan terpercaya bagi perempuan dan anak-anak korban kekerasan di PC Kota Tangerang, sesuai dengan nilai-nilai Islam Ahlussunnah wal Jama''ah yang menjunjung tinggi kemanusiaan dan keadilan.',
    NULL
  UNION ALL
  SELECT
    'FORDAF Fatayat NU', 'fordaf', 'Forum Daiyah: Wadah Pengembangan Daiyah Perempuan Muslimah',
    3,
    'FORDAF (Forum Daiyah) Fatayat NU PC Kota Tangerang adalah lembaga di bawah naungan Fatayat NU yang berfungsi sebagai wadah pembinaan, pengembangan, dan pemberdayaan para daiyah perempuan. Forum ini bertujuan untuk mencetak daiyah yang tangguh, berwawasan kebangsaan, dan mampu menyampaikan dakwah Islam rahmatan lil ''alamin dengan pendekatan yang hikmah dan relevan. Selain menjadi ruang silaturahmi antar daiyah, FORDAF juga mempererat komunikasi antar pengurus dan kader dalam mendukung misi dakwah berbasis nilai-nilai Ahlussunnah wal Jama''ah.',
    'Tentang FORDAF', 'Tujuan Utama', 'Program Unggulan', 'Keunggulan FORDAF',
    NULL,
    'FORDAF Fatayat NU PC Kota Tangerang berkomitmen untuk terus mencetak daiyah perempuan Muslimah yang tangguh, berwawasan kebangsaan, dan mampu menyampaikan dakwah Islam rahmatan lil ''alamin dengan pendekatan yang hikmah dan relevan dengan tantangan zaman.',
    'FORDAF Fatayat NU PC Kota Tangerang bercita-cita menjadi lembaga terdepan dalam mencetak daiyah perempuan Muslimah yang progresif, inklusif, dan berdampak luas bagi masyarakat. Dengan program-program inovatif serta pendekatan dakwah berbasis teknologi modern, FORDAF berkomitmen untuk terus menyebarkan Islam moderat yang membawa rahmat bagi seluruh alam.'
  UNION ALL
  SELECT
    'Koperasi Yasmin', 'koperasi-yasmin', 'Lembaga Ekonomi Pemberdayaan Perempuan Muslimah di PC Kota Tangerang',
    4,
    'Koperasi Yasmin adalah lembaga ekonomi di bawah naungan Fatayat NU PC Kota Tangerang yang berfokus pada pemberdayaan ekonomi perempuan Muslimah. Didirikan dengan semangat gotong royong dan kemandirian, Koperasi Yasmin menyediakan layanan keuangan mikro, pelatihan kewirausahaan, dan pendampingan usaha bagi anggotanya. Nama ''Yasmin'' diambil dari nama bunga melati dalam bahasa Arab yang melambangkan kesucian dan keharuman, mencerminkan harapan agar koperasi ini dapat memberikan manfaat yang menyebar luas bagi masyarakat, khususnya perempuan muda Muslimah di PC Kota Tangerang.',
    'Tentang Koperasi Yasmin', 'Tujuan Utama', 'Layanan Unggulan', 'Keunggulan Koperasi Yasmin',
    NULL,
    'Koperasi Yasmin berkomitmen untuk menjadi motor penggerak ekonomi perempuan muda Muslimah melalui layanan keuangan syariah, pelatihan kewirausahaan, dan pendampingan usaha yang berkelanjutan.',
    'Koperasi Yasmin bercita-cita menjadi lembaga ekonomi syariah terdepan yang memberdayakan perempuan muda Muslimah di PC Kota Tangerang. Dengan pendekatan yang inovatif dan inklusif, Koperasi Yasmin berkomitmen untuk terus mengembangkan program-program yang mendukung kemandirian ekonomi anggotanya, serta berkontribusi dalam membangun ekonomi umat yang tangguh dan berkelanjutan.'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM mitra existing WHERE existing.slug = seed.slug);

INSERT INTO mitra_item (mitra_id, jenis, judul, isi, urutan)
SELECT p.id, seed.jenis, seed.judul, seed.isi, seed.urutan
FROM (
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
  UNION ALL SELECT 'fordaf', 'pencapaian', 'Daiyah terlatih', '', 1
  UNION ALL SELECT 'fordaf', 'pencapaian', 'Sesi edukasi', '', 2
  UNION ALL SELECT 'fordaf', 'pencapaian', 'Daiyah digital', '', 3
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
  UNION ALL SELECT 'koperasi-yasmin', 'pencapaian', 'Anggota aktif', '', 1
  UNION ALL SELECT 'koperasi-yasmin', 'pencapaian', 'UMKM binaan', '', 2
  UNION ALL SELECT 'koperasi-yasmin', 'pencapaian', 'Perputaran dana', '', 3
) AS seed
JOIN mitra p ON p.slug = seed.slug
WHERE NOT EXISTS (
  SELECT 1 FROM mitra_item existing
  WHERE existing.mitra_id = p.id AND existing.jenis = seed.jenis AND existing.urutan = seed.urutan
);

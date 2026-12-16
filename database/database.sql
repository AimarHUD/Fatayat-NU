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
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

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

CREATE TABLE IF NOT EXISTS agenda (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(180) NOT NULL,
  deskripsi TEXT,
  lokasi VARCHAR(180),
  tanggal_mulai DATETIME NOT NULL,
  status ENUM('draft','publikasi') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_agenda_status_tanggal (status, tanggal_mulai)
) ENGINE=InnoDB;

INSERT IGNORE INTO pengaturan_website (setting_key, setting_value) VALUES
('public_url', ''),
('logo_path', ''),
('tiktok', ''),
('ketua_nama', 'TODO: isi nama ketua PC'),
('ketua_periode', 'TODO: isi periode kepengurusan'),
('ketua_foto', ''),
('statistik_pac', ''),
('statistik_ranting', ''),
('statistik_anggota', ''),
('statistik_kegiatan', '');

UPDATE pengaturan_website SET setting_value = '' WHERE setting_key = 'alamat' AND setting_value = 'Alamat sekretariat dapat diperbarui melalui dashboard';
UPDATE pengaturan_website SET setting_value = '' WHERE setting_key = 'email' AND setting_value = 'pcfatayattangerang@example.com';
UPDATE pengaturan_website SET setting_value = '' WHERE setting_key = 'whatsapp' AND setting_value = '6280000000000';
UPDATE pengaturan_website SET setting_value = '' WHERE setting_key = 'instagram' AND setting_value = 'https://instagram.com/';
UPDATE pengaturan_website SET setting_value = 'TODO: isi nama ketua PC' WHERE setting_key = 'ketua_nama' AND setting_value = 'Nama Ketua PC';
UPDATE pengaturan_website SET setting_value = 'Assalamu''alaikum Warahmatullahi Wabarakatuh.

Selamat datang di website resmi Fatayat NU PC Kabupaten Tangerang. Website ini menjadi ruang informasi dan silaturahmi bagi kader serta masyarakat.

Dengan semangat perempuan muda berdaya, kami berikhtiar menguatkan pengkaderan, pendidikan, kepedulian sosial, dan kemandirian perempuan. Draf sambutan ini perlu ditinjau dan disahkan oleh ketua.

Mari berkolaborasi untuk menghadirkan manfaat bagi umat dan bangsa. Wassalamu''alaikum Warahmatullahi Wabarakatuh.'
WHERE setting_key = 'ketua_sambutan'
  AND setting_value = 'Selamat datang di website resmi Fatayat NU PC Kabupaten Tangerang. Mari bersama menghadirkan perempuan muda yang berdaya, berwawasan, dan bermanfaat bagi masyarakat.';

UPDATE berita SET status = 'draft' WHERE slug = 'fatayat-nu-melaksanakan-penguatan-kader' AND judul = 'Fatayat NU Kabupaten Tangerang Melaksanakan Penguatan Kader';
UPDATE berita SET status = 'draft' WHERE slug = 'gerakan-pemberdayaan-ekonomi-perempuan' AND judul = 'Gerakan Pemberdayaan Ekonomi Perempuan';
UPDATE berita SET status = 'draft' WHERE slug = 'pengumuman-kegiatan-organisasi' AND judul = 'Pengumuman Kegiatan Organisasi';

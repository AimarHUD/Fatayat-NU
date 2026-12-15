UPDATE pengaturan_website
SET setting_value = 'FATAYAT NU PC KOTA TANGERANG'
WHERE setting_key = 'nama_organisasi'
  AND setting_value = 'FATAYAT NU PC KABUPATEN TANGERANG';

UPDATE pengaturan_website
SET setting_value = 'Jln.Mayjen Sutoyo, Lapangan Ahmad Yani Kelurahan Sukarasa Kota Tangerang'
WHERE setting_key = 'alamat'
  AND setting_value IN ('', 'TODO: alamat sekretariat', 'Alamat sekretariat dapat diperbarui melalui dashboard');

UPDATE pengaturan_website
SET setting_value = 'fatayatnukotangerang@gmail.com'
WHERE setting_key = 'email'
  AND setting_value IN ('', 'TODO: email resmi', 'pcfatayattangerang@example.com');

UPDATE pengaturan_website
SET setting_value = 'Ketua PC Fatayat NU Kota Tangerang'
WHERE setting_key = 'ketua_jabatan'
  AND setting_value = 'Ketua PC Fatayat NU Kabupaten Tangerang';

UPDATE pengaturan_website
SET setting_value = REPLACE(setting_value, 'PC Kabupaten Tangerang', 'PC Kota Tangerang')
WHERE setting_key = 'ketua_sambutan'
  AND setting_value LIKE '%Draf sambutan ini perlu ditinjau%';

UPDATE pengaturan_website
SET setting_value = 'Fatayat Nahdlatul Ulama PC Kota Tangerang berkomitmen melayani, memberdayakan, dan mendampingi perempuan muda melalui pengkaderan, pendidikan, sosial, ekonomi, dan kemitraan.'
WHERE setting_key = 'tentang_singkat'
  AND setting_value = 'Fatayat Nahdlatul Ulama PC Kabupaten Tangerang berkomitmen melayani, memberdayakan, dan mendampingi perempuan muda melalui pengkaderan, pendidikan, sosial, ekonomi, dan kemitraan.';

UPDATE berita
SET judul = 'Fatayat NU Kota Tangerang Melaksanakan Penguatan Kader',
    slug = 'fatayat-nu-kota-tangerang-melaksanakan-penguatan-kader'
WHERE slug = 'fatayat-nu-melaksanakan-penguatan-kader'
  AND judul = 'Fatayat NU Kabupaten Tangerang Melaksanakan Penguatan Kader'
  AND status = 'draft';

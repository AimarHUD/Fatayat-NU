UPDATE pengaturan_website
SET setting_value = 'Frida Amarilis, S.H.I'
WHERE setting_key = 'ketua_nama'
  AND setting_value IN ('TODO: isi nama ketua PC', 'Nama Ketua PC');

UPDATE pengaturan_website
SET setting_value = 'assets/images/ketua-frida-amarilis.png'
WHERE setting_key = 'ketua_foto'
  AND setting_value = '';

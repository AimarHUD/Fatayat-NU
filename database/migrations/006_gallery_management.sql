-- Import this file once in phpMyAdmin to add the Raker II and PKM photos to Admin -> Galeri.
DROP TEMPORARY TABLE IF EXISTS migration_006_gallery;
CREATE TEMPORARY TABLE migration_006_gallery (
  judul VARCHAR(180) NOT NULL,
  keterangan TEXT NOT NULL,
  foto VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO migration_006_gallery (judul, keterangan, foto) VALUES
('Suasana kegiatan Raker II PC Fatayat NU Kota Tangerang.', 'Dokumentasi Raker II PC Fatayat NU Kota Tangerang.', 'assets/images/raker-kota-tangerang/raker-01-forum.webp'),
('Momen kebersamaan peserta Raker II PC Fatayat NU Kota Tangerang.', 'Dokumentasi Raker II PC Fatayat NU Kota Tangerang.', 'assets/images/raker-kota-tangerang/raker-02-penyerahan.webp'),
('Foto bersama peserta Raker II PC Fatayat NU Kota Tangerang.', 'Dokumentasi Raker II PC Fatayat NU Kota Tangerang.', 'assets/images/raker-kota-tangerang/raker-03-foto-bersama.webp'),
('Kebersamaan peserta Raker II PC Fatayat NU Kota Tangerang.', 'Dokumentasi Raker II PC Fatayat NU Kota Tangerang.', 'assets/images/raker-kota-tangerang/raker-04-kebersamaan.webp'),
('Sesi interaksi peserta dalam Raker II PC Fatayat NU Kota Tangerang.', 'Dokumentasi Raker II PC Fatayat NU Kota Tangerang.', 'assets/images/raker-kota-tangerang/raker-05-apresiasi.webp'),
('Rangkaian kegiatan Raker II PC Fatayat NU Kota Tangerang.', 'Dokumentasi Raker II PC Fatayat NU Kota Tangerang.', 'assets/images/raker-kota-tangerang/raker-06-penyerahan.webp'),
('Dokumentasi kegiatan PKM di Kecamatan Ciledug.', 'Dokumentasi PKM Kecamatan Ciledug; tanggal kegiatan belum terkonfirmasi.', 'assets/images/pkm-ciledug/pkm-01-kegiatan.webp'),
('Momen komitmen bersama dalam kegiatan PKM di Kecamatan Ciledug.', 'Dokumentasi PKM Kecamatan Ciledug; tanggal kegiatan belum terkonfirmasi.', 'assets/images/pkm-ciledug/pkm-02-komitmen.webp'),
('Sambutan pada dokumentasi kegiatan PKM di Kecamatan Ciledug.', 'Dokumentasi PKM Kecamatan Ciledug; tanggal kegiatan belum terkonfirmasi.', 'assets/images/pkm-ciledug/pkm-03-sambutan.webp');

INSERT INTO galeri (judul, keterangan, foto)
SELECT seed.judul, seed.keterangan, seed.foto
FROM migration_006_gallery AS seed
WHERE NOT EXISTS (
  SELECT 1
  FROM galeri AS existing
  WHERE existing.foto = seed.foto
);

DROP TEMPORARY TABLE migration_006_gallery;

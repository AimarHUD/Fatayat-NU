ALTER TABLE agenda
  ADD COLUMN location_type ENUM('online','offline') NOT NULL DEFAULT 'offline' AFTER lokasi,
  ADD COLUMN zoom_link VARCHAR(500) NULL,
  ADD COLUMN zoom_meeting_id VARCHAR(100) NULL,
  ADD COLUMN zoom_passcode VARCHAR(100) NULL,
  ADD COLUMN venue_name VARCHAR(180) NULL,
  ADD COLUMN address TEXT NULL,
  ADD COLUMN poster VARCHAR(255) NULL,
  ADD COLUMN kategori ENUM('Ekonomi','Keagamaan','Sosial','Pendidikan','Kesehatan','Lainnya') NOT NULL DEFAULT 'Lainnya',
  ADD COLUMN tanggal DATE NULL,
  ADD COLUMN jam_mulai TIME NULL,
  ADD COLUMN jam_selesai TIME NULL,
  ADD COLUMN registration_url VARCHAR(1000) NULL;

UPDATE agenda
SET venue_name = lokasi,
    tanggal = DATE(tanggal_mulai),
    jam_mulai = TIME(tanggal_mulai);

ALTER TABLE agenda
  DROP INDEX idx_agenda_status_tanggal,
  MODIFY COLUMN tanggal DATE NOT NULL,
  MODIFY COLUMN jam_mulai TIME NOT NULL,
  DROP COLUMN lokasi,
  DROP COLUMN tanggal_mulai,
  DROP COLUMN status,
  ADD INDEX idx_agenda_tanggal_mulai (tanggal, jam_mulai);

CREATE TABLE agenda_tokoh (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  agenda_id INT UNSIGNED NOT NULL,
  nama VARCHAR(180) NOT NULL,
  jabatan VARCHAR(180) NULL,
  foto VARCHAR(255) NULL,
  urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_agenda_tokoh_agenda FOREIGN KEY (agenda_id) REFERENCES agenda(id) ON DELETE CASCADE,
  INDEX idx_agenda_tokoh_agenda_urutan (agenda_id, urutan)
) ENGINE=InnoDB;

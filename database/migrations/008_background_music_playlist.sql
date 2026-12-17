CREATE TABLE IF NOT EXISTS musik_latar (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(180) NOT NULL,
  file_path VARCHAR(255) NOT NULL UNIQUE,
  urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_musik_latar_urutan (urutan, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO musik_latar (judul, file_path, urutan)
SELECT
  COALESCE(NULLIF((SELECT setting_value FROM pengaturan_website WHERE setting_key = 'bgm_title' LIMIT 1), ''), 'Mars Fatayat NU'),
  setting_value,
  0
FROM pengaturan_website
WHERE setting_key = 'bgm_path'
  AND setting_value IS NOT NULL
  AND setting_value <> ''
  AND NOT EXISTS (SELECT 1 FROM musik_latar)
LIMIT 1;

INSERT INTO musik_latar (judul, file_path, urutan)
SELECT 'Mars Fatayat NU', 'uploads/music/a31d801d81ad78846df9a598.mp4', 0
WHERE NOT EXISTS (SELECT 1 FROM musik_latar);

-- Jalankan pada database SMA St. Maximilianus Kolbe setelah menu Data Akademik tersedia.
CREATE TABLE IF NOT EXISTS kalender_akademik (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kegiatan VARCHAR(255) NOT NULL,
  tanggal_mulai DATE NOT NULL,
  tanggal_selesai DATE NOT NULL,
  keterangan TEXT,
  id_user INT,
  FOREIGN KEY (id_user) REFERENCES users (id_user) ON UPDATE CASCADE ON DELETE SET NULL
) DEFAULT CHARSET=utf8mb4;

START TRANSACTION;

INSERT INTO user_sub_menu (id_menu, id_active, title, url)
SELECT menu.id_menu, 1, 'Kalender Akademik', 'data-akademik/kalender-akademik'
FROM user_menu AS menu
WHERE menu.menu = 'Data Akademik'
  AND NOT EXISTS (
    SELECT 1 FROM user_sub_menu WHERE url = 'data-akademik/kalender-akademik'
  )
ORDER BY menu.id_menu
LIMIT 1;

INSERT INTO permissions (id_role, id_sub_menu, `view`, `create`, `edit`, `delete`)
SELECT ur.id_role, submenu.id_sub_menu, 1, 1, 1, 1
FROM user_role AS ur
JOIN user_sub_menu AS submenu ON submenu.url = 'data-akademik/kalender-akademik'
WHERE (ur.id_role = 1 OR LOWER(ur.role) = 'administrator')
  AND NOT EXISTS (
    SELECT 1 FROM permissions AS existing
    WHERE existing.id_role = ur.id_role AND existing.id_sub_menu = submenu.id_sub_menu
  );

COMMIT;

CREATE TABLE IF NOT EXISTS jadwal_mengajar (
  id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
  id_guru INT NOT NULL,
  hari TINYINT UNSIGNED NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  kelas VARCHAR(80) NOT NULL,
  mata_pelajaran VARCHAR(100) NOT NULL,
  CHECK (hari BETWEEN 1 AND 7),
  CHECK (jam_mulai >= '00:00:00' AND jam_selesai < '24:00:00' AND jam_selesai > jam_mulai),
  INDEX jadwal_guru_mingguan (id_guru, hari, jam_mulai),
  FOREIGN KEY (id_guru) REFERENCES data_guru (id_guru) ON UPDATE CASCADE ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4;

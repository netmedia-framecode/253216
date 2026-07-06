-- Active: 1734576880718@@127.0.0.1@3306@sma_st_maximilianus_kolbe
CREATE TABLE
  utilities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    logo VARCHAR(50),
    name_web VARCHAR(75),
    keyword TEXT,
    description TEXT,
    author VARCHAR(50)
  );

CREATE TABLE
  auth (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(50),
    bg VARCHAR(35),
    model INT DEFAULT 2
  );

CREATE TABLE
  user_role (
    id_role INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(35)
  );

INSERT INTO
  user_role (role)
VALUES
  ('Administrator'),
  ('Owner'),
  ('Member');

CREATE TABLE
  user_status (
    id_status INT AUTO_INCREMENT PRIMARY KEY,
    status VARCHAR(35)
  );

INSERT INTO
  user_status (status)
VALUES
  ('Active'),
  ('No Active');

CREATE TABLE
  users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    id_role INT,
    id_active INT,
    en_user VARCHAR(75),
    token CHAR(6),
    name VARCHAR(100),
    image VARCHAR(100),
    email VARCHAR(75),
    password VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_role) REFERENCES user_role (id_role) ON UPDATE NO ACTION ON DELETE NO ACTION,
    FOREIGN KEY (id_active) REFERENCES user_status (id_active) ON UPDATE NO ACTION ON DELETE NO ACTION
  );

CREATE TABLE
  user_menu (
    id_menu INT AUTO_INCREMENT PRIMARY KEY,
    icon VARCHAR(50),
    menu VARCHAR(50)
  );

CREATE TABLE
  user_sub_menu (
    id_sub_menu INT AUTO_INCREMENT PRIMARY KEY,
    id_menu INT,
    id_active INT,
    title VARCHAR(50),
    url VARCHAR(50),
    FOREIGN KEY (id_menu) REFERENCES user_menu (id_menu) ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (id_active) REFERENCES user_status (id_active) ON UPDATE NO ACTION ON DELETE NO ACTION
  );

CREATE TABLE
  permissions (
    id_permission INT AUTO_INCREMENT PRIMARY KEY,
    id_role INT NOT NULL,
    id_menu INT NULL,
    id_sub_menu INT NULL,
    `view` TINYINT (1) DEFAULT 0,
    `create` TINYINT (1) DEFAULT 0,
    `edit` TINYINT (1) DEFAULT 0,
    `delete` TINYINT (1) DEFAULT 0,
    FOREIGN KEY (id_role) REFERENCES user_role (id_role) ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (id_menu) REFERENCES user_menu (id_menu) ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (id_sub_menu) REFERENCES user_sub_menu (id_sub_menu) ON UPDATE CASCADE ON DELETE CASCADE
  );

-- Tabel Master
CREATE TABLE
  data_guru (
    id_guru INT AUTO_INCREMENT PRIMARY KEY,
    nama_guru VARCHAR(100),
    nip VARCHAR(20),
    foto VARCHAR(100),
    mata_pelajaran VARCHAR(100)
  );

CREATE TABLE
  informasi_pendaftaran (
    id_info_ppdb INT AUTO_INCREMENT PRIMARY KEY,
    syarat_daftar TEXT,
    tahun_ajaran VARCHAR(10),
    status_buka ENUM ('Buka', 'Tutup') DEFAULT 'Tutup'
  );

CREATE TABLE
  kategori_dokumen (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50),
    deskripsi_kategori TEXT,
    tgl_buat DATETIME DEFAULT CURRENT_TIMESTAMP
  );

-- Tabel dengan Relasi
CREATE TABLE
  berita (
    id_berita INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    judul_berita VARCHAR(150),
    isi_berita TEXT,
    foto_cover VARCHAR(100),
    tanggal_rilis DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users (id_user) ON UPDATE CASCADE ON DELETE SET NULL
  );

CREATE TABLE
  pengumuman (
    id_pengumuman INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    judul VARCHAR(150),
    isi_pengumuman TEXT,
    file_lampiran VARCHAR(100),
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users (id_user) ON UPDATE CASCADE ON DELETE SET NULL
  );

CREATE TABLE
  galeri (
    id_galeri INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    judul_foto VARCHAR(100),
    file_foto VARCHAR(100),
    FOREIGN KEY (id_user) REFERENCES users (id_user) ON UPDATE CASCADE ON DELETE SET NULL
  );

CREATE TABLE
  video_promosi (
    id_video INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    judul_video VARCHAR(150),
    link_video VARCHAR(255),
    status_publikasi ENUM ('Draft', 'Published') DEFAULT 'Draft',
    FOREIGN KEY (id_user) REFERENCES users (id_user) ON UPDATE CASCADE ON DELETE SET NULL
  );

CREATE TABLE
  struktur_organisasi (
    id_struktur INT AUTO_INCREMENT PRIMARY KEY,
    id_guru INT,
    jabatan VARCHAR(50),
    urutan INT,
    FOREIGN KEY (id_guru) REFERENCES data_guru (id_guru) ON UPDATE CASCADE ON DELETE CASCADE
  );

CREATE TABLE
  ekstrakurikuler (
    id_ekstrakurikuler INT AUTO_INCREMENT PRIMARY KEY,
    id_guru INT,
    nama_ekstrakurikuler VARCHAR(100),
    deskripsi TEXT,
    foto VARCHAR(100),
    jadwal VARCHAR(50),
    FOREIGN KEY (id_guru) REFERENCES data_guru (id_guru) ON UPDATE CASCADE ON DELETE SET NULL
  );

CREATE TABLE
  jadwal_ppdb (
    id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
    id_info_ppdb INT,
    nama_kegiatan VARCHAR(100),
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    FOREIGN KEY (id_info_ppdb) REFERENCES informasi_pendaftaran (id_info_ppdb) ON UPDATE CASCADE ON DELETE CASCADE
  );

CREATE TABLE
  alur_ppdb (
    id_alur INT AUTO_INCREMENT PRIMARY KEY,
    id_info_ppdb INT,
    langkah VARCHAR(100),
    deskripsi TEXT,
    urutan INT,
    FOREIGN KEY (id_info_ppdb) REFERENCES informasi_pendaftaran (id_info_ppdb) ON UPDATE CASCADE ON DELETE CASCADE
  );

CREATE TABLE
  dokumen_akademik (
    id_dokumen INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT,
    judul_dokumen VARCHAR(150),
    slug_dokumen VARCHAR(150),
    deskripsi TEXT,
    nama_file VARCHAR(100),
    tipe_file VARCHAR(20),
    ukuran_file VARCHAR(20),
    visibilitas ENUM ('Public', 'Private') DEFAULT 'Public',
    status_publikasi ENUM ('Draft', 'Published') DEFAULT 'Published',
    diunggah_oleh VARCHAR(50),
    total_unduhan INT DEFAULT 0,
    tgl_buat DATETIME DEFAULT CURRENT_TIMESTAMP,
    tgl_ubah DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori_dokumen (id_kategori) ON UPDATE CASCADE ON DELETE CASCADE
  );

-- Tabel Konten Lainnya
CREATE TABLE
  kontak (
    id_kontak INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(75),
    subjek VARCHAR(100),
    isi_pesan TEXT,
    tanggal_kirim DATETIME DEFAULT CURRENT_TIMESTAMP
  );

CREATE TABLE
  informasi_akademik (
    id_akademik INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100),
    deskripsi TEXT
  );

CREATE TABLE
  fasilitas (
    id_fasilitas INT AUTO_INCREMENT PRIMARY KEY,
    nama_fasilitas VARCHAR(100),
    deskripsi TEXT,
    foto VARCHAR(100)
  );

CREATE TABLE
  visi_misi (
    id_visi_misi INT AUTO_INCREMENT PRIMARY KEY,
    teks_visi TEXT,
    teks_misi TEXT
  );

CREATE TABLE
  sejarah (
    id_sejarah INT AUTO_INCREMENT PRIMARY KEY,
    konten_sejarah TEXT,
    foto VARCHAR(100)
  );

CREATE TABLE
  prestasi (
    id_prestasi INT AUTO_INCREMENT PRIMARY KEY,
    nama_prestasi VARCHAR(100),
    nama_siswa VARCHAR(100),
    tahun YEAR,
    tingkat VARCHAR(50),
    foto VARCHAR(100)
  );
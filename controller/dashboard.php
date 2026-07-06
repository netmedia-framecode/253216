<?php

require_once("../config/Base.php");
require_once("../config/Auth.php");
require_once("../config/Alert.php");

function dashboard_count($conn, $table)
{
  $query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $table");
  $data = mysqli_fetch_assoc($query);
  return (int) $data["total"];
}

function dashboard_fetch_all($query)
{
  $rows = [];
  if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
      $rows[] = $row;
    }
  }
  return $rows;
}

$dashboard_counts = [
  "users" => dashboard_count($conn, "users"),
  "sejarah" => dashboard_count($conn, "sejarah"),
  "visi_misi" => dashboard_count($conn, "visi_misi"),
  "struktur_organisasi" => dashboard_count($conn, "struktur_organisasi"),
  "fasilitas" => dashboard_count($conn, "fasilitas"),
  "data_guru" => dashboard_count($conn, "data_guru"),
  "informasi_akademik" => dashboard_count($conn, "informasi_akademik"),
  "ekstrakurikuler" => dashboard_count($conn, "ekstrakurikuler"),
  "prestasi" => dashboard_count($conn, "prestasi"),
  "dokumen_akademik" => dashboard_count($conn, "dokumen_akademik"),
  "berita" => dashboard_count($conn, "berita"),
  "pengumuman" => dashboard_count($conn, "pengumuman"),
  "galeri" => dashboard_count($conn, "galeri"),
  "video_promosi" => dashboard_count($conn, "video_promosi"),
  "informasi_pendaftaran" => dashboard_count($conn, "informasi_pendaftaran"),
  "jadwal_ppdb" => dashboard_count($conn, "jadwal_ppdb"),
  "alur_ppdb" => dashboard_count($conn, "alur_ppdb"),
  "kontak" => dashboard_count($conn, "kontak"),
];

$dashboard_groups = [
  "Profil Sekolah" => $dashboard_counts["sejarah"] + $dashboard_counts["visi_misi"] + $dashboard_counts["struktur_organisasi"] + $dashboard_counts["fasilitas"],
  "Data Akademik" => $dashboard_counts["data_guru"] + $dashboard_counts["informasi_akademik"] + $dashboard_counts["ekstrakurikuler"] + $dashboard_counts["prestasi"] + $dashboard_counts["dokumen_akademik"],
  "Media Publikasi" => $dashboard_counts["berita"] + $dashboard_counts["pengumuman"] + $dashboard_counts["galeri"] + $dashboard_counts["video_promosi"],
  "PPDB" => $dashboard_counts["informasi_pendaftaran"] + $dashboard_counts["jadwal_ppdb"] + $dashboard_counts["alur_ppdb"],
  "Pesan" => $dashboard_counts["kontak"],
];

$ppdb_status = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 
  SUM(status_buka='Buka') AS buka,
  SUM(status_buka='Tutup') AS tutup
  FROM informasi_pendaftaran"));
$video_status = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 
  SUM(status_publikasi='Published') AS published,
  SUM(status_publikasi='Draft') AS draft
  FROM video_promosi"));
$dokumen_status = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 
  SUM(status_publikasi='Published') AS published,
  SUM(status_publikasi='Draft') AS draft
  FROM dokumen_akademik"));

$dashboard_status = [
  "ppdb_buka" => (int) ($ppdb_status["buka"] ?? 0),
  "ppdb_tutup" => (int) ($ppdb_status["tutup"] ?? 0),
  "video_published" => (int) ($video_status["published"] ?? 0),
  "video_draft" => (int) ($video_status["draft"] ?? 0),
  "dokumen_published" => (int) ($dokumen_status["published"] ?? 0),
  "dokumen_draft" => (int) ($dokumen_status["draft"] ?? 0),
];

$latest_messages = dashboard_fetch_all(mysqli_query($conn, "SELECT * FROM kontak ORDER BY tanggal_kirim DESC, id_kontak DESC LIMIT 5"));
$latest_news = dashboard_fetch_all(mysqli_query($conn, "SELECT berita.*, users.name FROM berita LEFT JOIN users ON berita.id_user=users.id_user ORDER BY tanggal_rilis DESC, id_berita DESC LIMIT 5"));
$latest_ppdb_schedule = dashboard_fetch_all(mysqli_query($conn, "SELECT jadwal_ppdb.*, informasi_pendaftaran.tahun_ajaran FROM jadwal_ppdb LEFT JOIN informasi_pendaftaran ON jadwal_ppdb.id_info_ppdb=informasi_pendaftaran.id_info_ppdb ORDER BY tanggal_mulai ASC, id_jadwal ASC LIMIT 5"));

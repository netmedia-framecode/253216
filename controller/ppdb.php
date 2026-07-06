<?php
  
          require_once("../../config/Base.php");
          require_once("../../config/Auth.php");
          require_once("../../config/Alert.php");
          require_once("../../views/ppdb/redirect.php");

$select_informasi_pendaftaran = "SELECT * FROM informasi_pendaftaran ORDER BY id_info_ppdb DESC";
$views_informasi_pendaftaran = mysqli_query($conn, $select_informasi_pendaftaran);
$select_jadwal_ppdb = "SELECT jadwal_ppdb.*, informasi_pendaftaran.tahun_ajaran, informasi_pendaftaran.status_buka
  FROM jadwal_ppdb
  LEFT JOIN informasi_pendaftaran ON jadwal_ppdb.id_info_ppdb=informasi_pendaftaran.id_info_ppdb
  ORDER BY jadwal_ppdb.tanggal_mulai ASC, jadwal_ppdb.id_jadwal ASC";
$views_jadwal_ppdb = mysqli_query($conn, $select_jadwal_ppdb);
$select_alur_ppdb = "SELECT alur_ppdb.*, informasi_pendaftaran.tahun_ajaran, informasi_pendaftaran.status_buka
  FROM alur_ppdb
  LEFT JOIN informasi_pendaftaran ON alur_ppdb.id_info_ppdb=informasi_pendaftaran.id_info_ppdb
  ORDER BY alur_ppdb.urutan ASC, alur_ppdb.id_alur ASC";
$views_alur_ppdb = mysqli_query($conn, $select_alur_ppdb);

if (isset($_POST["add_informasi_pendaftaran"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (informasi_pendaftaran($conn, $validated_post, $action = "insert") > 0) {
    $message = "Informasi pendaftaran berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: informasi-pendaftaran");
    exit();
  }
}

if (isset($_POST["edit_informasi_pendaftaran"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (informasi_pendaftaran($conn, $validated_post, $action = "update") > 0) {
    $message = "Informasi pendaftaran berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: informasi-pendaftaran");
    exit();
  }
}

if (isset($_POST["delete_informasi_pendaftaran"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (informasi_pendaftaran($conn, $validated_post, $action = "delete") > 0) {
    $message = "Informasi pendaftaran berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: informasi-pendaftaran");
    exit();
  }
}

if (isset($_POST["add_jadwal_ppdb"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (jadwal_ppdb($conn, $validated_post, $action = "insert") > 0) {
    $message = "Jadwal PPDB berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: jadwal-ppdb");
    exit();
  }
}

if (isset($_POST["edit_jadwal_ppdb"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (jadwal_ppdb($conn, $validated_post, $action = "update") > 0) {
    $message = "Jadwal PPDB berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: jadwal-ppdb");
    exit();
  }
}

if (isset($_POST["delete_jadwal_ppdb"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (jadwal_ppdb($conn, $validated_post, $action = "delete") > 0) {
    $message = "Jadwal PPDB berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: jadwal-ppdb");
    exit();
  }
}

if (isset($_POST["add_alur_ppdb"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (alur_ppdb($conn, $validated_post, $action = "insert") > 0) {
    $message = "Alur PPDB berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: alur-ppdb");
    exit();
  }
}

if (isset($_POST["edit_alur_ppdb"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (alur_ppdb($conn, $validated_post, $action = "update") > 0) {
    $message = "Alur PPDB berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: alur-ppdb");
    exit();
  }
}

if (isset($_POST["delete_alur_ppdb"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (alur_ppdb($conn, $validated_post, $action = "delete") > 0) {
    $message = "Alur PPDB berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: alur-ppdb");
    exit();
  }
}

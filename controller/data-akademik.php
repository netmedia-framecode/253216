<?php

require_once("../../config/Base.php");
require_once("../../config/Auth.php");
require_once("../../config/Alert.php");
require_once("../../views/data-akademik/redirect.php");

$select_data_guru = "SELECT * FROM data_guru ORDER BY nama_guru ASC";
$views_data_guru = mysqli_query($conn, $select_data_guru);
$select_informasi_akademik = "SELECT * FROM informasi_akademik ORDER BY id_akademik DESC";
$views_informasi_akademik = mysqli_query($conn, $select_informasi_akademik);
$select_ekstrakurikuler = "SELECT ekstrakurikuler.*, data_guru.nama_guru
  FROM ekstrakurikuler
  LEFT JOIN data_guru ON ekstrakurikuler.id_guru=data_guru.id_guru
  ORDER BY ekstrakurikuler.id_ekstrakurikuler DESC";
$views_ekstrakurikuler = mysqli_query($conn, $select_ekstrakurikuler);
$select_prestasi_siswa = "SELECT * FROM prestasi ORDER BY tahun DESC, id_prestasi DESC";
$views_prestasi_siswa = mysqli_query($conn, $select_prestasi_siswa);
$select_kategori_dokumen = "SELECT * FROM kategori_dokumen ORDER BY nama_kategori ASC";
$views_kategori_dokumen = mysqli_query($conn, $select_kategori_dokumen);
$select_dokumen_akademik = "SELECT dokumen_akademik.*, kategori_dokumen.nama_kategori
  FROM dokumen_akademik
  LEFT JOIN kategori_dokumen ON dokumen_akademik.id_kategori=kategori_dokumen.id_kategori
  ORDER BY dokumen_akademik.tgl_buat DESC, dokumen_akademik.id_dokumen DESC";
$views_dokumen_akademik = mysqli_query($conn, $select_dokumen_akademik);

if (isset($_POST["add_data_guru"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (data_guru($conn, $validated_post, $action = "insert") > 0) {
    $message = "Data guru berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: data-guru");
    exit();
  }
}

if (isset($_POST["edit_data_guru"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (data_guru($conn, $validated_post, $action = "update") > 0) {
    $message = "Data guru berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: data-guru");
    exit();
  }
}

if (isset($_POST["delete_data_guru"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (data_guru($conn, $validated_post, $action = "delete") > 0) {
    $message = "Data guru berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: data-guru");
    exit();
  }
}

if (isset($_POST["add_informasi_akademik"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (informasi_akademik($conn, $validated_post, $action = "insert") > 0) {
    $message = "Informasi akademik berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: informasi-akademik");
    exit();
  }
}

if (isset($_POST["edit_informasi_akademik"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (informasi_akademik($conn, $validated_post, $action = "update") > 0) {
    $message = "Informasi akademik berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: informasi-akademik");
    exit();
  }
}

if (isset($_POST["delete_informasi_akademik"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (informasi_akademik($conn, $validated_post, $action = "delete") > 0) {
    $message = "Informasi akademik berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: informasi-akademik");
    exit();
  }
}

if (isset($_POST["add_ekstrakurikuler"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (ekstrakurikuler($conn, $validated_post, $action = "insert") > 0) {
    $message = "Data ekstrakurikuler berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: ekstrakurikuler");
    exit();
  }
}

if (isset($_POST["edit_ekstrakurikuler"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (ekstrakurikuler($conn, $validated_post, $action = "update") > 0) {
    $message = "Data ekstrakurikuler berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: ekstrakurikuler");
    exit();
  }
}

if (isset($_POST["delete_ekstrakurikuler"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (ekstrakurikuler($conn, $validated_post, $action = "delete") > 0) {
    $message = "Data ekstrakurikuler berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: ekstrakurikuler");
    exit();
  }
}

if (isset($_POST["add_prestasi_siswa"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (prestasi_siswa($conn, $validated_post, $action = "insert") > 0) {
    $message = "Data prestasi siswa berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: prestasi-siswa");
    exit();
  }
}

if (isset($_POST["edit_prestasi_siswa"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (prestasi_siswa($conn, $validated_post, $action = "update") > 0) {
    $message = "Data prestasi siswa berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: prestasi-siswa");
    exit();
  }
}

if (isset($_POST["delete_prestasi_siswa"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (prestasi_siswa($conn, $validated_post, $action = "delete") > 0) {
    $message = "Data prestasi siswa berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: prestasi-siswa");
    exit();
  }
}

if (isset($_POST["add_dokumen_akademik"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (dokumen_akademik($conn, $validated_post, $action = "insert") > 0) {
    $message = "Dokumen akademik berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: dokumen-akademik");
    exit();
  }
}

if (isset($_POST["edit_dokumen_akademik"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (dokumen_akademik($conn, $validated_post, $action = "update") > 0) {
    $message = "Dokumen akademik berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: dokumen-akademik");
    exit();
  }
}

if (isset($_POST["delete_dokumen_akademik"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (dokumen_akademik($conn, $validated_post, $action = "delete") > 0) {
    $message = "Dokumen akademik berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: dokumen-akademik");
    exit();
  }
}

if (isset($_POST["add_kategori_dokumen"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (kategori_dokumen($conn, $validated_post, $action = "insert") > 0) {
    $message = "Kategori dokumen berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: add-dokumen-akademik");
    exit();
  }
}

if (isset($_POST["edit_kategori_dokumen"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (kategori_dokumen($conn, $validated_post, $action = "update") > 0) {
    $message = "Kategori dokumen berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: add-dokumen-akademik");
    exit();
  }
}

if (isset($_POST["delete_kategori_dokumen"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (kategori_dokumen($conn, $validated_post, $action = "delete") > 0) {
    $message = "Kategori dokumen berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: add-dokumen-akademik");
    exit();
  }
}

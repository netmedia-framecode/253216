<?php
  
          require_once("../../config/Base.php");
          require_once("../../config/Auth.php");
          require_once("../../config/Alert.php");
          require_once("../../views/media-dan-publikasi/redirect.php");

$select_berita = "SELECT berita.*, users.name
  FROM berita
  LEFT JOIN users ON berita.id_user=users.id_user
  ORDER BY berita.tanggal_rilis DESC, berita.id_berita DESC";
$views_berita = mysqli_query($conn, $select_berita);
$select_pengumuman = "SELECT pengumuman.*, users.name
  FROM pengumuman
  LEFT JOIN users ON pengumuman.id_user=users.id_user
  ORDER BY pengumuman.tanggal DESC, pengumuman.id_pengumuman DESC";
$views_pengumuman = mysqli_query($conn, $select_pengumuman);
$select_galeri = "SELECT galeri.*, users.name
  FROM galeri
  LEFT JOIN users ON galeri.id_user=users.id_user
  ORDER BY galeri.id_galeri DESC";
$views_galeri = mysqli_query($conn, $select_galeri);
$select_video_promosi = "SELECT video_promosi.*, users.name
  FROM video_promosi
  LEFT JOIN users ON video_promosi.id_user=users.id_user
  ORDER BY video_promosi.id_video DESC";
$views_video_promosi = mysqli_query($conn, $select_video_promosi);

if (isset($_POST["add_berita"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (berita($conn, $validated_post, $action = "insert") > 0) {
    $message = "Berita berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: berita");
    exit();
  }
}

if (isset($_POST["edit_berita"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (berita($conn, $validated_post, $action = "update") > 0) {
    $message = "Berita berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: berita");
    exit();
  }
}

if (isset($_POST["delete_berita"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (berita($conn, $validated_post, $action = "delete") > 0) {
    $message = "Berita berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: berita");
    exit();
  }
}

if (isset($_POST["add_pengumuman"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (pengumuman($conn, $validated_post, $action = "insert") > 0) {
    $message = "Pengumuman berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: pengumuman");
    exit();
  }
}

if (isset($_POST["edit_pengumuman"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (pengumuman($conn, $validated_post, $action = "update") > 0) {
    $message = "Pengumuman berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: pengumuman");
    exit();
  }
}

if (isset($_POST["delete_pengumuman"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (pengumuman($conn, $validated_post, $action = "delete") > 0) {
    $message = "Pengumuman berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: pengumuman");
    exit();
  }
}

if (isset($_POST["add_galeri"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (galeri($conn, $validated_post, $action = "insert") > 0) {
    $message = "Galeri foto berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: galeri-foto");
    exit();
  }
}

if (isset($_POST["edit_galeri"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (galeri($conn, $validated_post, $action = "update") > 0) {
    $message = "Galeri foto berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: galeri-foto");
    exit();
  }
}

if (isset($_POST["delete_galeri"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (galeri($conn, $validated_post, $action = "delete") > 0) {
    $message = "Galeri foto berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: galeri-foto");
    exit();
  }
}

if (isset($_POST["add_video_promosi"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (video_promosi($conn, $validated_post, $action = "insert") > 0) {
    $message = "Video promosi berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: video-promosi");
    exit();
  }
}

if (isset($_POST["edit_video_promosi"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (video_promosi($conn, $validated_post, $action = "update") > 0) {
    $message = "Video promosi berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: video-promosi");
    exit();
  }
}

if (isset($_POST["delete_video_promosi"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (video_promosi($conn, $validated_post, $action = "delete") > 0) {
    $message = "Video promosi berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: video-promosi");
    exit();
  }
}

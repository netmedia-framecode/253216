<?php

require_once("../../config/Base.php");
require_once("../../config/Auth.php");
require_once("../../config/Alert.php");
require_once("../../views/profil-sekolah/redirect.php");
require_once __DIR__ . "/rich-text.php";

$select_sejarah = "SELECT * FROM sejarah ORDER BY id_sejarah DESC";
$views_sejarah = mysqli_query($conn, $select_sejarah);
$select_visi_misi = "SELECT * FROM visi_misi ORDER BY id_visi_misi DESC";
$views_visi_misi = mysqli_query($conn, $select_visi_misi);
$select_data_guru = "SELECT * FROM data_guru ORDER BY nama_guru ASC";
$views_data_guru = mysqli_query($conn, $select_data_guru);
$select_struktur_organisasi = "SELECT struktur_organisasi.*, data_guru.nama_guru, data_guru.nip, data_guru.foto, data_guru.mata_pelajaran
  FROM struktur_organisasi
  JOIN data_guru ON struktur_organisasi.id_guru=data_guru.id_guru
  ORDER BY struktur_organisasi.urutan ASC, struktur_organisasi.id_struktur ASC";
$views_struktur_organisasi = mysqli_query($conn, $select_struktur_organisasi);
$select_fasilitas = "SELECT * FROM fasilitas ORDER BY id_fasilitas DESC";
$views_fasilitas = mysqli_query($conn, $select_fasilitas);

if (isset($_POST["add_sejarah"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (sejarah($conn, $validated_post, $action = "insert") > 0) {
    $message = "Data sejarah berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: sejarah");
    exit();
  }
}

if (isset($_POST["edit_sejarah"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (sejarah($conn, $validated_post, $action = "update") > 0) {
    $message = "Data sejarah berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: sejarah");
    exit();
  }
}

if (isset($_POST["delete_sejarah"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (sejarah($conn, $validated_post, $action = "delete") > 0) {
    $message = "Data sejarah berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: sejarah");
    exit();
  }
}

if (isset($_POST["add_visi_misi"]) || isset($_POST["edit_visi_misi"])) {
  $isEdit = isset($_POST["edit_visi_misi"]);
  if (!canAction($isEdit ? 'edit' : 'create', 'profil-sekolah/visi-dan-misi')) {
    http_response_code(403);
    exit('Anda tidak memiliki izin untuk menyimpan visi dan misi.');
  }

  $visiMisiForm = [];
  foreach (['teks_visi', 'teks_misi'] as $field) {
    $value = $_POST[$field] ?? '';
    $html = cleanRichTextHtml(is_string($value) ? trim($value) : '');
    $visiMisiForm[$field] = RICH_TEXT_HTML_MARKER . $html;

    if (richTextPlainText($html) === '') {
      $visiMisiFormError = 'Visi dan misi wajib diisi.';
    } elseif (strlen($visiMisiForm[$field]) > 65535) {
      $visiMisiFormError = 'Teks visi atau misi terlalu panjang.';
    }
  }

  if (!isset($visiMisiFormError)) {
    if ($isEdit) {
      $id = filter_var($_POST['id_visi_misi'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
      if ($id === false) {
        http_response_code(400);
        exit('ID visi dan misi tidak valid.');
      }
      $visiMisiForm['id_visi_misi'] = $id;
    }

    visi_misi($conn, $visiMisiForm, $isEdit ? "update" : "insert");
    alert($isEdit ? 'Data visi dan misi berhasil diubah.' : 'Data visi dan misi berhasil ditambahkan.', 'success');
    header('Location: visi-dan-misi');
    exit;
  }
}

if (isset($_POST["delete_visi_misi"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (visi_misi($conn, $validated_post, $action = "delete") > 0) {
    $message = "Data visi dan misi berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: visi-dan-misi");
    exit();
  }
}

if (isset($_POST["add_struktur_organisasi"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (struktur_organisasi($conn, $validated_post, $action = "insert") > 0) {
    $message = "Data struktur organisasi berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: struktur-organisasi");
    exit();
  }
}

if (isset($_POST["edit_struktur_organisasi"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (struktur_organisasi($conn, $validated_post, $action = "update") > 0) {
    $message = "Data struktur organisasi berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: struktur-organisasi");
    exit();
  }
}

if (isset($_POST["delete_struktur_organisasi"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (struktur_organisasi($conn, $validated_post, $action = "delete") > 0) {
    $message = "Data struktur organisasi berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: struktur-organisasi");
    exit();
  }
}

if (isset($_POST["add_fasilitas"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (fasilitas($conn, $validated_post, $action = "insert") > 0) {
    $message = "Data fasilitas berhasil ditambahkan.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: fasilitas");
    exit();
  }
}

if (isset($_POST["edit_fasilitas"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (fasilitas($conn, $validated_post, $action = "update") > 0) {
    $message = "Data fasilitas berhasil diubah.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: fasilitas");
    exit();
  }
}

if (isset($_POST["delete_fasilitas"])) {
  $validated_post = array_map(function ($value) use ($conn) {
    return valid($conn, $value);
  }, $_POST);
  if (fasilitas($conn, $validated_post, $action = "delete") > 0) {
    $message = "Data fasilitas berhasil dihapus.";
    $message_type = "success";
    alert($message, $message_type);
    header("Location: fasilitas");
    exit();
  }
}

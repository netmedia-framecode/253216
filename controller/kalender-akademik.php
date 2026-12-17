<?php

require_once __DIR__ . '/../config/Base.php';
require_once __DIR__ . '/../views/data-akademik/redirect.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Alert.php';

function requireKalenderAction($action)
{
  $url = 'data-akademik/kalender-akademik';
  if (!canAction('view', $url) || ($action !== 'view' && !canAction($action, $url))) {
    http_response_code(403);
    exit('Anda tidak memiliki izin untuk mengakses kalender akademik.');
  }
}

function validKalenderDate($value)
{
  if (!is_string($value) || !preg_match('/^([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})$/D', $value, $parts)) {
    return false;
  }

  return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
}

$kalenderToken = $_SESSION['project_sma_st_maximilianus_kolbe']['kalender_csrf'] ??= bin2hex(random_bytes(32));

function checkKalenderToken($token)
{
  if (!is_string($token) || !hash_equals($_SESSION['project_sma_st_maximilianus_kolbe']['kalender_csrf'], $token)) {
    http_response_code(403);
    exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.');
  }
}

function kalenderAgendaFromPost()
{
  $agenda = [];
  foreach (['nama_kegiatan', 'tanggal_mulai', 'tanggal_selesai', 'keterangan'] as $field) {
    $value = $_POST[$field] ?? '';
    $agenda[$field] = is_string($value) ? trim($value) : '';
  }

  return $agenda;
}

function saveKalenderAgenda(mysqli $conn, array $agenda, int $userId, ?int $agendaId)
{
  $name = $agenda['nama_kegiatan'];
  $start = $agenda['tanggal_mulai'];
  $end = $agenda['tanggal_selesai'];
  $description = $agenda['keterangan'];

  if ($name === '' || mb_strlen($name, 'UTF-8') > 255) {
    return 'Isi nama kegiatan dengan maksimal 255 karakter.';
  }
  if (!validKalenderDate($start) || !validKalenderDate($end) || $end < $start) {
    return 'Pilih tanggal yang valid. Tanggal selesai harus sama dengan atau setelah tanggal mulai.';
  }
  if (strlen($description) > 65535) {
    return 'Keterangan kegiatan terlalu panjang.';
  }

  if ($agendaId === null) {
    $statement = $conn->prepare('INSERT INTO kalender_akademik
      (nama_kegiatan, tanggal_mulai, tanggal_selesai, keterangan, id_user) VALUES (?, ?, ?, ?, ?)');
    $statement->bind_param('ssssi', $name, $start, $end, $description, $userId);
  } else {
    $statement = $conn->prepare('UPDATE kalender_akademik
      SET nama_kegiatan = ?, tanggal_mulai = ?, tanggal_selesai = ?, keterangan = ?, id_user = ? WHERE id = ?');
    $statement->bind_param('ssssii', $name, $start, $end, $description, $userId, $agendaId);
  }

  $statement->execute();
  $statement->close();
  alert($agendaId === null ? 'Agenda berhasil ditambahkan.' : 'Agenda berhasil diperbarui.', 'success');
  header('Location: kalender-akademik');
  exit;
}

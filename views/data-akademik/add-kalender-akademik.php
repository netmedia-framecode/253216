<?php

require_once __DIR__ . '/../../controller/kalender-akademik.php';
requireKalenderAction('create');

$date = $_GET['date'] ?? '';
$defaultDate = validKalenderDate($date) ? $date : (new DateTimeImmutable('today', new DateTimeZone('Asia/Makassar')))->format('Y-m-d');
$agenda = [
  'nama_kegiatan' => '',
  'tanggal_mulai' => $defaultDate,
  'tanggal_selesai' => $defaultDate,
  'keterangan' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checkKalenderToken($_POST['csrf_token'] ?? null);
  $agenda = kalenderAgendaFromPost();
  $formError = saveKalenderAgenda($conn, $agenda, (int) $id_user, null);
}

$formTitle = 'Tambah Kalender Akademik';
$submitLabel = 'Simpan Agenda';
require __DIR__ . '/../../templates/kalender-akademik-form.php';

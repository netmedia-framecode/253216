<?php

require_once __DIR__ . '/../../controller/kalender-akademik.php';
requireKalenderAction('edit');

$agendaId = filter_var($_GET['p'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($agendaId !== false) {
  $statement = $conn->prepare('SELECT * FROM kalender_akademik WHERE id = ?');
  $statement->bind_param('i', $agendaId);
  $statement->execute();
  $agenda = $statement->get_result()->fetch_assoc();
  $statement->close();
}

if (empty($agenda)) {
  alert('Agenda tidak ditemukan.', 'warning');
  header('Location: kalender-akademik');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checkKalenderToken($_POST['csrf_token'] ?? null);
  $agenda = kalenderAgendaFromPost();
  $formError = saveKalenderAgenda($conn, $agenda, (int) $id_user, $agendaId);
}

$formTitle = 'Ubah Kalender Akademik';
$submitLabel = 'Simpan Perubahan';
require __DIR__ . '/../../templates/kalender-akademik-form.php';

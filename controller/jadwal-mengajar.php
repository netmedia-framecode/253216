<?php

require_once __DIR__ . '/../config/Base.php';
require_once __DIR__ . '/../views/data-akademik/redirect.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Alert.php';

$permissionUrl = 'data-akademik/data-guru';
if (!canAction('view', $permissionUrl)) {
  http_response_code(403);
  exit('Anda tidak memiliki izin untuk melihat jadwal mengajar.');
}

$canCreateSchedule = canAction('create', $permissionUrl);
$canEditSchedule = canAction('edit', $permissionUrl);
$canDeleteSchedule = canAction('delete', $permissionUrl);

$teacherId = filter_var($_GET['p'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($teacherId !== false) {
  $statement = $conn->prepare('SELECT nama_guru, mata_pelajaran FROM data_guru WHERE id_guru = ?');
  $statement->bind_param('i', $teacherId);
  $statement->execute();
  $teacher = $statement->get_result()->fetch_assoc();
  $statement->close();
}
if (empty($teacher)) {
  alert('Guru tidak ditemukan.', 'warning');
  header('Location: data-guru');
  exit;
}

$scheduleUrl = 'jadwal-mengajar?p=' . $teacherId;
$scheduleToken = $_SESSION['project_sma_st_maximilianus_kolbe']['jadwal_mengajar_csrf'] ??= bin2hex(random_bytes(32));
$days = [1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
$editId = null;
$scheduleValues = [
  'hari' => '',
  'jam_mulai' => '',
  'jam_selesai' => '',
  'kelas' => '',
  'mata_pelajaran' => $teacher['mata_pelajaran'] ?? '',
];

if (isset($_GET['edit'])) {
  if (!$canEditSchedule) {
    http_response_code(403);
    exit('Anda tidak memiliki izin untuk mengubah jadwal mengajar.');
  }

  $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
  $schedule = null;
  if ($editId !== false) {
    $statement = $conn->prepare('SELECT hari, jam_mulai, jam_selesai, kelas, mata_pelajaran
      FROM jadwal_mengajar WHERE id_jadwal = ? AND id_guru = ?');
    $statement->bind_param('ii', $editId, $teacherId);
    $statement->execute();
    $schedule = $statement->get_result()->fetch_assoc();
    $statement->close();
  }
  if (!$schedule) {
    alert('Jadwal guru ini tidak ditemukan.', 'warning');
    header('Location: ' . $scheduleUrl);
    exit;
  }

  $scheduleValues = $schedule;
  $scheduleValues['jam_mulai'] = substr($schedule['jam_mulai'], 0, 5);
  $scheduleValues['jam_selesai'] = substr($schedule['jam_selesai'], 0, 5);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $submittedToken = $_POST['csrf_token'] ?? null;
  if (!is_string($submittedToken) || !hash_equals($scheduleToken, $submittedToken)) {
    http_response_code(403);
    exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.');
  }

  $action = $_POST['action'] ?? '';
  if ($action === 'delete') {
    if (!$canDeleteSchedule) {
      http_response_code(403);
      exit('Anda tidak memiliki izin untuk menghapus jadwal mengajar.');
    }
    $scheduleId = filter_var($_POST['id_jadwal'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($scheduleId === false) {
      http_response_code(400);
      exit('ID jadwal tidak valid.');
    }

    $statement = $conn->prepare('DELETE FROM jadwal_mengajar WHERE id_jadwal = ? AND id_guru = ?');
    $statement->bind_param('ii', $scheduleId, $teacherId);
    $statement->execute();
    $deleted = $statement->affected_rows === 1;
    $statement->close();
    alert($deleted ? 'Jadwal mengajar berhasil dihapus.' : 'Jadwal guru ini tidak ditemukan.', $deleted ? 'success' : 'warning');
    header('Location: ' . $scheduleUrl);
    exit;
  }

  if ($action !== 'save') {
    http_response_code(400);
    exit('Aksi jadwal tidak valid.');
  }
  if ($editId === null && !$canCreateSchedule) {
    http_response_code(403);
    exit('Anda tidak memiliki izin untuk menambah jadwal mengajar.');
  }

  foreach (array_keys($scheduleValues) as $field) {
    $value = $_POST[$field] ?? '';
    $scheduleValues[$field] = is_string($value) ? trim($value) : '';
  }
  $day = filter_var($scheduleValues['hari'], FILTER_VALIDATE_INT);
  $start = $scheduleValues['jam_mulai'];
  $end = $scheduleValues['jam_selesai'];
  $class = $scheduleValues['kelas'];
  $subject = $scheduleValues['mata_pelajaran'];
  $timePattern = '/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D';

  if (!isset($days[$day]) || $class === '' || $subject === '' || mb_strlen($class) > 80 || mb_strlen($subject) > 100) {
    $formError = 'Pilih hari dan isi kelas serta mata pelajaran sesuai batas karakter.';
  } elseif (!preg_match($timePattern, $start) || !preg_match($timePattern, $end) || $end <= $start) {
    $formError = 'Isi jam yang valid. Jam selesai harus setelah jam mulai.';
  } else {
    if ($editId === null) {
      $statement = $conn->prepare('INSERT INTO jadwal_mengajar
        (id_guru, hari, jam_mulai, jam_selesai, kelas, mata_pelajaran) VALUES (?, ?, ?, ?, ?, ?)');
      $statement->bind_param('iissss', $teacherId, $day, $start, $end, $class, $subject);
    } else {
      $statement = $conn->prepare('UPDATE jadwal_mengajar SET hari = ?, jam_mulai = ?, jam_selesai = ?, kelas = ?, mata_pelajaran = ?
        WHERE id_jadwal = ? AND id_guru = ?');
      $statement->bind_param('issssii', $day, $start, $end, $class, $subject, $editId, $teacherId);
    }
    $statement->execute();
    $statement->close();
    alert($editId === null ? 'Jadwal mengajar berhasil ditambahkan.' : 'Jadwal mengajar berhasil diubah.', 'success');
    header('Location: ' . $scheduleUrl);
    exit;
  }
}

$statement = $conn->prepare('SELECT id_jadwal, hari, jam_mulai, jam_selesai, kelas, mata_pelajaran
  FROM jadwal_mengajar WHERE id_guru = ? ORDER BY hari, jam_mulai, jam_selesai, id_jadwal');
$statement->bind_param('i', $teacherId);
$statement->execute();
$teacherSchedules = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
$statement->close();

<?php

require_once __DIR__ . '/../../controller/kalender-akademik.php';
requireKalenderAction('view');

$permissionUrl = 'data-akademik/kalender-akademik';
$canCreate = canAction('create', $permissionUrl);
$canEdit = canAction('edit', $permissionUrl);
$canDelete = canAction('delete', $permissionUrl);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  requireKalenderAction('delete');
  checkKalenderToken($_POST['csrf_token'] ?? null);
  $agendaId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
  if ($agendaId === false) {
    http_response_code(400);
    exit('ID agenda tidak valid.');
  }

  $statement = $conn->prepare('DELETE FROM kalender_akademik WHERE id = ?');
  $statement->bind_param('i', $agendaId);
  $statement->execute();
  $deleted = $statement->affected_rows > 0;
  $statement->close();
  alert($deleted ? 'Agenda berhasil dihapus.' : 'Agenda tidak ditemukan.', $deleted ? 'success' : 'warning');
  header('Location: kalender-akademik');
  exit;
}

$events = [];
$rows = $conn->query('SELECT id, nama_kegiatan, tanggal_mulai, tanggal_selesai, keterangan FROM kalender_akademik ORDER BY tanggal_mulai, id');
foreach ($rows as $agenda) {
  // FullCalendar menganggap batas akhir acara seharian eksklusif.
  $end = new DateTimeImmutable($agenda['tanggal_selesai']);
  $events[] = [
    'id' => $agenda['id'],
    'title' => $agenda['nama_kegiatan'],
    'start' => $agenda['tanggal_mulai'],
    'end' => $end->modify('+1 day')->format('Y-m-d'),
    'allDay' => true,
    'description' => $agenda['keterangan'],
    'color' => '#4e73df',
    'textColor' => '#ffffff',
  ];
}

$_SESSION['project_sma_st_maximilianus_kolbe']['name_page'] = 'Kalender Akademik';
require_once __DIR__ . '/../../templates/views_top.php';
?>

<script defer src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.10/locales/id.global.min.js"></script>

<style>
  #calendar {
    width: 100%;
    padding: 20px;
    background: white;
    min-height: 650px;
    font-family: 'Inter', sans-serif;
  }

  #calendar .fc-event-main {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 2px 5px;
  }

  #calendar .fc-daygrid-event button {
    color: #fff;
    margin-left: 5px;
    padding: 2px 6px;
    border: 0;
    border-radius: 4px;
    background: rgba(255, 255, 255, 0.2);
    font-size: 10px;
  }

  #calendar .fc-daygrid-event button:hover {
    background: #e74a3b;
  }

  #calendar.calendar-can-create .fc-daygrid-day,
  #calendar.calendar-can-edit .fc-event {
    cursor: pointer;
  }

  #calendar.calendar-can-create .fc-daygrid-day:hover {
    background-color: #f8f9fc;
  }

  @media (max-width: 767.98px) {
    #calendar {
      padding: 12px;
    }

    #calendar .fc-toolbar {
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
    }
  }
</style>

<div class="nxl-content">
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10">Kalender Akademik</h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">Data Akademik</li>
        <li class="breadcrumb-item">Kalender Akademik</li>
      </ul>
    </div>
    <?php if ($canCreate) { ?>
      <div class="ms-auto">
        <a href="add-kalender-akademik" class="btn btn-primary">
          <i class="feather-plus me-2"></i>
          <span>Tambah</span>
        </a>
      </div>
    <?php } ?>
  </div>

  <div class="main-content">
    <div class="row">
      <div class="col-lg-12">
        <div class="card stretch stretch-full">
          <div class="card-body p-0">
            <div id="calendar" class="<?= $canCreate ? 'calendar-can-create' : '' ?> <?= $canEdit ? 'calendar-can-edit' : '' ?>"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php if ($canDelete) { ?>
    <form id="kalender-delete-form" method="post" hidden>
      <input type="hidden" name="id">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($kalenderToken) ?>">
    </form>
  <?php } ?>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const calendarElement = document.getElementById('calendar');
    if (!window.FullCalendar) {
      calendarElement.textContent = 'Kalender gagal dimuat. Muat ulang halaman untuk mencoba lagi.';
      return;
    }

    const canCreate = <?= json_encode($canCreate) ?>;
    const canEdit = <?= json_encode($canEdit) ?>;
    const deleteForm = document.getElementById('kalender-delete-form');
    const events = <?= json_encode($events, JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
    const calendar = new FullCalendar.Calendar(calendarElement, {
      initialView: 'dayGridMonth',
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,listMonth'
      },
      locale: 'id',
      buttonText: { today: 'Hari Ini', month: 'Bulan', list: 'List Agenda' },
      events,
      dateClick(info) {
        if (canCreate) {
          window.location.href = 'add-kalender-akademik?date=' + encodeURIComponent(info.dateStr);
        }
      },
      eventDidMount(info) {
        info.el.title = info.event.extendedProps.description || info.event.title;
      },
      eventContent(info) {
        const title = document.createElement('span');
        title.textContent = info.event.title;
        const nodes = [title];
        if (deleteForm) {
          const button = document.createElement('button');
          button.type = 'button';
          button.className = 'ms-2';
          button.setAttribute('aria-label', 'Hapus ' + info.event.title);
          button.innerHTML = '<i class="bi bi-trash" aria-hidden="true"></i>';
          button.addEventListener('click', (event) => {
            event.stopPropagation();
            Swal.fire({
              title: 'Hapus agenda?',
              text: 'Agenda "' + info.event.title + '" akan dihapus permanen.',
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              confirmButtonText: 'Ya, Hapus!',
              cancelButtonText: 'Batal',
              preConfirm() {
                deleteForm.elements.namedItem('id').value = info.event.id;
                deleteForm.submit();
              }
            });
          });
          nodes.push(button);
        }
        return { domNodes: nodes };
      },
      eventClick(info) {
        if (canEdit) {
          window.location.href = 'edit-kalender-akademik?p=' + encodeURIComponent(info.event.id);
        }
      }
    });
    calendar.render();
  });
</script>

<?php require_once __DIR__ . '/../../templates/views_bottom.php'; ?>

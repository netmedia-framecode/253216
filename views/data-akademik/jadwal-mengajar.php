<?php
require_once __DIR__ . '/../../controller/jadwal-mengajar.php';

$_SESSION['project_sma_st_maximilianus_kolbe']['name_page'] = 'Data Guru';
$showForm = $canCreateSchedule || $editId !== null;
$formUrl = $scheduleUrl . ($editId !== null ? '&edit=' . $editId : '');
require_once __DIR__ . '/../../templates/views_top.php';
?>

<div class="nxl-content">
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10">Jadwal Mengajar</h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">Data Akademik</li>
        <li class="breadcrumb-item"><a href="data-guru">Data Guru</a></li>
        <li class="breadcrumb-item">Jadwal Mengajar</li>
      </ul>
    </div>
  </div>

  <div class="main-content">
    <div class="card mb-3">
      <div class="card-body">
        <h1 class="h4 mb-1"><?= htmlspecialchars($teacher['nama_guru']) ?></h1>
        <?php if (!empty($teacher['mata_pelajaran'])) { ?>
          <p class="text-muted mb-0"><?= htmlspecialchars($teacher['mata_pelajaran']) ?></p>
        <?php } ?>
      </div>
    </div>

    <div class="row g-3">
      <?php if ($showForm) { ?>
        <div class="col-xl-4">
          <section class="card" id="form-jadwal">
            <div class="card-body">
              <h2 class="h5 mb-3"><?= $editId === null ? 'Tambah Jadwal' : 'Ubah Jadwal' ?></h2>
              <?php if (isset($formError)) { ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($formError) ?></div>
              <?php } ?>
              <form method="post" action="<?= htmlspecialchars($formUrl) ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($scheduleToken) ?>">
                <input type="hidden" name="action" value="save">
                <div class="mb-3">
                  <label class="form-label" for="hari">Hari</label>
                  <select class="form-select" name="hari" id="hari" required>
                    <option value="">Pilih hari</option>
                    <?php foreach ($days as $dayNumber => $dayLabel) { ?>
                      <option value="<?= $dayNumber ?>" <?= (string) $scheduleValues['hari'] === (string) $dayNumber ? 'selected' : '' ?>><?= $dayLabel ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="row g-2 mb-3">
                  <div class="col-6">
                    <label class="form-label" for="jam_mulai">Jam Mulai</label>
                    <input type="time" class="form-control" name="jam_mulai" id="jam_mulai" value="<?= htmlspecialchars($scheduleValues['jam_mulai']) ?>" required>
                  </div>
                  <div class="col-6">
                    <label class="form-label" for="jam_selesai">Jam Selesai</label>
                    <input type="time" class="form-control" name="jam_selesai" id="jam_selesai" value="<?= htmlspecialchars($scheduleValues['jam_selesai']) ?>" required>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="kelas">Kelas</label>
                  <input type="text" class="form-control" name="kelas" id="kelas" maxlength="80" placeholder="Contoh: X A" value="<?= htmlspecialchars($scheduleValues['kelas']) ?>" required>
                </div>
                <div class="mb-3">
                  <label class="form-label" for="mata_pelajaran">Mata Pelajaran</label>
                  <input type="text" class="form-control" name="mata_pelajaran" id="mata_pelajaran" maxlength="100" value="<?= htmlspecialchars($scheduleValues['mata_pelajaran']) ?>" required>
                </div>
                <div class="d-flex flex-wrap gap-2">
                  <button type="submit" class="btn btn-primary"><?= $editId === null ? 'Simpan Jadwal' : 'Simpan Perubahan' ?></button>
                  <?php if ($editId !== null) { ?>
                    <a class="btn btn-light" href="<?= htmlspecialchars($scheduleUrl) ?>">Batal</a>
                  <?php } ?>
                </div>
              </form>
            </div>
          </section>
        </div>
      <?php } ?>

      <div class="<?= $showForm ? 'col-xl-8' : 'col-12' ?>">
        <section class="card">
          <div class="card-header">
            <h2 class="h5 mb-0">Jadwal Mingguan</h2>
          </div>
          <?php if (!$teacherSchedules) { ?>
            <div class="card-body">
              <p class="text-muted mb-0">Belum ada jadwal mengajar untuk guru ini.</p>
            </div>
          <?php } else { ?>
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th scope="col">Hari</th>
                    <th scope="col">Jam</th>
                    <th scope="col">Kelas</th>
                    <th scope="col">Mata Pelajaran</th>
                    <?php if ($canEditSchedule || $canDeleteSchedule) { ?><th scope="col">Aksi</th><?php } ?>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($teacherSchedules as $schedule) { ?>
                    <tr>
                      <td><?= $days[$schedule['hari']] ?></td>
                      <td class="text-nowrap"><?= substr($schedule['jam_mulai'], 0, 5) ?> – <?= substr($schedule['jam_selesai'], 0, 5) ?></td>
                      <td><?= htmlspecialchars($schedule['kelas']) ?></td>
                      <td><?= htmlspecialchars($schedule['mata_pelajaran']) ?></td>
                      <?php if ($canEditSchedule || $canDeleteSchedule) { ?>
                        <td>
                          <div class="d-flex gap-2">
                            <?php if ($canEditSchedule) { ?>
                              <a class="btn btn-warning btn-sm" href="<?= htmlspecialchars($scheduleUrl . '&edit=' . $schedule['id_jadwal']) ?>#form-jadwal" aria-label="Ubah jadwal">
                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                              </a>
                            <?php } ?>
                            <?php if ($canDeleteSchedule) { ?>
                              <form method="post" action="<?= htmlspecialchars($scheduleUrl) ?>" onsubmit="return confirm('Hapus jadwal mengajar ini?')">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($scheduleToken) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id_jadwal" value="<?= (int) $schedule['id_jadwal'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm" aria-label="Hapus jadwal">
                                  <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                              </form>
                            <?php } ?>
                          </div>
                        </td>
                      <?php } ?>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          <?php } ?>
        </section>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../../templates/views_bottom.php'; ?>

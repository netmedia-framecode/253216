<?php
$_SESSION['project_sma_st_maximilianus_kolbe']['name_page'] = 'Kalender Akademik';
require_once __DIR__ . '/views_top.php';
?>

<div class="nxl-content">
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10"><?= $formTitle ?></h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">Data Akademik</li>
        <li class="breadcrumb-item"><a href="kalender-akademik">Kalender Akademik</a></li>
      </ul>
    </div>
  </div>

  <div class="main-content">
    <div class="row">
      <div class="col-lg-8">
        <div class="card stretch stretch-full">
          <div class="card-body">
            <?php if (isset($formError)) { ?>
              <div class="alert alert-danger" role="alert"><?= htmlspecialchars($formError) ?></div>
            <?php } ?>
            <form method="post">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($kalenderToken) ?>">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                  <input type="date" name="tanggal_mulai" class="form-control" id="tanggal_mulai" value="<?= htmlspecialchars($agenda['tanggal_mulai']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="tanggal_selesai" class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                  <input type="date" name="tanggal_selesai" class="form-control" id="tanggal_selesai" value="<?= htmlspecialchars($agenda['tanggal_selesai']) ?>" required>
                  <small class="text-muted">Sama dengan tanggal mulai jika kegiatan 1 hari.</small>
                </div>
              </div>
              <div class="mb-3">
                <label for="nama_kegiatan" class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
                <input type="text" name="nama_kegiatan" class="form-control" id="nama_kegiatan" maxlength="255" value="<?= htmlspecialchars($agenda['nama_kegiatan']) ?>" placeholder="Contoh: Penilaian Akhir Semester (PAS)" required>
              </div>
              <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan / Detail</label>
                <textarea name="keterangan" class="form-control" id="keterangan" rows="4"><?= htmlspecialchars($agenda['keterangan'] ?? '') ?></textarea>
              </div>
              <div class="mb-3 hstack gap-2">
                <a href="kalender-akademik" class="btn btn-success">Kembali</a>
                <button type="submit" class="btn btn-primary"><?= $submitLabel ?></button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const startDate = document.getElementById('tanggal_mulai');
  const endDate = document.getElementById('tanggal_selesai');
  endDate.min = startDate.value;
  startDate.addEventListener('change', () => {
    endDate.min = startDate.value;
    if (endDate.value < startDate.value) {
      endDate.value = startDate.value;
    }
  });
</script>

<?php require_once __DIR__ . '/views_bottom.php'; ?>

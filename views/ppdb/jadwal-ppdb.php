<?php require_once("../../controller/ppdb.php");
if (isset($_GET["p"])) {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM jadwal_ppdb WHERE id_jadwal = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: jadwal-ppdb");
    exit();
  }
}

$is_edit = isset($view_data);
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Jadwal PPDB";
require_once("../../templates/views_top.php"); ?>

<div class="nxl-content">

  <!-- [ page-header ] start -->
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">PPDB</li>
        <li class="breadcrumb-item"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></li>
      </ul>
    </div>
  </div>
  <!-- [ page-header ] end -->

  <!-- [ Main Content ] start -->
  <div class="main-content">
    <style>
      .ppdb-timeline {
        position: relative;
        padding-left: 34px;
      }

      .ppdb-timeline::before {
        content: "";
        position: absolute;
        top: 10px;
        bottom: 10px;
        left: 12px;
        width: 2px;
        background: #d9dee8;
      }

      .ppdb-timeline-item {
        position: relative;
        padding-bottom: 24px;
      }

      .ppdb-timeline-item:last-child {
        padding-bottom: 0;
      }

      .ppdb-timeline-dot {
        position: absolute;
        top: 8px;
        left: -28px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #3454d1;
        border: 3px solid #fff;
        box-shadow: 0 0 0 2px #3454d1;
      }

      .ppdb-timeline-content {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 16px;
        background: #fff;
      }
    </style>

    <div class="row">
      <div class="col-xl-8">
        <div class="card stretch stretch-full">
          <div class="card-header">
            <h5 class="card-title">Timeline Jadwal PPDB</h5>
          </div>
          <div class="card-body">
            <?php if (mysqli_num_rows($views_jadwal_ppdb) > 0) { ?>
              <div class="ppdb-timeline">
                <?php foreach ($views_jadwal_ppdb as $data) {
                  $tanggal_mulai = date_create($data["tanggal_mulai"]);
                  $tanggal_selesai = date_create($data["tanggal_selesai"]);
                ?>
                  <div class="ppdb-timeline-item">
                    <span class="ppdb-timeline-dot"></span>
                    <div class="ppdb-timeline-content">
                      <div class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3">
                        <div>
                          <div class="mb-2">
                            <span class="badge bg-soft-primary text-primary"><?= htmlspecialchars($data["tahun_ajaran"] ?? "-") ?></span>
                            <?php if ($data["status_buka"] == "Buka") { ?>
                              <span class="badge bg-soft-success text-success">Buka</span>
                            <?php } else { ?>
                              <span class="badge bg-soft-danger text-danger">Tutup</span>
                            <?php } ?>
                          </div>
                          <h6 class="mb-1"><?= htmlspecialchars($data["nama_kegiatan"]) ?></h6>
                          <div class="text-muted">
                            <i class="bi bi-calendar-event me-1"></i>
                            <?= date_format($tanggal_mulai, "d M Y") ?> - <?= date_format($tanggal_selesai, "d M Y") ?>
                          </div>
                        </div>
                        <div class="hstack gap-2 justify-content-md-end">
                          <?php if (canAction('edit')) { ?>
                            <a href="jadwal-ppdb?p=<?= $data['id_jadwal'] ?>" class="btn btn-warning btn-sm">
                              <i class="bi bi-pencil-square"></i>
                            </a>
                          <?php } ?>
                          <?php if (canAction('delete')) { ?>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteJadwalPpdbModal<?= $data['id_jadwal'] ?>">
                              <i class="bi bi-trash"></i>
                            </button>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  </div>

                  <?php if (canAction('delete')) { ?>
                    <div class="modal fade" id="deleteJadwalPpdbModal<?= $data['id_jadwal'] ?>" tabindex="-1" aria-labelledby="deleteJadwalPpdbModalLabel<?= $data['id_jadwal'] ?>" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="deleteJadwalPpdbModalLabel<?= $data['id_jadwal'] ?>">Konfirmasi Hapus Jadwal PPDB</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            Apakah anda yakin ingin menghapus jadwal <strong><?= htmlspecialchars($data["nama_kegiatan"]) ?></strong>?
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <form action="" method="post" class="d-inline">
                              <input type="hidden" name="id_jadwal" value="<?= $data['id_jadwal'] ?>">
                              <button type="submit" name="delete_jadwal_ppdb" class="btn btn-danger">Hapus</button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                <?php } ?>
              </div>
            <?php } else { ?>
              <div class="text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                <h6 class="mt-3 mb-1">Belum ada jadwal PPDB</h6>
                <p class="text-muted mb-0">Tambahkan jadwal melalui form di sebelah kanan.</p>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>

      <div class="col-xl-4">
        <div class="card stretch stretch-full">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title"><?= $is_edit ? "Ubah Jadwal PPDB" : "Tambah Jadwal PPDB" ?></h5>
            <?php if ($is_edit) { ?>
              <a href="jadwal-ppdb" class="btn btn-light btn-sm">Reset</a>
            <?php } ?>
          </div>
          <div class="card-body">
            <?php if ((!$is_edit && canAction('create')) || ($is_edit && canAction('edit'))) { ?>
              <form action="" method="post">
                <?php if ($is_edit) { ?>
                  <input type="hidden" name="id_jadwal" value="<?= $view_data["id_jadwal"] ?>">
                <?php } ?>
                <div class="mb-3">
                  <label for="id_info_ppdb" class="form-label">Tahun Ajaran PPDB</label>
                  <select name="id_info_ppdb" id="id_info_ppdb" class="form-select" required>
                    <option value="">Pilih tahun ajaran</option>
                    <?php foreach ($views_informasi_pendaftaran as $info) { ?>
                      <option value="<?= $info["id_info_ppdb"] ?>" <?= $is_edit && $view_data["id_info_ppdb"] == $info["id_info_ppdb"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($info["tahun_ajaran"]) ?> - <?= htmlspecialchars($info["status_buka"]) ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
                <div class="mb-3">
                  <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
                  <input type="text" name="nama_kegiatan" value="<?= $is_edit ? htmlspecialchars($view_data["nama_kegiatan"]) : "" ?>" class="form-control" id="nama_kegiatan" placeholder="Contoh: Pendaftaran Online" required>
                </div>
                <div class="mb-3">
                  <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                  <input type="date" name="tanggal_mulai" value="<?= $is_edit ? htmlspecialchars($view_data["tanggal_mulai"]) : "" ?>" class="form-control" id="tanggal_mulai" required>
                </div>
                <div class="mb-3">
                  <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                  <input type="date" name="tanggal_selesai" value="<?= $is_edit ? htmlspecialchars($view_data["tanggal_selesai"]) : "" ?>" class="form-control" id="tanggal_selesai" required>
                </div>
                <div class="mb-0 hstack gap-2 justify-content-left">
                  <button type="submit" name="<?= $is_edit ? "edit_jadwal_ppdb" : "add_jadwal_ppdb" ?>" class="btn <?= $is_edit ? "btn-warning" : "btn-primary" ?>">
                    <?= $is_edit ? "Ubah" : "Tambah" ?>
                  </button>
                  <?php if ($is_edit) { ?>
                    <a href="jadwal-ppdb" class="btn btn-success">Kembali</a>
                  <?php } ?>
                </div>
              </form>
            <?php } else { ?>
              <div class="text-center py-4">
                <i class="bi bi-lock fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">Anda tidak memiliki akses untuk <?= $is_edit ? "mengubah" : "menambah" ?> jadwal PPDB.</p>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->

</div>

<?php require_once("../../templates/views_bottom.php") ?>

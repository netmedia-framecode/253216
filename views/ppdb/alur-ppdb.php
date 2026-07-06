<?php require_once("../../controller/ppdb.php");
if (isset($_GET["p"])) {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM alur_ppdb WHERE id_alur = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: alur-ppdb");
    exit();
  }
}

$is_edit = isset($view_data);
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Alur PPDB";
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
      .ppdb-step-list {
        position: relative;
        display: grid;
        gap: 16px;
      }

      .ppdb-step-item {
        display: grid;
        grid-template-columns: 44px 1fr;
        gap: 14px;
        align-items: start;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 16px;
        background: #fff;
      }

      .ppdb-step-number {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        color: #fff;
        background: #3454d1;
        font-weight: 700;
      }

      .ppdb-step-content {
        min-width: 0;
      }
    </style>

    <div class="row">
      <div class="col-xl-8">
        <div class="card stretch stretch-full">
          <div class="card-header">
            <h5 class="card-title">Daftar Alur PPDB</h5>
          </div>
          <div class="card-body">
            <?php if (mysqli_num_rows($views_alur_ppdb) > 0) { ?>
              <div class="ppdb-step-list">
                <?php foreach ($views_alur_ppdb as $data) { ?>
                  <div class="ppdb-step-item">
                    <div class="ppdb-step-number"><?= htmlspecialchars($data["urutan"]) ?></div>
                    <div class="ppdb-step-content">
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
                          <h6 class="mb-1"><?= htmlspecialchars($data["langkah"]) ?></h6>
                          <p class="text-muted mb-0"><?= nl2br(htmlspecialchars($data["deskripsi"])) ?></p>
                        </div>
                        <div class="hstack gap-2 justify-content-md-end">
                          <?php if (canAction('edit')) { ?>
                            <a href="alur-ppdb?p=<?= $data['id_alur'] ?>" class="btn btn-warning btn-sm">
                              <i class="bi bi-pencil-square"></i>
                            </a>
                          <?php } ?>
                          <?php if (canAction('delete')) { ?>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteAlurPpdbModal<?= $data['id_alur'] ?>">
                              <i class="bi bi-trash"></i>
                            </button>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  </div>

                  <?php if (canAction('delete')) { ?>
                    <div class="modal fade" id="deleteAlurPpdbModal<?= $data['id_alur'] ?>" tabindex="-1" aria-labelledby="deleteAlurPpdbModalLabel<?= $data['id_alur'] ?>" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="deleteAlurPpdbModalLabel<?= $data['id_alur'] ?>">Konfirmasi Hapus Alur PPDB</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            Apakah anda yakin ingin menghapus alur <strong><?= htmlspecialchars($data["langkah"]) ?></strong>?
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <form action="" method="post" class="d-inline">
                              <input type="hidden" name="id_alur" value="<?= $data['id_alur'] ?>">
                              <button type="submit" name="delete_alur_ppdb" class="btn btn-danger">Hapus</button>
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
                <i class="bi bi-list-ol fs-1 text-muted"></i>
                <h6 class="mt-3 mb-1">Belum ada alur PPDB</h6>
                <p class="text-muted mb-0">Tambahkan alur melalui form di sebelah kanan.</p>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>

      <div class="col-xl-4">
        <div class="card stretch stretch-full">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title"><?= $is_edit ? "Ubah Alur PPDB" : "Tambah Alur PPDB" ?></h5>
            <?php if ($is_edit) { ?>
              <a href="alur-ppdb" class="btn btn-light btn-sm">Reset</a>
            <?php } ?>
          </div>
          <div class="card-body">
            <?php if ((!$is_edit && canAction('create')) || ($is_edit && canAction('edit'))) { ?>
              <form action="" method="post">
                <?php if ($is_edit) { ?>
                  <input type="hidden" name="id_alur" value="<?= $view_data["id_alur"] ?>">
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
                  <label for="urutan" class="form-label">Urutan</label>
                  <input type="number" name="urutan" value="<?= $is_edit ? htmlspecialchars($view_data["urutan"]) : "" ?>" class="form-control" id="urutan" min="1" placeholder="Contoh: 1" required>
                </div>
                <div class="mb-3">
                  <label for="langkah" class="form-label">Langkah</label>
                  <input type="text" name="langkah" value="<?= $is_edit ? htmlspecialchars($view_data["langkah"]) : "" ?>" class="form-control" id="langkah" placeholder="Contoh: Isi Formulir" required>
                </div>
                <div class="mb-3">
                  <label for="deskripsi" class="form-label">Deskripsi</label>
                  <textarea name="deskripsi" class="form-control" id="deskripsi" rows="5" placeholder="Masukkan deskripsi alur PPDB" required><?= $is_edit ? htmlspecialchars($view_data["deskripsi"]) : "" ?></textarea>
                </div>
                <div class="mb-0 hstack gap-2 justify-content-left">
                  <button type="submit" name="<?= $is_edit ? "edit_alur_ppdb" : "add_alur_ppdb" ?>" class="btn <?= $is_edit ? "btn-warning" : "btn-primary" ?>">
                    <?= $is_edit ? "Ubah" : "Tambah" ?>
                  </button>
                  <?php if ($is_edit) { ?>
                    <a href="alur-ppdb" class="btn btn-success">Kembali</a>
                  <?php } ?>
                </div>
              </form>
            <?php } else { ?>
              <div class="text-center py-4">
                <i class="bi bi-lock fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">Anda tidak memiliki akses untuk <?= $is_edit ? "mengubah" : "menambah" ?> alur PPDB.</p>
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

<?php require_once("../../controller/data-akademik.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Dokumen Akademik";
require_once("../../templates/views_top.php"); ?>

<div class="nxl-content">

  <!-- [ page-header ] start -->
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">Data Akademik</li>
        <li class="breadcrumb-item"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></li>
      </ul>
    </div>
    <div class="page-header-right ms-auto">
      <div class="page-header-right-items">
        <div class="d-flex d-md-none">
          <a href="javascript:void(0)" class="page-header-right-close-toggle">
            <i class="feather-arrow-left me-2"></i>
            <span>Back</span>
          </a>
        </div>
        <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
          <?php if (canAction('create')) { ?>
            <a href="add-dokumen-akademik" class="btn btn-primary">
              <i class="feather-plus me-2"></i>
              <span>Tambah</span>
            </a>
          <?php } ?>
        </div>
      </div>
      <div class="d-md-none d-flex align-items-center">
        <a href="javascript:void(0)" class="page-header-right-open-toggle">
          <i class="feather-align-right fs-20"></i>
        </a>
      </div>
    </div>
  </div>
  <!-- [ page-header ] end -->

  <!-- [ Main Content ] start -->
  <div class="main-content">
    <div class="row">
      <div class="col-lg-12">
        <div class="card stretch stretch-full">
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover" id="dataTable">
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Judul</th>
                    <th class="text-center">Kategori</th>
                    <th class="text-center">File</th>
                    <th class="text-center">Visibilitas</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($views_dokumen_akademik as $key => $data) { ?>
                    <tr class="single-item">
                      <td class="text-center"><?= $key + 1 ?></td>
                      <td>
                        <div class="fw-semibold text-dark"><?= htmlspecialchars($data["judul_dokumen"]) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($data["slug_dokumen"]) ?></small>
                      </td>
                      <td><?= !empty($data["nama_kategori"]) ? htmlspecialchars($data["nama_kategori"]) : "-" ?></td>
                      <td>
                        <?php if (!empty($data["nama_file"])) { ?>
                          <a href="../../assets/files/dokumen-akademik/<?= htmlspecialchars($data["nama_file"]) ?>" target="_blank" class="text-decoration-none">
                            <?= htmlspecialchars($data["tipe_file"]) ?> - <?= htmlspecialchars($data["ukuran_file"]) ?>
                          </a>
                        <?php } else { ?>
                          <span class="badge bg-light text-muted">Tidak ada file</span>
                        <?php } ?>
                      </td>
                      <td class="text-center"><?= htmlspecialchars($data["visibilitas"]) ?></td>
                      <td class="text-center"><?= htmlspecialchars($data["status_publikasi"]) ?></td>
                      <td>
                        <div class="hstack gap-2 justify-content-center">
                          <?php if (canAction('edit')) { ?>
                            <a href="edit-dokumen-akademik?p=<?= $data['id_dokumen'] ?>" class="btn btn-warning btn-sm">
                              <i class="bi bi-pencil-square"></i>
                            </a>
                          <?php } ?>
                          <?php if (canAction('delete')) { ?>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteDokumenAkademikModal<?= $data['id_dokumen'] ?>">
                              <i class="bi bi-trash"></i>
                            </button>

                            <div class="modal fade" id="deleteDokumenAkademikModal<?= $data['id_dokumen'] ?>" tabindex="-1" aria-labelledby="deleteDokumenAkademikModalLabel<?= $data['id_dokumen'] ?>" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="deleteDokumenAkademikModalLabel<?= $data['id_dokumen'] ?>">Konfirmasi Hapus Dokumen Akademik</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body text-start text-wrap">
                                    Apakah anda yakin ingin menghapus dokumen <strong><?= htmlspecialchars($data["judul_dokumen"]) ?></strong>?
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <form action="" method="post" class="d-inline">
                                      <input type="hidden" name="id_dokumen" value="<?= $data['id_dokumen'] ?>">
                                      <input type="hidden" name="nama_file" value="<?= htmlspecialchars($data['nama_file']) ?>">
                                      <button type="submit" name="delete_dokumen_akademik" class="btn btn-danger">Hapus</button>
                                    </form>
                                  </div>
                                </div>
                              </div>
                            </div>
                          <?php } ?>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->

</div>

<?php require_once("../../templates/views_bottom.php") ?>

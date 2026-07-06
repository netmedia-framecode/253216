<?php require_once("../../controller/data-akademik.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ekstrakurikuler";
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
            <a href="add-ekstrakurikuler" class="btn btn-primary">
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
                    <th class="text-center">Foto</th>
                    <th class="text-center">Ekstrakurikuler</th>
                    <th class="text-center">Pembina</th>
                    <th class="text-center">Jadwal</th>
                    <th class="text-center">Deskripsi</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($views_ekstrakurikuler as $key => $data) {
                    $deskripsi = strip_tags($data["deskripsi"]);
                    $ringkasan = strlen($deskripsi) > 120 ? substr($deskripsi, 0, 120) . "..." : $deskripsi;
                  ?>
                    <tr class="single-item">
                      <td class="text-center"><?= $key + 1 ?></td>
                      <td class="text-center">
                        <?php if (!empty($data["foto"])) { ?>
                          <img src="../../assets/img/ekstrakurikuler/<?= htmlspecialchars($data["foto"]) ?>" alt="<?= htmlspecialchars($data["nama_ekstrakurikuler"]) ?>" class="rounded" style="width: 90px; height: 70px; object-fit: cover;">
                        <?php } else { ?>
                          <span class="badge bg-light text-muted">Tidak ada foto</span>
                        <?php } ?>
                      </td>
                      <td><?= htmlspecialchars($data["nama_ekstrakurikuler"]) ?></td>
                      <td><?= !empty($data["nama_guru"]) ? htmlspecialchars($data["nama_guru"]) : "-" ?></td>
                      <td><?= !empty($data["jadwal"]) ? htmlspecialchars($data["jadwal"]) : "-" ?></td>
                      <td><?= htmlspecialchars($ringkasan) ?></td>
                      <td>
                        <div class="hstack gap-2 justify-content-center">
                          <?php if (canAction('edit')) { ?>
                            <a href="edit-ekstrakurikuler?p=<?= $data['id_ekstrakurikuler'] ?>" class="btn btn-warning btn-sm">
                              <i class="bi bi-pencil-square"></i>
                            </a>
                          <?php } ?>
                          <?php if (canAction('delete')) { ?>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteEkstrakurikulerModal<?= $data['id_ekstrakurikuler'] ?>">
                              <i class="bi bi-trash"></i>
                            </button>

                            <div class="modal fade" id="deleteEkstrakurikulerModal<?= $data['id_ekstrakurikuler'] ?>" tabindex="-1" aria-labelledby="deleteEkstrakurikulerModalLabel<?= $data['id_ekstrakurikuler'] ?>" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="deleteEkstrakurikulerModalLabel<?= $data['id_ekstrakurikuler'] ?>">Konfirmasi Hapus Ekstrakurikuler</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body text-start text-wrap">
                                    Apakah anda yakin ingin menghapus ekstrakurikuler <strong><?= htmlspecialchars($data["nama_ekstrakurikuler"]) ?></strong>?
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <form action="" method="post" class="d-inline">
                                      <input type="hidden" name="id_ekstrakurikuler" value="<?= $data['id_ekstrakurikuler'] ?>">
                                      <input type="hidden" name="foto" value="<?= htmlspecialchars($data['foto']) ?>">
                                      <button type="submit" name="delete_ekstrakurikuler" class="btn btn-danger">Hapus</button>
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

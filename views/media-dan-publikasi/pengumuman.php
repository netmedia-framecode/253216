<?php require_once("../../controller/media-dan-publikasi.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Pengumuman";
require_once("../../templates/views_top.php"); ?>

<div class="nxl-content">

  <!-- [ page-header ] start -->
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">Media dan Publikasi</li>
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
            <a href="add-pengumuman" class="btn btn-primary">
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
                    <th class="text-center">Isi Pengumuman</th>
                    <th class="text-center">Lampiran</th>
                    <th class="text-center">Penulis</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($views_pengumuman as $key => $data) {
                    $isi_pengumuman = strip_tags($data["isi_pengumuman"]);
                    $ringkasan = strlen($isi_pengumuman) > 150 ? substr($isi_pengumuman, 0, 150) . "..." : $isi_pengumuman;
                  ?>
                    <tr class="single-item">
                      <td class="text-center"><?= $key + 1 ?></td>
                      <td><?= htmlspecialchars($data["judul"]) ?></td>
                      <td><?= htmlspecialchars($ringkasan) ?></td>
                      <td>
                        <?php if (!empty($data["file_lampiran"])) { ?>
                          <a href="../../assets/files/pengumuman/<?= htmlspecialchars($data["file_lampiran"]) ?>" target="_blank" class="text-decoration-none">
                            Lihat Lampiran
                          </a>
                        <?php } else { ?>
                          <span class="badge bg-light text-muted">Tidak ada lampiran</span>
                        <?php } ?>
                      </td>
                      <td><?= !empty($data["name"]) ? htmlspecialchars($data["name"]) : "-" ?></td>
                      <td class="text-center">
                        <?php $date = date_create($data["tanggal"]);
                        echo date_format($date, "d M Y"); ?>
                      </td>
                      <td>
                        <div class="hstack gap-2 justify-content-center">
                          <?php if (canAction('edit')) { ?>
                            <a href="edit-pengumuman?p=<?= $data['id_pengumuman'] ?>" class="btn btn-warning btn-sm">
                              <i class="bi bi-pencil-square"></i>
                            </a>
                          <?php } ?>
                          <?php if (canAction('delete')) { ?>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deletePengumumanModal<?= $data['id_pengumuman'] ?>">
                              <i class="bi bi-trash"></i>
                            </button>

                            <div class="modal fade" id="deletePengumumanModal<?= $data['id_pengumuman'] ?>" tabindex="-1" aria-labelledby="deletePengumumanModalLabel<?= $data['id_pengumuman'] ?>" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="deletePengumumanModalLabel<?= $data['id_pengumuman'] ?>">Konfirmasi Hapus Pengumuman</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body text-start text-form">
                                    Apakah anda yakin ingin menghapus pengumuman <strong><?= htmlspecialchars($data["judul"]) ?></strong>?
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <form action="" method="post" class="d-inline">
                                      <input type="hidden" name="id_pengumuman" value="<?= $data['id_pengumuman'] ?>">
                                      <input type="hidden" name="file_lampiran" value="<?= htmlspecialchars($data['file_lampiran']) ?>">
                                      <button type="submit" name="delete_pengumuman" class="btn btn-danger">Hapus</button>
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

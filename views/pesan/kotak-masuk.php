<?php require_once("../../controller/pesan.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Kotak Masuk";
require_once("../../templates/views_top.php"); ?>

<div class="nxl-content">

  <!-- [ page-header ] start -->
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">Pesan</li>
        <li class="breadcrumb-item"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></li>
      </ul>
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
                    <th class="text-center">Nama</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Subjek</th>
                    <th class="text-center">Tanggal Kirim</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($views_kontak as $key => $data) { ?>
                    <tr class="single-item">
                      <td class="text-center"><?= $key + 1 ?></td>
                      <td><?= htmlspecialchars($data["nama"]) ?></td>
                      <td>
                        <a href="mailto:<?= htmlspecialchars($data["email"]) ?>"><?= htmlspecialchars($data["email"]) ?></a>
                      </td>
                      <td><?= htmlspecialchars($data["subjek"]) ?></td>
                      <td class="text-center">
                        <?php
                        $tanggal_kirim = date_create($data["tanggal_kirim"]);
                        echo date_format($tanggal_kirim, "d M Y H:i");
                        ?>
                      </td>
                      <td>
                        <div class="hstack gap-2 justify-content-center">
                          <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailKontakModal<?= $data['id_kontak'] ?>">
                            <i class="bi bi-eye"></i>
                          </button>
                          <?php if (canAction('delete')) { ?>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteKontakModal<?= $data['id_kontak'] ?>">
                              <i class="bi bi-trash"></i>
                            </button>
                          <?php } ?>
                        </div>

                        <div class="modal fade" id="detailKontakModal<?= $data['id_kontak'] ?>" tabindex="-1" aria-labelledby="detailKontakModalLabel<?= $data['id_kontak'] ?>" aria-hidden="true">
                          <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title" id="detailKontakModalLabel<?= $data['id_kontak'] ?>">Detail Pesan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <div class="row g-3">
                                  <div class="col-md-6">
                                    <label class="form-label">Nama</label>
                                    <div class="form-control bg-light"><?= htmlspecialchars($data["nama"]) ?></div>
                                  </div>
                                  <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <div class="form-control bg-light"><?= htmlspecialchars($data["email"]) ?></div>
                                  </div>
                                  <div class="col-md-12">
                                    <label class="form-label">Subjek</label>
                                    <div class="form-control bg-light"><?= htmlspecialchars($data["subjek"]) ?></div>
                                  </div>
                                  <div class="col-md-12">
                                    <label class="form-label">Isi Pesan</label>
                                    <div class="form-control bg-light" style="min-height: 140px; white-space: pre-wrap;"><?= htmlspecialchars($data["isi_pesan"]) ?></div>
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                              </div>
                            </div>
                          </div>
                        </div>

                        <?php if (canAction('delete')) { ?>
                          <div class="modal fade" id="deleteKontakModal<?= $data['id_kontak'] ?>" tabindex="-1" aria-labelledby="deleteKontakModalLabel<?= $data['id_kontak'] ?>" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="deleteKontakModalLabel<?= $data['id_kontak'] ?>">Konfirmasi Hapus Pesan</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-start">
                                  Apakah anda yakin ingin menghapus pesan dari <strong><?= htmlspecialchars($data["nama"]) ?></strong>?
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                  <form action="" method="post" class="d-inline">
                                    <input type="hidden" name="id_kontak" value="<?= $data['id_kontak'] ?>">
                                    <button type="submit" name="delete_kontak" class="btn btn-danger">Hapus</button>
                                  </form>
                                </div>
                              </div>
                            </div>
                          </div>
                        <?php } ?>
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

<?php require_once("../../controller/data-akademik.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Data Guru";
$canViewTeachingSchedule = canAction('view', 'data-akademik/data-guru');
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
            <a href="add-data-guru" class="btn btn-primary">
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
                    <th class="text-center">Nama Guru</th>
                    <th class="text-center">NIP</th>
                    <th class="text-center">Mata Pelajaran</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($views_data_guru as $key => $data) { ?>
                    <tr class="single-item">
                      <td class="text-center"><?= $key + 1 ?></td>
                      <td class="text-center">
                        <?php if (!empty($data["foto"])) { ?>
                          <img src="../../assets/img/data-guru/<?= htmlspecialchars($data["foto"]) ?>" alt="<?= htmlspecialchars($data["nama_guru"]) ?>" class="rounded-circle" style="width: 58px; height: 58px; object-fit: cover;">
                        <?php } else { ?>
                          <img src="../../assets/img/profil/default.svg" alt="default" class="rounded-circle" style="width: 58px; height: 58px; object-fit: cover;">
                        <?php } ?>
                      </td>
                      <td><?= htmlspecialchars($data["nama_guru"]) ?></td>
                      <td><?= !empty($data["nip"]) ? htmlspecialchars($data["nip"]) : "-" ?></td>
                      <td><?= htmlspecialchars($data["mata_pelajaran"]) ?></td>
                      <td>
                        <div class="hstack flex-wrap gap-2 justify-content-center">
                          <?php if ($canViewTeachingSchedule) { ?>
                            <a href="jadwal-mengajar?p=<?= (int) $data['id_guru'] ?>" class="btn btn-outline-primary btn-sm text-nowrap" aria-label="Jadwal Mengajar <?= htmlspecialchars($data['nama_guru']) ?>">
                              <i class="bi bi-calendar-week me-1" aria-hidden="true"></i> Jadwal Mengajar
                            </a>
                          <?php } ?>
                          <?php if (canAction('edit')) { ?>
                            <a href="edit-data-guru?p=<?= $data['id_guru'] ?>" class="btn btn-warning btn-sm">
                              <i class="bi bi-pencil-square"></i>
                            </a>
                          <?php } ?>
                          <?php if (canAction('delete')) { ?>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteDataGuruModal<?= $data['id_guru'] ?>">
                              <i class="bi bi-trash"></i>
                            </button>

                            <div class="modal fade" id="deleteDataGuruModal<?= $data['id_guru'] ?>" tabindex="-1" aria-labelledby="deleteDataGuruModalLabel<?= $data['id_guru'] ?>" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="deleteDataGuruModalLabel<?= $data['id_guru'] ?>">Konfirmasi Hapus Data Guru</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body text-start text-wrap">
                                    Apakah anda yakin ingin menghapus data guru <strong><?= htmlspecialchars($data["nama_guru"]) ?></strong>?
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <form action="" method="post" class="d-inline">
                                      <input type="hidden" name="id_guru" value="<?= $data['id_guru'] ?>">
                                      <input type="hidden" name="foto" value="<?= htmlspecialchars($data['foto']) ?>">
                                      <button type="submit" name="delete_data_guru" class="btn btn-danger">Hapus</button>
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

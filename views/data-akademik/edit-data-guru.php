<?php require_once("../../controller/data-akademik.php");
if (!isset($_GET["p"])) {
  header("Location: data-guru");
  exit();
} else {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM data_guru WHERE id_guru = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: data-guru");
    exit();
  }

  $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Data Guru";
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
        <li class="breadcrumb-item">Data Guru</li>
        <li class="breadcrumb-item"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></li>
      </ul>
    </div>
  </div>
  <!-- [ page-header ] end -->

  <!-- [ Main Content ] start -->
  <div class="main-content">
    <div class="row">
      <div class="col-lg-8">
        <div class="card stretch stretch-full">
          <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data">
              <input type="hidden" name="id_guru" value="<?= $view_data["id_guru"] ?>">
              <input type="hidden" name="fotoOld" value="<?= htmlspecialchars($view_data["foto"]) ?>">
              <div class="mb-3">
                <label for="nama_guru" class="form-label">Nama Guru</label>
                <input type="text" name="nama_guru" value="<?= htmlspecialchars($view_data["nama_guru"]) ?>" class="form-control" id="nama_guru" placeholder="Masukkan nama guru" required>
              </div>
              <div class="mb-3">
                <label for="nip" class="form-label">NIP</label>
                <input type="text" name="nip" value="<?= htmlspecialchars($view_data["nip"]) ?>" class="form-control" id="nip" placeholder="Masukkan NIP">
              </div>
              <div class="mb-3">
                <label for="mata_pelajaran" class="form-label">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" value="<?= htmlspecialchars($view_data["mata_pelajaran"]) ?>" class="form-control" id="mata_pelajaran" placeholder="Contoh: Matematika" required>
              </div>
              <div class="mb-3">
                <label for="foto" class="form-label">Foto Guru <small>(Opsional)</small></label>
                <div class="mb-2">
                  <?php if (!empty($view_data["foto"])) { ?>
                    <img src="../../assets/img/data-guru/<?= htmlspecialchars($view_data["foto"]) ?>" alt="<?= htmlspecialchars($view_data["nama_guru"]) ?>" class="rounded" style="width: 160px; height: 160px; object-fit: cover;">
                  <?php } else { ?>
                    <img src="../../assets/img/profil/default.svg" alt="default" class="rounded" style="width: 160px; height: 160px; object-fit: cover;">
                  <?php } ?>
                </div>
                <input type="file" name="foto" class="form-control" id="foto" accept="image/jpeg,image/jpg,image/png">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="data-guru" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_data_guru" class="btn btn-warning">Ubah</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->

</div>

<?php }
require_once("../../templates/views_bottom.php") ?>

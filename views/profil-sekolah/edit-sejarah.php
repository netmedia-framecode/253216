<?php require_once("../../controller/profil-sekolah.php");
if (!isset($_GET["p"])) {
  header("Location: sejarah");
  exit();
} else {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM sejarah WHERE id_sejarah = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: sejarah");
    exit();
  }

  $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Sejarah";
  require_once("../../templates/views_top.php"); ?>

<div class="nxl-content">

  <!-- [ page-header ] start -->
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">Profil Sekolah</li>
        <li class="breadcrumb-item">Sejarah</li>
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
              <input type="hidden" name="id_sejarah" value="<?= $view_data["id_sejarah"] ?>">
              <input type="hidden" name="fotoOld" value="<?= htmlspecialchars($view_data["foto"]) ?>">
              <div class="mb-3">
                <label for="konten_sejarah" class="form-label">Konten Sejarah</label>
                <textarea name="konten_sejarah" class="form-control" id="konten_sejarah" rows="8" placeholder="Masukkan konten sejarah sekolah" required><?= htmlspecialchars($view_data["konten_sejarah"]) ?></textarea>
              </div>
              <div class="mb-3">
                <label for="foto" class="form-label">Foto Sejarah <small>(Opsional)</small></label>
                <?php if (!empty($view_data["foto"])) { ?>
                  <div class="mb-2">
                    <img src="../../assets/img/sejarah/<?= htmlspecialchars($view_data["foto"]) ?>" alt="<?= htmlspecialchars($view_data["foto"]) ?>" class="rounded" style="width: 180px; height: 120px; object-fit: cover;">
                  </div>
                <?php } ?>
                <input type="file" name="foto" class="form-control" id="foto" accept="image/jpeg,image/jpg,image/png">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="sejarah" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_sejarah" class="btn btn-warning">Ubah</button>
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

<?php require_once("../../controller/data-akademik.php");
if (!isset($_GET["p"])) {
  header("Location: informasi-akademik");
  exit();
} else {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM informasi_akademik WHERE id_akademik = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: informasi-akademik");
    exit();
  }

  $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Informasi Akademik";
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
        <li class="breadcrumb-item">Informasi Akademik</li>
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
            <form action="" method="post">
              <input type="hidden" name="id_akademik" value="<?= $view_data["id_akademik"] ?>">
              <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($view_data["judul"]) ?>" class="form-control" id="judul" placeholder="Masukkan judul informasi akademik" required>
              </div>
              <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" id="deskripsi" rows="8" placeholder="Masukkan deskripsi informasi akademik" required><?= htmlspecialchars($view_data["deskripsi"]) ?></textarea>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="informasi-akademik" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_informasi_akademik" class="btn btn-warning">Ubah</button>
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

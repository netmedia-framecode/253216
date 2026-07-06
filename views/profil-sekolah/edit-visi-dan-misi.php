<?php require_once("../../controller/profil-sekolah.php");
if (!isset($_GET["p"])) {
  header("Location: visi-dan-misi");
  exit();
} else {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM visi_misi WHERE id_visi_misi = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: visi-dan-misi");
    exit();
  }

  $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Visi dan Misi";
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
        <li class="breadcrumb-item">Visi dan Misi</li>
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
              <input type="hidden" name="id_visi_misi" value="<?= $view_data["id_visi_misi"] ?>">
              <div class="mb-3">
                <label for="teks_visi" class="form-label">Visi</label>
                <textarea name="teks_visi" class="form-control" id="teks_visi" rows="5" placeholder="Masukkan visi sekolah" required><?= htmlspecialchars($view_data["teks_visi"]) ?></textarea>
              </div>
              <div class="mb-3">
                <label for="teks_misi" class="form-label">Misi</label>
                <textarea name="teks_misi" class="form-control" id="teks_misi" rows="8" placeholder="Masukkan misi sekolah" required><?= htmlspecialchars($view_data["teks_misi"]) ?></textarea>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="visi-dan-misi" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_visi_misi" class="btn btn-warning">Ubah</button>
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

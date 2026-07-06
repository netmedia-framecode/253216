<?php require_once("../../controller/media-dan-publikasi.php");
if (!isset($_GET["p"])) {
  header("Location: berita");
  exit();
} else {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM berita WHERE id_berita = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: berita");
    exit();
  }

  $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Berita";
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
        <li class="breadcrumb-item">Berita</li>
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
              <input type="hidden" name="id_berita" value="<?= $view_data["id_berita"] ?>">
              <input type="hidden" name="foto_coverOld" value="<?= htmlspecialchars($view_data["foto_cover"]) ?>">
              <div class="mb-3">
                <label for="judul_berita" class="form-label">Judul Berita</label>
                <input type="text" name="judul_berita" value="<?= htmlspecialchars($view_data["judul_berita"]) ?>" class="form-control" id="judul_berita" placeholder="Masukkan judul berita" required>
              </div>
              <div class="mb-3">
                <label for="isi_berita" class="form-label">Isi Berita</label>
                <textarea name="isi_berita" class="form-control" id="isi_berita" rows="10" placeholder="Masukkan isi berita" required><?= htmlspecialchars($view_data["isi_berita"]) ?></textarea>
              </div>
              <div class="mb-3">
                <label for="foto_cover" class="form-label">Foto Cover <small>(Opsional)</small></label>
                <?php if (!empty($view_data["foto_cover"])) { ?>
                  <div class="mb-2">
                    <img src="../../assets/img/berita/<?= htmlspecialchars($view_data["foto_cover"]) ?>" alt="<?= htmlspecialchars($view_data["judul_berita"]) ?>" class="rounded" style="width: 180px; height: 120px; object-fit: cover;">
                  </div>
                <?php } ?>
                <input type="file" name="foto_cover" class="form-control" id="foto_cover" accept="image/jpeg,image/jpg,image/png">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto cover.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="berita" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_berita" class="btn btn-warning">Ubah</button>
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

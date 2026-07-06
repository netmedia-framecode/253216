<?php require_once("../../controller/profil-sekolah.php");
if (!isset($_GET["p"])) {
  header("Location: fasilitas");
  exit();
} else {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM fasilitas WHERE id_fasilitas = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: fasilitas");
    exit();
  }

  $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Fasilitas";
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
        <li class="breadcrumb-item">Fasilitas</li>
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
              <input type="hidden" name="id_fasilitas" value="<?= $view_data["id_fasilitas"] ?>">
              <input type="hidden" name="fotoOld" value="<?= htmlspecialchars($view_data["foto"]) ?>">
              <div class="mb-3">
                <label for="nama_fasilitas" class="form-label">Nama Fasilitas</label>
                <input type="text" name="nama_fasilitas" value="<?= htmlspecialchars($view_data["nama_fasilitas"]) ?>" class="form-control" id="nama_fasilitas" placeholder="Contoh: Laboratorium Komputer" required>
              </div>
              <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" id="deskripsi" rows="6" placeholder="Masukkan deskripsi fasilitas" required><?= htmlspecialchars($view_data["deskripsi"]) ?></textarea>
              </div>
              <div class="mb-3">
                <label for="foto" class="form-label">Foto Fasilitas <small>(Opsional)</small></label>
                <?php if (!empty($view_data["foto"])) { ?>
                  <div class="mb-2">
                    <img src="../../assets/img/fasilitas/<?= htmlspecialchars($view_data["foto"]) ?>" alt="<?= htmlspecialchars($view_data["nama_fasilitas"]) ?>" class="rounded" style="width: 180px; height: 120px; object-fit: cover;">
                  </div>
                <?php } ?>
                <input type="file" name="foto" class="form-control" id="foto" accept="image/jpeg,image/jpg,image/png">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="fasilitas" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_fasilitas" class="btn btn-warning">Ubah</button>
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

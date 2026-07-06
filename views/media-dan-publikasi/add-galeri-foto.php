<?php require_once("../../controller/media-dan-publikasi.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Tambah Galeri Foto";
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
        <li class="breadcrumb-item">Galeri Foto</li>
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
              <input type="hidden" name="id_user" value="<?= $id_user ?>">
              <div class="mb-3">
                <label for="judul_foto" class="form-label">Judul Foto</label>
                <input type="text" name="judul_foto" class="form-control" id="judul_foto" placeholder="Masukkan judul foto" required>
              </div>
              <div class="mb-3">
                <label for="file_foto" class="form-label">File Foto</label>
                <input type="file" name="file_foto" class="form-control" id="file_foto" accept="image/jpeg,image/jpg,image/png" required>
                <small class="form-text text-muted">Format yang diizinkan: JPG, JPEG, dan PNG.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="galeri-foto" class="btn btn-success">Kembali</a>
                <button type="submit" name="add_galeri" class="btn btn-primary">Tambah</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->

</div>

<?php require_once("../../templates/views_bottom.php") ?>

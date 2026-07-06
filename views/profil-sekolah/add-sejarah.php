<?php require_once("../../controller/profil-sekolah.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Tambah Sejarah";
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
              <div class="mb-3">
                <label for="konten_sejarah" class="form-label">Konten Sejarah</label>
                <textarea name="konten_sejarah" class="form-control" id="konten_sejarah" rows="8" placeholder="Masukkan konten sejarah sekolah" required></textarea>
              </div>
              <div class="mb-3">
                <label for="foto" class="form-label">Foto Sejarah</label>
                <input type="file" name="foto" class="form-control" id="foto" accept="image/jpeg,image/jpg,image/png">
                <small class="form-text text-muted">Format yang diizinkan: JPG, JPEG, dan PNG.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="sejarah" class="btn btn-success">Kembali</a>
                <button type="submit" name="add_sejarah" class="btn btn-primary">Tambah</button>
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

<?php require_once("../../controller/profil-sekolah.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Tambah Visi dan Misi";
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
              <div class="mb-3">
                <label for="teks_visi" class="form-label">Visi</label>
                <textarea name="teks_visi" class="form-control" id="teks_visi" rows="5" placeholder="Masukkan visi sekolah" required></textarea>
              </div>
              <div class="mb-3">
                <label for="teks_misi" class="form-label">Misi</label>
                <textarea name="teks_misi" class="form-control" id="teks_misi" rows="8" placeholder="Masukkan misi sekolah" required></textarea>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="visi-dan-misi" class="btn btn-success">Kembali</a>
                <button type="submit" name="add_visi_misi" class="btn btn-primary">Tambah</button>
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

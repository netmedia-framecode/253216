<?php require_once("../../controller/data-akademik.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Tambah Data Guru";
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
              <div class="mb-3">
                <label for="nama_guru" class="form-label">Nama Guru</label>
                <input type="text" name="nama_guru" class="form-control" id="nama_guru" placeholder="Masukkan nama guru" required>
              </div>
              <div class="mb-3">
                <label for="nip" class="form-label">NIP</label>
                <input type="text" name="nip" class="form-control" id="nip" placeholder="Masukkan NIP">
              </div>
              <div class="mb-3">
                <label for="mata_pelajaran" class="form-label">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" class="form-control" id="mata_pelajaran" placeholder="Contoh: Matematika" required>
              </div>
              <div class="mb-3">
                <label for="foto" class="form-label">Foto Guru</label>
                <input type="file" name="foto" class="form-control" id="foto" accept="image/jpeg,image/jpg,image/png">
                <small class="form-text text-muted">Format yang diizinkan: JPG, JPEG, dan PNG.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="data-guru" class="btn btn-success">Kembali</a>
                <button type="submit" name="add_data_guru" class="btn btn-primary">Tambah</button>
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

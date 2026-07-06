<?php require_once("../../controller/data-akademik.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Tambah Prestasi Siswa";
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
        <li class="breadcrumb-item">Prestasi Siswa</li>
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
                <label for="nama_siswa" class="form-label">Nama Siswa</label>
                <input type="text" name="nama_siswa" class="form-control" id="nama_siswa" placeholder="Masukkan nama siswa" required>
              </div>
              <div class="mb-3">
                <label for="nama_prestasi" class="form-label">Nama Prestasi</label>
                <input type="text" name="nama_prestasi" class="form-control" id="nama_prestasi" placeholder="Contoh: Juara 1 Olimpiade Matematika" required>
              </div>
              <div class="mb-3">
                <label for="tingkat" class="form-label">Tingkat</label>
                <input type="text" name="tingkat" class="form-control" id="tingkat" placeholder="Contoh: Kabupaten, Provinsi, Nasional" required>
              </div>
              <div class="mb-3">
                <label for="tahun" class="form-label">Tahun</label>
                <input type="number" name="tahun" class="form-control" id="tahun" min="1900" max="2100" placeholder="<?= date('Y') ?>" required>
              </div>
              <div class="mb-3">
                <label for="foto" class="form-label">Foto Prestasi</label>
                <input type="file" name="foto" class="form-control" id="foto" accept="image/jpeg,image/jpg,image/png">
                <small class="form-text text-muted">Format yang diizinkan: JPG, JPEG, dan PNG.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="prestasi-siswa" class="btn btn-success">Kembali</a>
                <button type="submit" name="add_prestasi_siswa" class="btn btn-primary">Tambah</button>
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

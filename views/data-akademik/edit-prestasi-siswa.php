<?php require_once("../../controller/data-akademik.php");
if (!isset($_GET["p"])) {
  header("Location: prestasi-siswa");
  exit();
} else {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM prestasi WHERE id_prestasi = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: prestasi-siswa");
    exit();
  }

  $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Prestasi Siswa";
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
              <input type="hidden" name="id_prestasi" value="<?= $view_data["id_prestasi"] ?>">
              <input type="hidden" name="fotoOld" value="<?= htmlspecialchars($view_data["foto"]) ?>">
              <div class="mb-3">
                <label for="nama_siswa" class="form-label">Nama Siswa</label>
                <input type="text" name="nama_siswa" value="<?= htmlspecialchars($view_data["nama_siswa"]) ?>" class="form-control" id="nama_siswa" placeholder="Masukkan nama siswa" required>
              </div>
              <div class="mb-3">
                <label for="nama_prestasi" class="form-label">Nama Prestasi</label>
                <input type="text" name="nama_prestasi" value="<?= htmlspecialchars($view_data["nama_prestasi"]) ?>" class="form-control" id="nama_prestasi" placeholder="Contoh: Juara 1 Olimpiade Matematika" required>
              </div>
              <div class="mb-3">
                <label for="tingkat" class="form-label">Tingkat</label>
                <input type="text" name="tingkat" value="<?= htmlspecialchars($view_data["tingkat"]) ?>" class="form-control" id="tingkat" placeholder="Contoh: Kabupaten, Provinsi, Nasional" required>
              </div>
              <div class="mb-3">
                <label for="tahun" class="form-label">Tahun</label>
                <input type="number" name="tahun" value="<?= htmlspecialchars($view_data["tahun"]) ?>" class="form-control" id="tahun" min="1900" max="2100" required>
              </div>
              <div class="mb-3">
                <label for="foto" class="form-label">Foto Prestasi <small>(Opsional)</small></label>
                <?php if (!empty($view_data["foto"])) { ?>
                  <div class="mb-2">
                    <img src="../../assets/img/prestasi-siswa/<?= htmlspecialchars($view_data["foto"]) ?>" alt="<?= htmlspecialchars($view_data["nama_prestasi"]) ?>" class="rounded" style="width: 180px; height: 120px; object-fit: cover;">
                  </div>
                <?php } ?>
                <input type="file" name="foto" class="form-control" id="foto" accept="image/jpeg,image/jpg,image/png">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="prestasi-siswa" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_prestasi_siswa" class="btn btn-warning">Ubah</button>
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

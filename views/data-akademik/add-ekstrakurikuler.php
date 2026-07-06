<?php require_once("../../controller/data-akademik.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Tambah Ekstrakurikuler";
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
        <li class="breadcrumb-item">Ekstrakurikuler</li>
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
                <label for="nama_ekstrakurikuler" class="form-label">Nama Ekstrakurikuler</label>
                <input type="text" name="nama_ekstrakurikuler" class="form-control" id="nama_ekstrakurikuler" placeholder="Contoh: Pramuka" required>
              </div>
              <div class="mb-3">
                <label for="id_guru" class="form-label">Pembina</label>
                <select name="id_guru" class="form-control" id="id_guru">
                  <option value="">Pilih pembina</option>
                  <?php foreach ($views_data_guru as $guru) { ?>
                    <option value="<?= $guru["id_guru"] ?>"><?= htmlspecialchars($guru["nama_guru"]) ?><?= !empty($guru["nip"]) ? " - " . htmlspecialchars($guru["nip"]) : "" ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="mb-3">
                <label for="jadwal" class="form-label">Jadwal</label>
                <input type="text" name="jadwal" class="form-control" id="jadwal" placeholder="Contoh: Jumat, 15.00 - 17.00" required>
              </div>
              <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" id="deskripsi" rows="6" placeholder="Masukkan deskripsi ekstrakurikuler" required></textarea>
              </div>
              <div class="mb-3">
                <label for="foto" class="form-label">Foto Ekstrakurikuler</label>
                <input type="file" name="foto" class="form-control" id="foto" accept="image/jpeg,image/jpg,image/png">
                <small class="form-text text-muted">Format yang diizinkan: JPG, JPEG, dan PNG.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="ekstrakurikuler" class="btn btn-success">Kembali</a>
                <button type="submit" name="add_ekstrakurikuler" class="btn btn-primary">Tambah</button>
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

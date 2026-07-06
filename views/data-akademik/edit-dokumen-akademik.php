<?php require_once("../../controller/data-akademik.php");
if (!isset($_GET["p"])) {
  header("Location: dokumen-akademik");
  exit();
} else {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM dokumen_akademik WHERE id_dokumen = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: dokumen-akademik");
    exit();
  }

  $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Dokumen Akademik";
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
        <li class="breadcrumb-item">Dokumen Akademik</li>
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
              <input type="hidden" name="id_dokumen" value="<?= $view_data["id_dokumen"] ?>">
              <input type="hidden" name="nama_fileOld" value="<?= htmlspecialchars($view_data["nama_file"]) ?>">
              <input type="hidden" name="tipe_fileOld" value="<?= htmlspecialchars($view_data["tipe_file"]) ?>">
              <input type="hidden" name="ukuran_fileOld" value="<?= htmlspecialchars($view_data["ukuran_file"]) ?>">
              <div class="mb-3">
                <label for="judul_dokumen" class="form-label">Judul Dokumen</label>
                <input type="text" name="judul_dokumen" value="<?= htmlspecialchars($view_data["judul_dokumen"]) ?>" class="form-control" id="judul_dokumen" placeholder="Masukkan judul dokumen" required>
              </div>
              <div class="mb-3">
                <label for="id_kategori" class="form-label">Kategori</label>
                <select name="id_kategori" class="form-control" id="id_kategori">
                  <option value="">Tanpa kategori</option>
                  <?php foreach ($views_kategori_dokumen as $kategori) { ?>
                    <option value="<?= $kategori["id_kategori"] ?>" <?= $kategori["id_kategori"] == $view_data["id_kategori"] ? "selected" : "" ?>>
                      <?= htmlspecialchars($kategori["nama_kategori"]) ?>
                    </option>
                  <?php } ?>
                </select>
              </div>
              <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" id="deskripsi" rows="6" placeholder="Masukkan deskripsi dokumen" required><?= htmlspecialchars($view_data["deskripsi"]) ?></textarea>
              </div>
              <div class="mb-3">
                <label for="nama_file" class="form-label">File Dokumen <small>(Opsional)</small></label>
                <?php if (!empty($view_data["nama_file"])) { ?>
                  <div class="mb-2">
                    <a href="../../assets/files/dokumen-akademik/<?= htmlspecialchars($view_data["nama_file"]) ?>" target="_blank" class="text-decoration-none">
                      File saat ini: <?= htmlspecialchars($view_data["tipe_file"]) ?> - <?= htmlspecialchars($view_data["ukuran_file"]) ?>
                    </a>
                  </div>
                <?php } ?>
                <input type="file" name="nama_file" class="form-control" id="nama_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti file.</small>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="visibilitas" class="form-label">Visibilitas</label>
                    <select name="visibilitas" class="form-control" id="visibilitas" required>
                      <option value="Public" <?= $view_data["visibilitas"] == "Public" ? "selected" : "" ?>>Public</option>
                      <option value="Private" <?= $view_data["visibilitas"] == "Private" ? "selected" : "" ?>>Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="status_publikasi" class="form-label">Status Publikasi</label>
                    <select name="status_publikasi" class="form-control" id="status_publikasi" required>
                      <option value="Published" <?= $view_data["status_publikasi"] == "Published" ? "selected" : "" ?>>Published</option>
                      <option value="Draft" <?= $view_data["status_publikasi"] == "Draft" ? "selected" : "" ?>>Draft</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="dokumen-akademik" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_dokumen_akademik" class="btn btn-warning">Ubah</button>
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

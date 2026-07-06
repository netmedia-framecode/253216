<?php require_once("../../controller/media-dan-publikasi.php");
if (!isset($_GET["p"])) {
  header("Location: pengumuman");
  exit();
} else {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM pengumuman WHERE id_pengumuman = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: pengumuman");
    exit();
  }

  $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Pengumuman";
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
        <li class="breadcrumb-item">Pengumuman</li>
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
              <input type="hidden" name="id_pengumuman" value="<?= $view_data["id_pengumuman"] ?>">
              <input type="hidden" name="file_lampiranOld" value="<?= htmlspecialchars($view_data["file_lampiran"]) ?>">
              <div class="mb-3">
                <label for="judul" class="form-label">Judul Pengumuman</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($view_data["judul"]) ?>" class="form-control" id="judul" placeholder="Masukkan judul pengumuman" required>
              </div>
              <div class="mb-3">
                <label for="isi_pengumuman" class="form-label">Isi Pengumuman</label>
                <textarea name="isi_pengumuman" class="form-control" id="isi_pengumuman" rows="10" placeholder="Masukkan isi pengumuman" required><?= htmlspecialchars($view_data["isi_pengumuman"]) ?></textarea>
              </div>
              <div class="mb-3">
                <label for="file_lampiran" class="form-label">File Lampiran <small>(Opsional)</small></label>
                <?php if (!empty($view_data["file_lampiran"])) { ?>
                  <div class="mb-2">
                    <a href="../../assets/files/pengumuman/<?= htmlspecialchars($view_data["file_lampiran"]) ?>" target="_blank" class="text-decoration-none">
                      Lihat lampiran saat ini
                    </a>
                  </div>
                <?php } ?>
                <input type="file" name="file_lampiran" class="form-control" id="file_lampiran" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.jpg,.jpeg,.png">
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti lampiran.</small>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="pengumuman" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_pengumuman" class="btn btn-warning">Ubah</button>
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

<?php require_once("../../controller/ppdb.php");
if (!isset($_GET["p"])) {
  header("Location: informasi-pendaftaran");
  exit();
} else {
  $id = valid($conn, $_GET["p"]);
  $pull_data = "SELECT * FROM informasi_pendaftaran WHERE id_info_ppdb = '$id'";
  $store_data = mysqli_query($conn, $pull_data);
  $view_data = mysqli_fetch_assoc($store_data);

  if (!$view_data) {
    header("Location: informasi-pendaftaran");
    exit();
  }

  $registrationForm ??= $view_data;
  $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Informasi Pendaftaran";
  require_once("../../templates/views_top.php"); ?>

<div class="nxl-content">

  <!-- [ page-header ] start -->
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">PPDB</li>
        <li class="breadcrumb-item">Informasi Pendaftaran</li>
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
            <form method="post" data-rich-text-form>
              <?php if (isset($registrationFormError)) { ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($registrationFormError) ?></div>
              <?php } ?>
              <input type="hidden" name="id_info_ppdb" value="<?= $view_data["id_info_ppdb"] ?>">
              <div class="mb-3">
                <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                <input type="text" name="tahun_ajaran" value="<?= htmlspecialchars($registrationForm["tahun_ajaran"] ?? "") ?>" class="form-control" id="tahun_ajaran" placeholder="Contoh: 2026/2027" required>
              </div>
              <?php require __DIR__ . "/../../sections/syarat-pendaftaran-editor.php"; ?>
              <div class="mb-3">
                <label for="status_buka" class="form-label">Status Pendaftaran</label>
                <select name="status_buka" id="status_buka" class="form-select" required>
                  <option value="Tutup" <?= $registrationForm["status_buka"] === "Tutup" ? "selected" : "" ?>>Tutup</option>
                  <option value="Buka" <?= $registrationForm["status_buka"] === "Buka" ? "selected" : "" ?>>Buka</option>
                </select>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="informasi-pendaftaran" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_informasi_pendaftaran" class="btn btn-warning">Ubah</button>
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

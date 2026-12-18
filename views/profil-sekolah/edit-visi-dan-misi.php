<?php require_once("../../controller/profil-sekolah.php");
$id = filter_var($_GET["p"] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$view_data = null;
if ($id !== false) {
  $statement = $conn->prepare('SELECT teks_visi, teks_misi FROM visi_misi WHERE id_visi_misi = ?');
  $statement->bind_param('i', $id);
  $statement->execute();
  $view_data = $statement->get_result()->fetch_assoc();
  $statement->close();
}
if (!$view_data) {
  header("Location: visi-dan-misi");
  exit;
}

$visiMisiForm ??= $view_data;
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah Visi dan Misi";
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
            <form method="post" data-rich-text-form>
              <input type="hidden" name="id_visi_misi" value="<?= $id ?>">
              <?php require __DIR__ . "/../../sections/visi-misi-editor.php"; ?>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="visi-dan-misi" class="btn btn-success">Kembali</a>
                <button type="submit" name="edit_visi_misi" class="btn btn-warning">Ubah</button>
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

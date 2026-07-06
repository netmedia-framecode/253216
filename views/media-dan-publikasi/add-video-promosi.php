<?php require_once("../../controller/media-dan-publikasi.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Tambah Video Promosi";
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
        <li class="breadcrumb-item">Video Promosi</li>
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
              <input type="hidden" name="id_user" value="<?= $id_user ?>">
              <div class="mb-3">
                <label for="judul_video" class="form-label">Judul Video</label>
                <input type="text" name="judul_video" class="form-control" id="judul_video" placeholder="Masukkan judul video" required>
              </div>
              <div class="mb-3">
                <label for="link_video" class="form-label">Link Video</label>
                <input type="url" name="link_video" class="form-control" id="link_video" placeholder="https://www.youtube.com/watch?v=..." required>
              </div>
              <div class="mb-3">
                <label for="status_publikasi" class="form-label">Status Publikasi</label>
                <select name="status_publikasi" id="status_publikasi" class="form-select" required>
                  <option value="Draft">Draft</option>
                  <option value="Published">Published</option>
                </select>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="video-promosi" class="btn btn-success">Kembali</a>
                <button type="submit" name="add_video_promosi" class="btn btn-primary">Tambah</button>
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

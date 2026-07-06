<?php require_once("../../controller/data-akademik.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Tambah Dokumen Akademik";
$kategori_dokumen_list = [];
foreach ($views_kategori_dokumen as $kategori) {
  $kategori_dokumen_list[] = $kategori;
}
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
              <input type="hidden" name="diunggah_oleh" value="<?= htmlspecialchars($name) ?>">
              <div class="mb-3">
                <label for="judul_dokumen" class="form-label">Judul Dokumen</label>
                <input type="text" name="judul_dokumen" class="form-control" id="judul_dokumen" placeholder="Masukkan judul dokumen" required>
              </div>
              <div class="mb-3">
                <label for="id_kategori" class="form-label">Kategori</label>
                <select name="id_kategori" class="form-control" id="id_kategori">
                  <option value="">Tanpa kategori</option>
                  <?php foreach ($kategori_dokumen_list as $kategori) { ?>
                    <option value="<?= $kategori["id_kategori"] ?>"><?= htmlspecialchars($kategori["nama_kategori"]) ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" id="deskripsi" rows="6" placeholder="Masukkan deskripsi dokumen" required></textarea>
              </div>
              <div class="mb-3">
                <label for="nama_file" class="form-label">File Dokumen</label>
                <input type="file" name="nama_file" class="form-control" id="nama_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar" required>
                <small class="form-text text-muted">Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP, dan RAR.</small>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="visibilitas" class="form-label">Visibilitas</label>
                    <select name="visibilitas" class="form-control" id="visibilitas" required>
                      <option value="Public">Public</option>
                      <option value="Private">Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="status_publikasi" class="form-label">Status Publikasi</label>
                    <select name="status_publikasi" class="form-control" id="status_publikasi" required>
                      <option value="Published">Published</option>
                      <option value="Draft">Draft</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="mb-3 hstack gap-2 justify-content-left">
                <a href="dokumen-akademik" class="btn btn-success">Kembali</a>
                <button type="submit" name="add_dokumen_akademik" class="btn btn-primary">Tambah</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card stretch stretch-full">
          <div class="card-body">
            <form action="" method="post">
              <div class="mb-3">
                <label for="nama_kategori" class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" id="nama_kategori" placeholder="Contoh: Kurikulum" required>
              </div>
              <div class="mb-3">
                <label for="deskripsi_kategori" class="form-label">Deskripsi Kategori</label>
                <textarea name="deskripsi_kategori" class="form-control" id="deskripsi_kategori" rows="4" placeholder="Masukkan deskripsi kategori" required></textarea>
              </div>
              <button type="submit" name="add_kategori_dokumen" class="btn btn-primary">Tambah Kategori</button>
            </form>

            <hr>

            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($kategori_dokumen_list as $key => $kategori) { ?>
                    <tr>
                      <td class="text-center"><?= $key + 1 ?></td>
                      <td><?= htmlspecialchars($kategori["nama_kategori"]) ?></td>
                      <td><?= htmlspecialchars($kategori["deskripsi_kategori"]) ?></td>
                      <td>
                        <div class="hstack gap-2 justify-content-center">
                          <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editKategoriDokumenModal<?= $kategori["id_kategori"] ?>">
                            <i class="bi bi-pencil-square"></i>
                          </button>
                          <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteKategoriDokumenModal<?= $kategori["id_kategori"] ?>">
                            <i class="bi bi-trash"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  <?php } ?>
                  <?php if (count($kategori_dokumen_list) == 0) { ?>
                    <tr>
                      <td colspan="4" class="text-center text-muted">Kategori belum tersedia.</td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->

</div>

<?php foreach ($kategori_dokumen_list as $kategori) { ?>
  <div class="modal fade" id="editKategoriDokumenModal<?= $kategori["id_kategori"] ?>" tabindex="-1" aria-labelledby="editKategoriDokumenModalLabel<?= $kategori["id_kategori"] ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="" method="post">
          <input type="hidden" name="id_kategori" value="<?= $kategori["id_kategori"] ?>">
          <div class="modal-header">
            <h5 class="modal-title" id="editKategoriDokumenModalLabel<?= $kategori["id_kategori"] ?>">Ubah Kategori Dokumen</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="nama_kategori<?= $kategori["id_kategori"] ?>" class="form-label">Nama Kategori</label>
              <input type="text" name="nama_kategori" value="<?= htmlspecialchars($kategori["nama_kategori"]) ?>" class="form-control" id="nama_kategori<?= $kategori["id_kategori"] ?>" required>
            </div>
            <div class="mb-3">
              <label for="deskripsi_kategori<?= $kategori["id_kategori"] ?>" class="form-label">Deskripsi Kategori</label>
              <textarea name="deskripsi_kategori" class="form-control" id="deskripsi_kategori<?= $kategori["id_kategori"] ?>" rows="4" required><?= htmlspecialchars($kategori["deskripsi_kategori"]) ?></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" name="edit_kategori_dokumen" class="btn btn-warning">Ubah</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="deleteKategoriDokumenModal<?= $kategori["id_kategori"] ?>" tabindex="-1" aria-labelledby="deleteKategoriDokumenModalLabel<?= $kategori["id_kategori"] ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteKategoriDokumenModalLabel<?= $kategori["id_kategori"] ?>">Konfirmasi Hapus Kategori</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Apakah anda yakin ingin menghapus kategori <strong><?= htmlspecialchars($kategori["nama_kategori"]) ?></strong>?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <form action="" method="post" class="d-inline">
            <input type="hidden" name="id_kategori" value="<?= $kategori["id_kategori"] ?>">
            <button type="submit" name="delete_kategori_dokumen" class="btn btn-danger">Hapus</button>
          </form>
        </div>
      </div>
    </div>
  </div>
<?php } ?>

<?php require_once("../../templates/views_bottom.php") ?>

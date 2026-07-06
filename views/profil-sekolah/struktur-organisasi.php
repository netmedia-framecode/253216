<?php require_once("../../controller/profil-sekolah.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Struktur Organisasi";

$guru_options = [];
foreach ($views_data_guru as $guru) {
  $guru_options[] = $guru;
}

$struktur_items = [];
foreach ($views_struktur_organisasi as $struktur) {
  $struktur_items[] = $struktur;
}

function fotoGuruStruktur($foto)
{
  $default = "../../assets/img/profil/default.svg";
  if (empty($foto)) {
    return $default;
  }

  $path = "../../assets/img/data-guru/" . $foto;
  $absolutePath = __DIR__ . "/../../assets/img/data-guru/" . $foto;
  return file_exists($absolutePath) ? $path : $default;
}

require_once("../../templates/views_top.php"); ?>

<style>
  .org-chart-wrap {
    overflow-x: auto;
    padding: 24px 12px 36px;
  }

  .org-tree,
  .org-tree ul {
    display: flex;
    justify-content: center;
    position: relative;
    padding-top: 34px;
    padding-left: 0;
    margin: 0;
    list-style: none;
  }

  .org-tree {
    min-width: 780px;
  }

  .org-tree ul::before {
    content: "";
    position: absolute;
    top: 0;
    left: 50%;
    width: 0;
    height: 34px;
    border-left: 2px solid #d8dee9;
  }

  .org-tree li {
    position: relative;
    padding: 34px 14px 0;
    text-align: center;
  }

  .org-tree li::before,
  .org-tree li::after {
    content: "";
    position: absolute;
    top: 0;
    width: 50%;
    height: 34px;
    border-top: 2px solid #d8dee9;
  }

  .org-tree li::before {
    right: 50%;
  }

  .org-tree li::after {
    left: 50%;
    border-left: 2px solid #d8dee9;
  }

  .org-tree li:only-child::before,
  .org-tree li:only-child::after {
    display: none;
  }

  .org-tree li:first-child::before,
  .org-tree li:last-child::after {
    border-top: 0;
  }

  .org-tree li:first-child::after {
    border-radius: 8px 0 0 0;
  }

  .org-tree li:last-child::before {
    border-radius: 0 8px 0 0;
  }

  .org-node {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 14px;
    width: 280px;
    min-height: 118px;
    padding: 16px;
    border: 1px solid #dfe4ef;
    border-top: 4px solid #3454d1;
    border-radius: 8px;
    background: #ffffff;
    box-shadow: 0 10px 24px rgba(30, 41, 59, 0.08);
    text-align: left;
  }

  .org-node-primary {
    width: 320px;
    border-top-color: #0f172a;
  }

  .org-node img {
    width: 64px;
    height: 64px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #eef2ff;
    flex: 0 0 auto;
  }

  .org-node-body {
    min-width: 0;
    flex: 1;
  }

  .org-position {
    color: #3454d1;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    line-height: 1.3;
  }

  .org-name {
    color: #111827;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.35;
    margin-top: 4px;
  }

  .org-meta {
    color: #6b7280;
    font-size: 12px;
    line-height: 1.4;
    margin-top: 4px;
  }

  .org-actions {
    position: absolute;
    top: 8px;
    right: 8px;
    display: flex;
    gap: 6px;
  }

  .org-actions .btn {
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
  }

  @media (max-width: 991.98px) {
    .org-tree {
      min-width: 720px;
    }

    .org-node {
      width: 250px;
    }
  }
</style>

<div class="nxl-content">

  <!-- [ page-header ] start -->
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">Profil Sekolah</li>
        <li class="breadcrumb-item"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></li>
      </ul>
    </div>
    <div class="page-header-right ms-auto">
      <div class="page-header-right-items">
        <div class="d-flex d-md-none">
          <a href="javascript:void(0)" class="page-header-right-close-toggle">
            <i class="feather-arrow-left me-2"></i>
            <span>Back</span>
          </a>
        </div>
        <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
          <?php if (canAction('create')) { ?>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStrukturModal">
              <i class="feather-plus me-2"></i>
              <span>Tambah</span>
            </button>
          <?php } ?>
        </div>
      </div>
      <div class="d-md-none d-flex align-items-center">
        <a href="javascript:void(0)" class="page-header-right-open-toggle">
          <i class="feather-align-right fs-20"></i>
        </a>
      </div>
    </div>
  </div>
  <!-- [ page-header ] end -->

  <!-- [ Main Content ] start -->
  <div class="main-content">
    <div class="row">
      <div class="col-lg-12">
        <div class="card stretch stretch-full">
          <div class="card-body">
            <?php if (count($struktur_items) > 0) {
              $kepala = $struktur_items[0];
              $anggota = array_slice($struktur_items, 1);
            ?>
              <div class="org-chart-wrap">
                <ul class="org-tree">
                  <li>
                    <div class="org-node org-node-primary">
                      <div class="org-actions">
                        <?php if (canAction('edit')) { ?>
                          <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editStrukturModal<?= $kepala['id_struktur'] ?>">
                            <i class="bi bi-pencil-square"></i>
                          </button>
                        <?php } ?>
                        <?php if (canAction('delete')) { ?>
                          <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteStrukturModal<?= $kepala['id_struktur'] ?>">
                            <i class="bi bi-trash"></i>
                          </button>
                        <?php } ?>
                      </div>
                      <img src="<?= fotoGuruStruktur($kepala["foto"]) ?>" alt="<?= htmlspecialchars($kepala["nama_guru"]) ?>">
                      <div class="org-node-body">
                        <div class="org-position"><?= htmlspecialchars($kepala["jabatan"]) ?></div>
                        <div class="org-name"><?= htmlspecialchars($kepala["nama_guru"]) ?></div>
                        <div class="org-meta">
                          <?= !empty($kepala["nip"]) ? "NIP. " . htmlspecialchars($kepala["nip"]) : "NIP belum diisi" ?><br>
                          Urutan <?= htmlspecialchars($kepala["urutan"]) ?>
                        </div>
                      </div>
                    </div>

                    <?php if (count($anggota) > 0) { ?>
                      <ul>
                        <?php foreach ($anggota as $data) { ?>
                          <li>
                            <div class="org-node">
                              <div class="org-actions">
                                <?php if (canAction('edit')) { ?>
                                  <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editStrukturModal<?= $data['id_struktur'] ?>">
                                    <i class="bi bi-pencil-square"></i>
                                  </button>
                                <?php } ?>
                                <?php if (canAction('delete')) { ?>
                                  <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteStrukturModal<?= $data['id_struktur'] ?>">
                                    <i class="bi bi-trash"></i>
                                  </button>
                                <?php } ?>
                              </div>
                              <img src="<?= fotoGuruStruktur($data["foto"]) ?>" alt="<?= htmlspecialchars($data["nama_guru"]) ?>">
                              <div class="org-node-body">
                                <div class="org-position"><?= htmlspecialchars($data["jabatan"]) ?></div>
                                <div class="org-name"><?= htmlspecialchars($data["nama_guru"]) ?></div>
                                <div class="org-meta">
                                  <?= !empty($data["nip"]) ? "NIP. " . htmlspecialchars($data["nip"]) : "NIP belum diisi" ?><br>
                                  Urutan <?= htmlspecialchars($data["urutan"]) ?>
                                </div>
                              </div>
                            </div>
                          </li>
                        <?php } ?>
                      </ul>
                    <?php } ?>
                  </li>
                </ul>
              </div>
            <?php } else { ?>
              <div class="text-center py-5">
                <div class="avatar-text avatar-xl bg-gray-200 mx-auto mb-3">
                  <i class="feather-git-branch"></i>
                </div>
                <h5 class="text-dark mb-2">Struktur organisasi belum tersedia</h5>
                <p class="text-muted mb-0">Tambahkan data guru dan jabatan untuk membentuk diagram struktur sekolah.</p>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->

</div>

<!-- [ Add Modal ] start -->
<div class="modal fade" id="addStrukturModal" tabindex="-1" aria-labelledby="addStrukturModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="addStrukturModalLabel">Tambah Struktur Organisasi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="id_guru" class="form-label">Guru</label>
            <select name="id_guru" class="form-control" id="id_guru" required>
              <option value="">Pilih guru</option>
              <?php foreach ($guru_options as $guru) { ?>
                <option value="<?= $guru["id_guru"] ?>"><?= htmlspecialchars($guru["nama_guru"]) ?><?= !empty($guru["nip"]) ? " - " . htmlspecialchars($guru["nip"]) : "" ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="jabatan" class="form-label">Jabatan</label>
            <input type="text" name="jabatan" class="form-control" id="jabatan" placeholder="Contoh: Kepala Sekolah" required>
          </div>
          <div class="mb-3">
            <label for="urutan" class="form-label">Urutan</label>
            <input type="number" name="urutan" class="form-control" id="urutan" placeholder="1" min="1" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="add_struktur_organisasi" class="btn btn-primary">Tambah</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- [ Add Modal ] end -->

<?php foreach ($struktur_items as $data) { ?>
  <!-- [ Edit Modal ] start -->
  <div class="modal fade" id="editStrukturModal<?= $data['id_struktur'] ?>" tabindex="-1" aria-labelledby="editStrukturModalLabel<?= $data['id_struktur'] ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="" method="post">
          <input type="hidden" name="id_struktur" value="<?= $data["id_struktur"] ?>">
          <div class="modal-header">
            <h5 class="modal-title" id="editStrukturModalLabel<?= $data['id_struktur'] ?>">Ubah Struktur Organisasi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="id_guru<?= $data['id_struktur'] ?>" class="form-label">Guru</label>
              <select name="id_guru" class="form-control" id="id_guru<?= $data['id_struktur'] ?>" required>
                <option value="">Pilih guru</option>
                <?php foreach ($guru_options as $guru) { ?>
                  <option value="<?= $guru["id_guru"] ?>" <?= $guru["id_guru"] == $data["id_guru"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($guru["nama_guru"]) ?><?= !empty($guru["nip"]) ? " - " . htmlspecialchars($guru["nip"]) : "" ?>
                  </option>
                <?php } ?>
              </select>
            </div>
            <div class="mb-3">
              <label for="jabatan<?= $data['id_struktur'] ?>" class="form-label">Jabatan</label>
              <input type="text" name="jabatan" value="<?= htmlspecialchars($data["jabatan"]) ?>" class="form-control" id="jabatan<?= $data['id_struktur'] ?>" placeholder="Contoh: Kepala Sekolah" required>
            </div>
            <div class="mb-3">
              <label for="urutan<?= $data['id_struktur'] ?>" class="form-label">Urutan</label>
              <input type="number" name="urutan" value="<?= htmlspecialchars($data["urutan"]) ?>" class="form-control" id="urutan<?= $data['id_struktur'] ?>" min="1" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" name="edit_struktur_organisasi" class="btn btn-warning">Ubah</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- [ Edit Modal ] end -->

  <!-- [ Delete Modal ] start -->
  <div class="modal fade" id="deleteStrukturModal<?= $data['id_struktur'] ?>" tabindex="-1" aria-labelledby="deleteStrukturModalLabel<?= $data['id_struktur'] ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteStrukturModalLabel<?= $data['id_struktur'] ?>">Konfirmasi Hapus Struktur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body text-wrap">
          Apakah anda yakin ingin menghapus jabatan <strong><?= htmlspecialchars($data["jabatan"]) ?></strong> dari struktur organisasi?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <form action="" method="post" class="d-inline">
            <input type="hidden" name="id_struktur" value="<?= $data["id_struktur"] ?>">
            <button type="submit" name="delete_struktur_organisasi" class="btn btn-danger">Hapus</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <!-- [ Delete Modal ] end -->
<?php } ?>

<?php require_once("../../templates/views_bottom.php") ?>

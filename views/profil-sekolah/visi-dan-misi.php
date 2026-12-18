<?php require_once("../../controller/profil-sekolah.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Visi dan Misi";

$summarize = static function (?string $content, int $limit): string {
  $text = richTextPlainText(richTextHtml($content));
  return mb_strlen($text) > $limit ? rtrim(mb_substr($text, 0, $limit)) . '…' : $text;
};

require_once("../../templates/views_top.php"); ?>

<style>
  .visi-misi-table {
    table-layout: fixed;
  }

  .visi-misi-table .number-column { width: 3.25rem; }
  .visi-misi-table .action-column { width: 7rem; }

  .table-responsive .visi-misi-table tr > td {
    padding: .625rem .75rem;
    white-space: normal;
  }

  .visi-misi-table .text-preview {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
    overflow: hidden;
    overflow-wrap: anywhere;
    white-space: pre-line;
  }

  .visi-misi-table .row-actions .btn { padding: .35rem .6rem; }

  @media (max-width: 575.98px) {
    .visi-misi-table .number-column { width: 2.5rem; }
    .visi-misi-table .action-column { width: 3.5rem; }
    .table-responsive .visi-misi-table tr > td { padding-inline: .4rem; }
    .visi-misi-table .row-actions { flex-direction: column; }
    .visi-misi-table-wrap .dataTables_filter label {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .5rem;
      white-space: normal;
    }
    .visi-misi-table-wrap .dataTables_filter input {
      min-width: 0;
      max-width: 11rem;
      margin-left: 0;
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
            <a href="add-visi-dan-misi" class="btn btn-primary">
              <i class="feather-plus me-2"></i>
              <span>Tambah</span>
            </a>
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
          <div class="card-body p-0">
            <div class="table-responsive visi-misi-table-wrap">
              <table class="table table-hover visi-misi-table" id="dataTable" style="width: 100%" data-auto-width="false">
                <colgroup>
                  <col class="number-column">
                  <col>
                  <col>
                  <col class="action-column">
                </colgroup>
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Visi</th>
                    <th class="text-center">Misi</th>
                    <th class="text-center" data-orderable="false">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($views_visi_misi as $key => $data) { ?>
                    <tr class="single-item">
                      <td class="text-center"><?= $key + 1 ?></td>
                      <td><div class="text-preview"><?= htmlspecialchars($summarize($data['teks_visi'], 120)) ?></div></td>
                      <td><div class="text-preview"><?= htmlspecialchars($summarize($data['teks_misi'], 160)) ?></div></td>
                      <td>
                        <div class="row-actions hstack gap-2 justify-content-center">
                          <?php if (canAction('edit')) { ?>
                            <a href="edit-visi-dan-misi?p=<?= $data['id_visi_misi'] ?>" class="btn btn-warning btn-sm" aria-label="Ubah visi dan misi">
                              <i class="bi bi-pencil-square"></i>
                            </a>
                          <?php } ?>
                          <?php if (canAction('delete')) { ?>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteVisiMisiModal<?= $data['id_visi_misi'] ?>" aria-label="Hapus visi dan misi">
                              <i class="bi bi-trash"></i>
                            </button>

                            <div class="modal fade" id="deleteVisiMisiModal<?= $data['id_visi_misi'] ?>" tabindex="-1" aria-labelledby="deleteVisiMisiModalLabel<?= $data['id_visi_misi'] ?>" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="deleteVisiMisiModalLabel<?= $data['id_visi_misi'] ?>">Konfirmasi Hapus Visi dan Misi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body text-start">
                                    Apakah anda yakin ingin menghapus data visi dan misi ini?
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <form action="" method="post" class="d-inline">
                                      <input type="hidden" name="id_visi_misi" value="<?= $data['id_visi_misi'] ?>">
                                      <button type="submit" name="delete_visi_misi" class="btn btn-danger">Hapus</button>
                                    </form>
                                  </div>
                                </div>
                              </div>
                            </div>
                          <?php } ?>
                        </div>
                      </td>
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

<?php require_once("../../templates/views_bottom.php") ?>

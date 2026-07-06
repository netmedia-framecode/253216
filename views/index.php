<?php require_once("../controller/dashboard.php");
$_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Dashboard";

$bar_labels = array_keys($dashboard_groups);
$bar_values = array_values($dashboard_groups);
$donut_labels = ["Berita", "Pengumuman", "Galeri", "Video"];
$donut_values = [
  $dashboard_counts["berita"],
  $dashboard_counts["pengumuman"],
  $dashboard_counts["galeri"],
  $dashboard_counts["video_promosi"],
];

if (array_sum($donut_values) == 0) {
  $donut_labels = ["Belum ada data"];
  $donut_values = [1];
}

require_once("../templates/views_top.php"); ?>

<div class="nxl-content">
  <!-- [ page-header ] start -->
  <div class="page-header">
    <div class="page-header-left d-flex align-items-center">
      <div class="page-header-title">
        <h5 class="m-b-10">Dashboard</h5>
      </div>
      <ul class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item">Dashboard</li>
      </ul>
    </div>
  </div>
  <!-- [ page-header ] end -->

  <!-- [ Main Content ] start -->
  <div class="main-content">
    <style>
      .dashboard-stat-icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        font-size: 20px;
      }

      .quick-action {
        min-height: 72px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 14px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: inherit;
        background: #fff;
      }

      .quick-action:hover {
        border-color: #3454d1;
        color: #3454d1;
      }

      .dashboard-chart {
        min-height: 320px;
      }
    </style>

    <div class="row">
      <div class="col-xxl-3 col-md-6">
        <div class="card stretch stretch-full">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="fs-4 fw-bold text-dark"><?= $dashboard_counts["data_guru"] ?></div>
                <div class="fs-13 fw-semibold text-muted">Data Guru</div>
              </div>
              <div class="dashboard-stat-icon bg-soft-primary text-primary">
                <i class="feather-users"></i>
              </div>
            </div>
            <div class="pt-4">
              <div class="d-flex align-items-center justify-content-between fs-12">
                <span class="text-muted">Akademik aktif</span>
                <span class="fw-semibold"><?= $dashboard_counts["informasi_akademik"] ?> informasi</span>
              </div>
              <div class="progress mt-2 ht-3">
                <div class="progress-bar bg-primary" role="progressbar" style="width: <?= min(100, ($dashboard_counts["data_guru"] + $dashboard_counts["informasi_akademik"]) * 10) ?>%"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xxl-3 col-md-6">
        <div class="card stretch stretch-full">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="fs-4 fw-bold text-dark"><?= $dashboard_counts["berita"] + $dashboard_counts["pengumuman"] ?></div>
                <div class="fs-13 fw-semibold text-muted">Berita & Pengumuman</div>
              </div>
              <div class="dashboard-stat-icon bg-soft-success text-success">
                <i class="feather-radio"></i>
              </div>
            </div>
            <div class="pt-4">
              <div class="d-flex align-items-center justify-content-between fs-12">
                <span class="text-muted">Media visual</span>
                <span class="fw-semibold"><?= $dashboard_counts["galeri"] + $dashboard_counts["video_promosi"] ?> item</span>
              </div>
              <div class="progress mt-2 ht-3">
                <div class="progress-bar bg-success" role="progressbar" style="width: <?= min(100, ($dashboard_counts["berita"] + $dashboard_counts["pengumuman"] + $dashboard_counts["galeri"] + $dashboard_counts["video_promosi"]) * 8) ?>%"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xxl-3 col-md-6">
        <div class="card stretch stretch-full">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="fs-4 fw-bold text-dark"><?= $dashboard_counts["informasi_pendaftaran"] ?></div>
                <div class="fs-13 fw-semibold text-muted">Informasi PPDB</div>
              </div>
              <div class="dashboard-stat-icon bg-soft-warning text-warning">
                <i class="feather-calendar"></i>
              </div>
            </div>
            <div class="pt-4">
              <div class="d-flex align-items-center justify-content-between fs-12">
                <span class="text-muted">Status buka</span>
                <span class="fw-semibold"><?= $dashboard_status["ppdb_buka"] ?> buka / <?= $dashboard_status["ppdb_tutup"] ?> tutup</span>
              </div>
              <div class="progress mt-2 ht-3">
                <div class="progress-bar bg-warning" role="progressbar" style="width: <?= min(100, ($dashboard_counts["jadwal_ppdb"] + $dashboard_counts["alur_ppdb"]) * 12) ?>%"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xxl-3 col-md-6">
        <div class="card stretch stretch-full">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <div class="fs-4 fw-bold text-dark"><?= $dashboard_counts["kontak"] ?></div>
                <div class="fs-13 fw-semibold text-muted">Pesan Masuk</div>
              </div>
              <div class="dashboard-stat-icon bg-soft-danger text-danger">
                <i class="feather-mail"></i>
              </div>
            </div>
            <div class="pt-4">
              <div class="d-flex align-items-center justify-content-between fs-12">
                <span class="text-muted">Pengguna sistem</span>
                <span class="fw-semibold"><?= $dashboard_counts["users"] ?> akun</span>
              </div>
              <div class="progress mt-2 ht-3">
                <div class="progress-bar bg-danger" role="progressbar" style="width: <?= min(100, ($dashboard_counts["kontak"] + $dashboard_counts["users"]) * 10) ?>%"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xxl-8">
        <div class="card stretch stretch-full">
          <div class="card-header">
            <h5 class="card-title">Ringkasan Seluruh Fitur</h5>
          </div>
          <div class="card-body">
            <div id="dashboardFeatureBarChart" class="dashboard-chart"></div>
          </div>
        </div>
      </div>

      <div class="col-xxl-4">
        <div class="card stretch stretch-full">
          <div class="card-header">
            <h5 class="card-title">Komposisi Media</h5>
          </div>
          <div class="card-body">
            <div id="dashboardMediaDonutChart" class="dashboard-chart"></div>
          </div>
        </div>
      </div>

      <div class="col-xxl-4">
        <div class="card stretch stretch-full">
          <div class="card-header">
            <h5 class="card-title">Aksi Cepat</h5>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-12">
                <a href="media-dan-publikasi/berita" class="quick-action">
                  <span class="dashboard-stat-icon bg-soft-primary text-primary"><i class="feather-edit-3"></i></span>
                  <span>
                    <span class="d-block fw-semibold">Kelola Berita</span>
                    <span class="fs-12 text-muted">Tambah dan ubah berita sekolah</span>
                  </span>
                </a>
              </div>
              <div class="col-12">
                <a href="data-akademik/data-guru" class="quick-action">
                  <span class="dashboard-stat-icon bg-soft-success text-success"><i class="feather-user-check"></i></span>
                  <span>
                    <span class="d-block fw-semibold">Data Guru</span>
                    <span class="fs-12 text-muted">Kelola profil guru</span>
                  </span>
                </a>
              </div>
              <div class="col-12">
                <a href="ppdb/informasi-pendaftaran" class="quick-action">
                  <span class="dashboard-stat-icon bg-soft-warning text-warning"><i class="feather-clipboard"></i></span>
                  <span>
                    <span class="d-block fw-semibold">Informasi PPDB</span>
                    <span class="fs-12 text-muted">Atur status dan syarat pendaftaran</span>
                  </span>
                </a>
              </div>
              <div class="col-12">
                <a href="pesan/kotak-masuk" class="quick-action">
                  <span class="dashboard-stat-icon bg-soft-danger text-danger"><i class="feather-inbox"></i></span>
                  <span>
                    <span class="d-block fw-semibold">Kotak Masuk</span>
                    <span class="fs-12 text-muted">Baca pesan dari pengunjung</span>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xxl-4">
        <div class="card stretch stretch-full">
          <div class="card-header">
            <h5 class="card-title">Status Publikasi</h5>
          </div>
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between border border-dashed rounded-3 p-3 mb-3">
              <div>
                <div class="fw-semibold">Video Promosi</div>
                <div class="fs-12 text-muted">Published / Draft</div>
              </div>
              <div class="text-end">
                <span class="badge bg-soft-success text-success"><?= $dashboard_status["video_published"] ?></span>
                <span class="badge bg-soft-warning text-warning"><?= $dashboard_status["video_draft"] ?></span>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-between border border-dashed rounded-3 p-3 mb-3">
              <div>
                <div class="fw-semibold">Dokumen Akademik</div>
                <div class="fs-12 text-muted">Published / Draft</div>
              </div>
              <div class="text-end">
                <span class="badge bg-soft-success text-success"><?= $dashboard_status["dokumen_published"] ?></span>
                <span class="badge bg-soft-warning text-warning"><?= $dashboard_status["dokumen_draft"] ?></span>
              </div>
            </div>
            <div class="d-flex align-items-center justify-content-between border border-dashed rounded-3 p-3">
              <div>
                <div class="fw-semibold">PPDB</div>
                <div class="fs-12 text-muted">Buka / Tutup</div>
              </div>
              <div class="text-end">
                <span class="badge bg-soft-success text-success"><?= $dashboard_status["ppdb_buka"] ?></span>
                <span class="badge bg-soft-danger text-danger"><?= $dashboard_status["ppdb_tutup"] ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xxl-4">
        <div class="card stretch stretch-full">
          <div class="card-header">
            <h5 class="card-title">Agenda PPDB Terdekat</h5>
          </div>
          <div class="card-body">
            <?php if (count($latest_ppdb_schedule) > 0) { ?>
              <?php foreach ($latest_ppdb_schedule as $schedule) {
                $mulai = date_create($schedule["tanggal_mulai"]);
                $selesai = date_create($schedule["tanggal_selesai"]);
              ?>
                <div class="border border-dashed rounded-3 p-3 mb-3">
                  <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                      <div class="fw-semibold"><?= htmlspecialchars($schedule["nama_kegiatan"]) ?></div>
                      <div class="fs-12 text-muted"><?= htmlspecialchars($schedule["tahun_ajaran"] ?? "-") ?></div>
                    </div>
                    <span class="badge bg-soft-primary text-primary"><?= date_format($mulai, "d M") ?> - <?= date_format($selesai, "d M") ?></span>
                  </div>
                </div>
              <?php } ?>
            <?php } else { ?>
              <div class="text-center py-4">
                <i class="feather-calendar fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">Belum ada jadwal PPDB.</p>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>

      <div class="col-xxl-6">
        <div class="card stretch stretch-full">
          <div class="card-header">
            <h5 class="card-title">Berita Terbaru</h5>
          </div>
          <div class="card-body">
            <?php if (count($latest_news) > 0) { ?>
              <?php foreach ($latest_news as $news) {
                $tanggal = date_create($news["tanggal_rilis"]);
              ?>
                <div class="d-flex align-items-start justify-content-between border-bottom pb-3 mb-3">
                  <div class="me-3">
                    <a href="media-dan-publikasi/edit-berita?p=<?= $news["id_berita"] ?>" class="fw-semibold text-truncate-1-line"><?= htmlspecialchars($news["judul_berita"]) ?></a>
                    <div class="fs-12 text-muted"><?= htmlspecialchars($news["name"] ?? "-") ?> - <?= date_format($tanggal, "d M Y") ?></div>
                  </div>
                  <span class="badge bg-soft-primary text-primary">Berita</span>
                </div>
              <?php } ?>
            <?php } else { ?>
              <div class="text-center py-4">
                <i class="feather-file-text fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">Belum ada berita.</p>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>

      <div class="col-xxl-6">
        <div class="card stretch stretch-full">
          <div class="card-header">
            <h5 class="card-title">Pesan Terbaru</h5>
          </div>
          <div class="card-body">
            <?php if (count($latest_messages) > 0) { ?>
              <?php foreach ($latest_messages as $message) {
                $tanggal = date_create($message["tanggal_kirim"]);
              ?>
                <div class="d-flex align-items-start justify-content-between border-bottom pb-3 mb-3">
                  <div class="me-3">
                    <a href="pesan/kotak-masuk" class="fw-semibold text-truncate-1-line"><?= htmlspecialchars($message["subjek"]) ?></a>
                    <div class="fs-12 text-muted"><?= htmlspecialchars($message["nama"]) ?> - <?= date_format($tanggal, "d M Y H:i") ?></div>
                  </div>
                  <span class="badge bg-soft-danger text-danger">Pesan</span>
                </div>
              <?php } ?>
            <?php } else { ?>
              <div class="text-center py-4">
                <i class="feather-mail fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">Belum ada pesan masuk.</p>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->
</div>

<div class="d-none">
  <div id="payment-records-chart"></div>
  <div id="total-sales-color-graph"></div>
  <div id="task-completed-area-chart"></div>
  <div id="new-tasks-area-chart"></div>
  <div id="project-done-area-chart"></div>
  <div id="leads-overview-donut"></div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const barElement = document.querySelector("#dashboardFeatureBarChart");
  const donutElement = document.querySelector("#dashboardMediaDonutChart");

  if (barElement) {
    new ApexCharts(barElement, {
      chart: {
        type: "bar",
        height: 320,
        toolbar: { show: false }
      },
      series: [{
        name: "Total Data",
        data: <?= json_encode($bar_values) ?>
      }],
      colors: ["#3454d1"],
      plotOptions: {
        bar: {
          borderRadius: 4,
          columnWidth: "42%"
        }
      },
      dataLabels: { enabled: false },
      xaxis: {
        categories: <?= json_encode($bar_labels) ?>,
        labels: {
          style: {
            fontSize: "11px",
            colors: "#64748b"
          }
        }
      },
      yaxis: {
        labels: {
          style: { colors: "#64748b" }
        }
      },
      grid: {
        borderColor: "#edf2f7",
        strokeDashArray: 3
      },
      tooltip: {
        y: {
          formatter: function(value) {
            return value + " data";
          }
        }
      }
    }).render();
  }

  if (donutElement) {
    new ApexCharts(donutElement, {
      chart: {
        type: "donut",
        height: 320
      },
      series: <?= json_encode($donut_values) ?>,
      labels: <?= json_encode($donut_labels) ?>,
      colors: ["#3454d1", "#25b865", "#e49e3d", "#d13b4c", "#a2acc7"],
      dataLabels: { enabled: false },
      legend: {
        position: "bottom",
        fontSize: "12px",
        labels: { colors: "#64748b" }
      },
      plotOptions: {
        pie: {
          donut: {
            size: "72%"
          }
        }
      },
      tooltip: {
        y: {
          formatter: function(value) {
            return value + " data";
          }
        }
      }
    }).render();
  }
});
</script>

<?php require_once("../templates/views_bottom.php") ?>

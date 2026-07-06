<?php
require_once("config/Base.php");

function visitor_rows($query)
{
  $rows = [];
  if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
      $rows[] = $row;
    }
  }
  return $rows;
}

function visitor_count($conn, $table)
{
  $query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $table");
  $data = mysqli_fetch_assoc($query);
  return (int) $data["total"];
}

$berita_terbaru = visitor_rows(mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal_rilis DESC, id_berita DESC LIMIT 3"));
$fasilitas_unggulan = visitor_rows(mysqli_query($conn, "SELECT * FROM fasilitas ORDER BY id_fasilitas DESC LIMIT 3"));
$info_ppdb = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM informasi_pendaftaran ORDER BY id_info_ppdb DESC LIMIT 1"));
$stats = [
  ["label" => "Guru", "value" => visitor_count($conn, "data_guru")],
  ["label" => "Fasilitas", "value" => visitor_count($conn, "fasilitas")],
  ["label" => "Ekstrakurikuler", "value" => visitor_count($conn, "ekstrakurikuler")],
  ["label" => "Prestasi", "value" => visitor_count($conn, "prestasi")],
];

require_once("sections/visitor_head.php");
require_once("sections/visitor_navbar.php");
$visitor_logo = $baseURL . "assets/img/" . (!empty($data_utilities["logo"]) ? $data_utilities["logo"] : "logo.png");
$visitor_name = !empty($data_utilities["name_web"]) ? $data_utilities["name_web"] : $name_website;
?>

<main>
  <section class="relative overflow-hidden bg-kolbe-navy text-white">
    <div class="absolute inset-0 faith-pattern opacity-70"></div>
    <div class="absolute -right-24 top-20 h-72 w-72 rounded-full bg-kolbe-gold/20 blur-3xl"></div>
    <div class="absolute left-8 top-28 hidden text-[22rem] font-serif leading-none text-white/5 lg:block">✝</div>
    <div class="relative mx-auto grid min-h-[calc(100vh-80px)] max-w-7xl items-center gap-12 px-5 py-16 lg:grid-cols-[1.08fr_.92fr] lg:px-8">
      <div>
        <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm text-blue-50">
          <span class="h-2 w-2 rounded-full bg-kolbe-gold"></span>
          Sekolah Katolik berkarakter pelayanan
        </div>
        <h1 class="max-w-4xl text-4xl font-bold leading-tight md:text-6xl"><?= htmlspecialchars($visitor_name) ?></h1>
        <p class="mt-6 max-w-2xl text-lg leading-8 text-blue-100">Beranda ini merangkum profil, akademik, media, dan PPDB. Untuk informasi lengkap, gunakan menu utama di navbar.</p>
        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
          <a href="<?= $baseURL ?>visitor-page.php?p=informasi-pendaftaran" class="rounded-full bg-kolbe-gold px-6 py-3 text-center font-semibold text-kolbe-navy shadow-soft hover:bg-yellow-300">Info PPDB</a>
          <a href="<?= $baseURL ?>visitor-page.php?p=sejarah" class="rounded-full border border-white/30 px-6 py-3 text-center font-semibold text-white hover:bg-white/10">Tentang Sekolah</a>
        </div>
      </div>
      <div class="rounded-[2rem] border border-white/15 bg-white/10 p-6 shadow-soft backdrop-blur">
        <div class="rounded-[1.5rem] bg-white p-6 text-slate-800">
          <div class="flex items-center gap-4 border-b border-slate-100 pb-6">
            <img src="<?= htmlspecialchars($visitor_logo) ?>" alt="Logo <?= htmlspecialchars($visitor_name) ?>" class="h-20 w-20 rounded-2xl object-contain">
            <div>
              <div class="text-sm font-semibold uppercase tracking-[.2em] text-kolbe-blue">Ora et Labora</div>
              <div class="mt-1 text-2xl font-bold text-kolbe-navy">Beriman, Berilmu, Berbudi</div>
            </div>
          </div>
          <div class="mt-6 grid grid-cols-2 gap-4">
            <?php foreach ($stats as $stat) { ?>
              <div class="rounded-2xl bg-slate-50 p-5">
                <div class="text-3xl font-bold text-kolbe-blue"><?= $stat["value"] ?></div>
                <div class="mt-1 text-sm text-slate-500"><?= htmlspecialchars($stat["label"]) ?></div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-white px-5 py-20 lg:px-8">
    <div class="mx-auto max-w-7xl">
      <div class="grid gap-6 md:grid-cols-4">
        <a href="<?= $baseURL ?>visitor-page.php?p=sejarah" class="rounded-3xl bg-kolbe-cream p-6 hover:shadow-soft">
          <i class="bi bi-info-square text-3xl text-kolbe-gold"></i>
          <h2 class="mt-5 text-xl font-bold text-kolbe-navy">Tentang Kami</h2>
          <p class="mt-3 text-sm leading-6 text-slate-600">Sejarah, visi misi, struktur organisasi, dan fasilitas.</p>
        </a>
        <a href="<?= $baseURL ?>visitor-page.php?p=informasi-akademik" class="rounded-3xl bg-white p-6 shadow-soft">
          <i class="bi bi-journal-text text-3xl text-kolbe-gold"></i>
          <h2 class="mt-5 text-xl font-bold text-kolbe-navy">Akademik</h2>
          <p class="mt-3 text-sm leading-6 text-slate-600">Informasi akademik, guru, ekstrakurikuler, prestasi, dan dokumen.</p>
        </a>
        <a href="<?= $baseURL ?>visitor-page.php?p=berita" class="rounded-3xl bg-kolbe-cream p-6 hover:shadow-soft">
          <i class="bi bi-images text-3xl text-kolbe-gold"></i>
          <h2 class="mt-5 text-xl font-bold text-kolbe-navy">Media & Informasi</h2>
          <p class="mt-3 text-sm leading-6 text-slate-600">Berita, pengumuman, galeri foto, dan video promosi.</p>
        </a>
        <a href="<?= $baseURL ?>visitor-page.php?p=informasi-pendaftaran" class="rounded-3xl bg-white p-6 shadow-soft">
          <i class="bi bi-person-badge text-3xl text-kolbe-gold"></i>
          <h2 class="mt-5 text-xl font-bold text-kolbe-navy">Info PPDB</h2>
          <p class="mt-3 text-sm leading-6 text-slate-600">Informasi, jadwal, dan alur pendaftaran peserta didik baru.</p>
        </a>
      </div>
    </div>
  </section>

  <section class="bg-kolbe-cream px-5 py-20 lg:px-8">
    <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[.85fr_1.15fr]">
      <div class="rounded-3xl bg-kolbe-navy p-8 text-white shadow-soft">
        <span class="text-sm font-bold uppercase tracking-[.25em] text-kolbe-gold">PPDB</span>
        <h2 class="mt-4 text-3xl font-bold">Penerimaan Peserta Didik Baru</h2>
        <div class="mt-6 inline-flex rounded-full px-4 py-2 text-sm font-semibold <?= ($info_ppdb["status_buka"] ?? "Tutup") == "Buka" ? "bg-emerald-400 text-emerald-950" : "bg-slate-200 text-slate-700" ?>">
          Status: <?= htmlspecialchars($info_ppdb["status_buka"] ?? "Tutup") ?>
        </div>
        <p class="mt-6 text-blue-100">Tahun ajaran <?= htmlspecialchars($info_ppdb["tahun_ajaran"] ?? "-") ?>.</p>
        <a href="<?= $baseURL ?>visitor-page.php?p=informasi-pendaftaran" class="mt-8 inline-flex rounded-full bg-kolbe-gold px-5 py-3 font-semibold text-kolbe-navy">Lihat Detail PPDB</a>
      </div>
      <div>
        <span class="text-sm font-bold uppercase tracking-[.25em] text-kolbe-gold">Fasilitas</span>
        <h2 class="mt-4 text-3xl font-bold text-kolbe-navy">Ringkasan fasilitas sekolah.</h2>
        <div class="mt-8 grid gap-4">
          <?php foreach ($fasilitas_unggulan as $fasilitas) { ?>
            <a href="<?= $baseURL ?>visitor-page.php?p=fasilitas" class="rounded-2xl bg-white p-5 shadow-soft">
              <h3 class="font-bold text-kolbe-navy"><?= htmlspecialchars($fasilitas["nama_fasilitas"]) ?></h3>
              <p class="mt-2 text-sm text-slate-600"><?= htmlspecialchars(substr($fasilitas["deskripsi"], 0, 120)) ?><?= strlen($fasilitas["deskripsi"]) > 120 ? "..." : "" ?></p>
            </a>
          <?php } ?>
          <?php if (count($fasilitas_unggulan) == 0) { ?>
            <div class="rounded-2xl bg-white p-5 shadow-soft">Data fasilitas akan tampil setelah admin menambahkannya.</div>
          <?php } ?>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-white px-5 py-20 lg:px-8">
    <div class="mx-auto max-w-7xl">
      <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
        <div>
          <span class="text-sm font-bold uppercase tracking-[.25em] text-kolbe-gold">Berita</span>
          <h2 class="mt-4 text-3xl font-bold text-kolbe-navy">Kabar terbaru sekolah.</h2>
        </div>
        <a href="<?= $baseURL ?>visitor-page.php?p=berita" class="font-semibold text-kolbe-blue">Lihat semua berita</a>
      </div>
      <div class="mt-10 grid gap-6 md:grid-cols-3">
        <?php foreach ($berita_terbaru as $berita) { ?>
          <article class="rounded-2xl bg-slate-50 p-6">
            <h3 class="font-bold text-kolbe-navy"><?= htmlspecialchars($berita["judul_berita"]) ?></h3>
            <p class="mt-3 text-sm leading-6 text-slate-600"><?= htmlspecialchars(substr(strip_tags($berita["isi_berita"]), 0, 150)) ?>...</p>
          </article>
        <?php } ?>
        <?php if (count($berita_terbaru) == 0) { ?>
          <div class="rounded-2xl bg-slate-50 p-6 md:col-span-3">Belum ada berita yang dipublikasikan.</div>
        <?php } ?>
      </div>
    </div>
  </section>
</main>

<?php require_once("sections/visitor_footer.php"); ?>

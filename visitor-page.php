<?php
require_once("config/Base.php");
require_once __DIR__ . "/controller/rich-text.php";

function public_rows($query)
{
  $rows = [];
  if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
      $rows[] = $row;
    }
  }
  return $rows;
}

if (isset($_POST["send_contact_message"])) {
  $nama = valid($conn, $_POST["nama"]);
  $email = valid($conn, $_POST["email"]);
  $subjek = valid($conn, $_POST["subjek"]);
  $isi_pesan = valid($conn, $_POST["isi_pesan"]);
  mysqli_query($conn, "INSERT INTO kontak(nama, email, subjek, isi_pesan) VALUES('$nama', '$email', '$subjek', '$isi_pesan')");
  $_SESSION[mysqli_affected_rows($conn) > 0 ? "visitor_message_success" : "visitor_message_error"] = mysqli_affected_rows($conn) > 0 ? "Pesan berhasil dikirim." : "Pesan gagal dikirim.";
  header("Location: visitor-page.php?p=kontak-kami");
  exit();
}

$page = $_GET["p"] ?? "sejarah";
$titles = [
  "sejarah" => "Sejarah",
  "visi-dan-misi" => "Visi dan Misi",
  "struktur-organisasi" => "Struktur Organisasi",
  "fasilitas" => "Fasilitas",
  "informasi-akademik" => "Informasi Akademik",
  "kalender-akademik" => "Kalender Akademik",
  "daftar-guru" => "Daftar Guru",
  "ekstrakurikuler" => "Ekstrakurikuler",
  "prestasi" => "Prestasi",
  "unduh-dokumen" => "Unduh Dokumen",
  "berita" => "Berita",
  "pengumuman" => "Pengumuman",
  "galeri" => "Galeri",
  "video" => "Video",
  "informasi-pendaftaran" => "Informasi Pendaftaran",
  "jadwal-pendaftaran" => "Jadwal Pendaftaran",
  "alur-pendaftaran" => "Alur Pendaftaran",
  "kontak-kami" => "Kontak Kami",
];
$page_title = $titles[$page] ?? "Halaman";

require_once("sections/visitor_head.php");
require_once("sections/visitor_navbar.php");
$visitor_logo = $baseURL . "assets/img/" . (!empty($data_utilities["logo"]) ? $data_utilities["logo"] : "logo.png");
$visitor_name = !empty($data_utilities["name_web"]) ? $data_utilities["name_web"] : $name_website;
?>

<main>
  <section class="relative overflow-hidden bg-kolbe-navy px-5 py-20 text-white lg:px-8">
    <div class="absolute inset-0 faith-pattern"></div>
    <div class="relative mx-auto max-w-7xl">
      <div class="mb-4 text-sm font-bold uppercase tracking-[.25em] text-kolbe-gold"><?= htmlspecialchars($visitor_name) ?></div>
      <h1 class="text-4xl font-bold md:text-5xl"><?= htmlspecialchars($page_title) ?></h1>
      <p class="mt-5 max-w-2xl text-blue-100">Informasi resmi sekolah untuk pengunjung, orang tua, calon peserta didik, dan komunitas sekolah.</p>
    </div>
  </section>

  <section class="px-5 py-16 lg:px-8">
    <div class="mx-auto max-w-7xl">
      <?php if ($page == "sejarah") {
        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM sejarah ORDER BY id_sejarah DESC LIMIT 1")); ?>
        <div class="grid items-start gap-10 lg:grid-cols-[.9fr_1.1fr]">
          <div class="overflow-hidden rounded-3xl bg-kolbe-cream shadow-soft">
            <div class="relative h-80 bg-kolbe-navy">
              <?php if (!empty($data["foto"])) { ?>
                <img src="<?= $baseURL ?>assets/img/sejarah/<?= htmlspecialchars($data["foto"]) ?>" alt="Sejarah <?= htmlspecialchars($visitor_name) ?>" class="h-full w-full object-cover">
              <?php } else { ?>
                <div class="flex h-full items-center justify-center text-[10rem] text-white/10">✝</div>
              <?php } ?>
              <div class="absolute inset-0 bg-gradient-to-t from-kolbe-navy/80 to-transparent"></div>
              <div class="absolute bottom-6 left-6 right-6">
                <span class="rounded-full bg-kolbe-gold px-4 py-2 text-sm font-bold text-kolbe-navy">Sejarah Sekolah</span>
                <h2 class="mt-4 text-2xl font-bold text-white">Jejak pelayanan dan pendidikan</h2>
              </div>
            </div>
            <div class="grid grid-cols-3 gap-0 border-t border-white/50 text-center">
              <div class="p-5">
                <div class="text-2xl font-bold text-kolbe-blue">Iman</div>
                <div class="text-xs text-slate-500">dasar karakter</div>
              </div>
              <div class="border-x border-white/60 p-5">
                <div class="text-2xl font-bold text-kolbe-blue">Ilmu</div>
                <div class="text-xs text-slate-500">jalan bertumbuh</div>
              </div>
              <div class="p-5">
                <div class="text-2xl font-bold text-kolbe-blue">Kasih</div>
                <div class="text-xs text-slate-500">roh pelayanan</div>
              </div>
            </div>
          </div>
          <article class="rounded-3xl bg-white p-8 leading-8 text-slate-700 shadow-soft">
            <h2 class="mb-5 text-3xl font-bold text-kolbe-navy">Tentang perjalanan kami</h2>
            <?= !empty($data["konten_sejarah"]) ? nl2br(htmlspecialchars($data["konten_sejarah"])) : "Sejarah sekolah belum ditambahkan." ?>
          </article>
        </div>
      <?php } else if ($page == "visi-dan-misi") {
        $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM visi_misi ORDER BY id_visi_misi DESC LIMIT 1")); ?>
        <div class="grid gap-8 lg:grid-cols-[.8fr_1.2fr]">
          <div class="rounded-3xl bg-kolbe-navy p-8 text-white shadow-soft">
            <span class="text-sm font-bold uppercase tracking-[.25em] text-kolbe-gold">Arah Pendidikan</span>
            <h2 class="mt-4 text-3xl font-bold">Visi dan Misi</h2>
            <p class="mt-5 leading-8 text-blue-100">Nilai yang menjadi kompas dalam membentuk peserta didik yang beriman, cerdas, dan siap melayani.</p>
          </div>
          <div class="grid gap-6">
            <div class="rounded-3xl bg-white p-8 shadow-soft">
              <div class="mb-4 inline-flex rounded-full bg-kolbe-cream px-4 py-2 text-sm font-bold text-kolbe-navy">Visi</div>
              <div class="text-lg leading-8 text-slate-700 visitor-rich-text"><?= richTextHtml($data["teks_visi"] ?? null) ?: "Visi belum ditambahkan." ?></div>
            </div>
            <div class="rounded-3xl bg-white p-8 shadow-soft">
              <div class="mb-4 inline-flex rounded-full bg-kolbe-cream px-4 py-2 text-sm font-bold text-kolbe-navy">Misi</div>
              <div class="leading-8 text-slate-700 visitor-rich-text"><?= richTextHtml($data["teks_misi"] ?? null) ?: "Misi belum ditambahkan." ?></div>
            </div>
          </div>
        </div>
      <?php } else if ($page == "struktur-organisasi") {
        $rows = public_rows(mysqli_query($conn, "SELECT struktur_organisasi.*, data_guru.nama_guru FROM struktur_organisasi LEFT JOIN data_guru ON struktur_organisasi.id_guru=data_guru.id_guru ORDER BY struktur_organisasi.urutan ASC, struktur_organisasi.id_struktur ASC"));
        $levels = [];
        foreach ($rows as $row) {
          $levels[$row["urutan"]][] = $row;
        }
      ?>
        <div class="rounded-3xl bg-white p-6 shadow-soft md:p-10">
          <?php if (count($rows) > 0) { ?>
            <div class="flex flex-col items-center">
              <?php $level_index = 0; ?>
              <?php foreach ($levels as $urutan => $level_rows) { ?>
                <?php if ($level_index > 0) { ?>
                  <div class="h-10 w-px bg-slate-200"></div>
                <?php } ?>
                <div class="grid w-full gap-4 <?= count($level_rows) == 1 ? "max-w-xl grid-cols-1" : "grid-cols-1 md:grid-cols-" . min(count($level_rows), 3) ?>">
                  <?php foreach ($level_rows as $row) { ?>
                    <div class="<?= $level_index == 0 ? "bg-kolbe-navy text-white" : "bg-slate-50 text-slate-800" ?> rounded-2xl border border-slate-100 p-5 text-center shadow-sm">
                      <div class="text-sm font-semibold uppercase tracking-[.18em] <?= $level_index == 0 ? "text-kolbe-gold" : "text-kolbe-blue" ?>"><?= htmlspecialchars($row["jabatan"]) ?></div>
                      <div class="mt-2 text-xl font-bold"><?= htmlspecialchars($row["nama_guru"] ?? "-") ?></div>
                    </div>
                  <?php } ?>
                </div>
                <?php $level_index++; ?>
              <?php } ?>
            </div>
          <?php } else { ?>
            <div class="text-center text-slate-500">Struktur organisasi belum ditambahkan.</div>
          <?php } ?>
        </div>
      <?php } else if ($page == "fasilitas") {
        $rows = public_rows(mysqli_query($conn, "SELECT * FROM fasilitas ORDER BY id_fasilitas DESC")); ?>
        <div class="grid gap-6 md:grid-cols-3">
          <?php if (count($rows) > 0) { ?>
          <?php foreach ($rows as $row) {
            $foto = !empty($row["foto"]) ? $baseURL . "assets/img/fasilitas/" . $row["foto"] : $baseURL . "assets/img/logo.png"; ?>
            <article class="overflow-hidden rounded-2xl bg-white shadow-soft">
              <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($row["nama_fasilitas"]) ?>" class="h-48 w-full object-cover">
              <div class="p-6">
                <h3 class="font-bold text-kolbe-navy"><?= htmlspecialchars($row["nama_fasilitas"]) ?></h3>
                <p class="mt-3 text-sm leading-6 text-slate-600"><?= htmlspecialchars($row["deskripsi"]) ?></p>
              </div>
            </article>
          <?php } ?>
          <?php } else { ?>
            <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft md:col-span-3">Data fasilitas belum ditambahkan.</div>
          <?php } ?>
        </div>
      <?php } else if ($page == "informasi-akademik") {
        $rows = public_rows(mysqli_query($conn, "SELECT * FROM informasi_akademik ORDER BY id_akademik DESC")); ?>
        <div class="grid gap-8 lg:grid-cols-[.8fr_1.2fr]">
          <aside class="rounded-3xl bg-kolbe-navy p-8 text-white shadow-soft">
            <span class="text-sm font-bold uppercase tracking-[.25em] text-kolbe-gold">Akademik</span>
            <h2 class="mt-4 text-3xl font-bold">Informasi Akademik</h2>
            <p class="mt-5 leading-8 text-blue-100">Ringkasan kebijakan, kegiatan pembelajaran, dan informasi akademik yang perlu diketahui siswa dan orang tua.</p>
          </aside>
          <div class="grid gap-5">
            <?php if (count($rows) > 0) { ?>
              <?php foreach ($rows as $key => $row) { ?>
                <article class="rounded-2xl bg-white p-6 shadow-soft">
                  <div class="flex gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-kolbe-cream font-bold text-kolbe-navy"><?= $key + 1 ?></div>
                    <div>
                      <h3 class="text-lg font-bold text-kolbe-navy"><?= htmlspecialchars($row["judul"]) ?></h3>
                      <p class="mt-3 leading-7 text-slate-600"><?= nl2br(htmlspecialchars($row["deskripsi"])) ?></p>
                    </div>
                  </div>
                </article>
              <?php } ?>
            <?php } else { ?>
              <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft">Informasi akademik belum ditambahkan.</div>
            <?php } ?>
          </div>
        </div>
      <?php } else if ($page == "kalender-akademik") {
        require __DIR__ . "/sections/visitor_kalender.php"; ?>
      <?php } else if ($page == "daftar-guru") {
        $rows = public_rows(mysqli_query($conn, "SELECT * FROM data_guru ORDER BY nama_guru ASC")); ?>
        <div>
          <div class="mb-8 rounded-3xl bg-kolbe-cream p-8">
            <h2 class="text-3xl font-bold text-kolbe-navy">Tenaga Pendidik</h2>
            <p class="mt-3 max-w-3xl leading-7 text-slate-600">Guru-guru yang mendampingi proses belajar siswa dengan kompetensi akademik dan nilai pelayanan.</p>
          </div>
          <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <?php if (count($rows) > 0) { ?>
              <?php foreach ($rows as $row) {
                $foto = !empty($row["foto"]) ? $baseURL . "assets/img/data-guru/" . $row["foto"] : $baseURL . "assets/img/profil/default.svg"; ?>
                <article class="group overflow-hidden rounded-3xl bg-white shadow-soft">
                  <div class="bg-slate-100 p-6">
                    <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($row["nama_guru"]) ?>" class="mx-auto h-32 w-32 rounded-full object-cover ring-4 ring-white">
                  </div>
                  <div class="p-6 text-center">
                    <h3 class="font-bold text-kolbe-navy"><?= htmlspecialchars($row["nama_guru"]) ?></h3>
                    <p class="mt-2 text-sm text-kolbe-blue"><?= htmlspecialchars($row["mata_pelajaran"]) ?></p>
                    <?php if (!empty($row["nip"])) { ?><p class="mt-1 text-xs text-slate-400">NIP. <?= htmlspecialchars($row["nip"]) ?></p><?php } ?>
                  </div>
                </article>
              <?php } ?>
            <?php } else { ?>
              <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft lg:col-span-4">Data guru belum ditambahkan.</div>
            <?php } ?>
          </div>
        </div>
      <?php } else if ($page == "ekstrakurikuler") {
        $rows = public_rows(mysqli_query($conn, "SELECT ekstrakurikuler.*, data_guru.nama_guru FROM ekstrakurikuler LEFT JOIN data_guru ON ekstrakurikuler.id_guru=data_guru.id_guru ORDER BY id_ekstrakurikuler DESC")); ?>
        <div class="grid gap-6 md:grid-cols-3">
          <?php if (count($rows) > 0) { ?>
            <?php foreach ($rows as $row) {
              $foto = !empty($row["foto"]) ? $baseURL . "assets/img/ekstrakurikuler/" . $row["foto"] : $baseURL . "assets/img/logo.png"; ?>
              <article class="overflow-hidden rounded-3xl bg-white shadow-soft">
                <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($row["nama_ekstrakurikuler"]) ?>" class="h-52 w-full object-cover">
                <div class="p-6">
                  <span class="rounded-full bg-kolbe-cream px-3 py-1 text-xs font-bold text-kolbe-navy"><?= htmlspecialchars($row["jadwal"]) ?></span>
                  <h3 class="mt-4 text-xl font-bold text-kolbe-navy"><?= htmlspecialchars($row["nama_ekstrakurikuler"]) ?></h3>
                  <p class="mt-3 text-sm leading-6 text-slate-600"><?= htmlspecialchars($row["deskripsi"]) ?></p>
                  <p class="mt-4 text-sm font-semibold text-kolbe-blue">Pembina: <?= htmlspecialchars($row["nama_guru"] ?? "-") ?></p>
                </div>
              </article>
            <?php } ?>
          <?php } else { ?>
            <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft md:col-span-3">Data ekstrakurikuler belum ditambahkan.</div>
          <?php } ?>
        </div>
      <?php } else if ($page == "prestasi") {
        $rows = public_rows(mysqli_query($conn, "SELECT * FROM prestasi ORDER BY tahun DESC, id_prestasi DESC")); ?>
        <div class="grid gap-6 md:grid-cols-3">
          <?php if (count($rows) > 0) { ?>
            <?php foreach ($rows as $row) {
              $foto = !empty($row["foto"]) ? $baseURL . "assets/img/prestasi-siswa/" . $row["foto"] : $baseURL . "assets/img/logo.png"; ?>
              <article class="overflow-hidden rounded-3xl bg-white shadow-soft">
                <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($row["nama_prestasi"]) ?>" class="h-48 w-full object-cover">
                <div class="p-6">
                  <div class="flex items-center justify-between gap-3">
                    <span class="rounded-full bg-kolbe-cream px-3 py-1 text-sm font-semibold text-kolbe-navy"><?= htmlspecialchars($row["tahun"]) ?></span>
                    <span class="text-sm font-semibold text-kolbe-blue"><?= htmlspecialchars($row["tingkat"]) ?></span>
                  </div>
                  <h3 class="mt-4 font-bold text-kolbe-navy"><?= htmlspecialchars($row["nama_prestasi"]) ?></h3>
                  <p class="mt-2 text-sm text-slate-500"><?= htmlspecialchars($row["nama_siswa"]) ?></p>
                </div>
              </article>
            <?php } ?>
          <?php } else { ?>
            <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft md:col-span-3">Data prestasi belum ditambahkan.</div>
          <?php } ?>
        </div>
      <?php } else if ($page == "unduh-dokumen") {
        $rows = public_rows(mysqli_query($conn, "SELECT dokumen_akademik.*, kategori_dokumen.nama_kategori FROM dokumen_akademik LEFT JOIN kategori_dokumen ON dokumen_akademik.id_kategori=kategori_dokumen.id_kategori WHERE visibilitas='Public' AND status_publikasi='Published' ORDER BY tgl_buat DESC")); ?>
        <div class="grid gap-4">
          <?php if (count($rows) > 0) { ?>
            <?php foreach ($rows as $row) { ?>
              <a href="<?= $baseURL ?>assets/files/dokumen-akademik/<?= htmlspecialchars($row["nama_file"]) ?>" target="_blank" class="group flex flex-col justify-between gap-4 rounded-2xl bg-white p-5 shadow-soft md:flex-row md:items-center">
                <span class="flex items-start gap-4">
                  <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-kolbe-cream font-bold text-kolbe-navy"><?= htmlspecialchars($row["tipe_file"]) ?></span>
                  <span>
                    <span class="block font-bold text-kolbe-navy group-hover:text-kolbe-blue"><?= htmlspecialchars($row["judul_dokumen"]) ?></span>
                    <span class="mt-1 block text-sm text-slate-500"><?= htmlspecialchars($row["nama_kategori"] ?? "-") ?> - <?= htmlspecialchars($row["ukuran_file"]) ?> - <?= htmlspecialchars($row["total_unduhan"]) ?> unduhan</span>
                    <span class="mt-2 block text-sm leading-6 text-slate-600"><?= htmlspecialchars(substr($row["deskripsi"], 0, 140)) ?><?= strlen($row["deskripsi"]) > 140 ? "..." : "" ?></span>
                  </span>
                </span>
                <span class="rounded-full bg-kolbe-blue px-5 py-2 text-sm font-semibold text-white">Unduh</span>
              </a>
            <?php } ?>
          <?php } else { ?>
            <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft">Belum ada dokumen publik yang tersedia.</div>
          <?php } ?>
        </div>
      <?php } else if (in_array($page, ["berita", "pengumuman", "galeri", "video"])) {
        if ($page == "berita") $rows = public_rows(mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal_rilis DESC"));
        if ($page == "pengumuman") $rows = public_rows(mysqli_query($conn, "SELECT * FROM pengumuman ORDER BY tanggal DESC"));
        if ($page == "galeri") $rows = public_rows(mysqli_query($conn, "SELECT * FROM galeri ORDER BY id_galeri DESC"));
        if ($page == "video") $rows = public_rows(mysqli_query($conn, "SELECT * FROM video_promosi WHERE status_publikasi='Published' ORDER BY id_video DESC")); ?>
        <?php if ($page == "berita") { ?>
          <div class="grid gap-6 md:grid-cols-3">
            <?php if (count($rows) > 0) { ?>
              <?php foreach ($rows as $row) {
                $foto = !empty($row["foto_cover"]) ? $baseURL . "assets/img/berita/" . $row["foto_cover"] : $baseURL . "assets/img/logo.png";
                $tanggal = date_create($row["tanggal_rilis"]);
              ?>
                <article class="overflow-hidden rounded-3xl bg-white shadow-soft">
                  <img src="<?= htmlspecialchars($foto) ?>" alt="<?= htmlspecialchars($row["judul_berita"]) ?>" class="h-52 w-full object-cover">
                  <div class="p-6">
                    <span class="text-sm font-semibold text-kolbe-blue"><?= date_format($tanggal, "d M Y") ?></span>
                    <h3 class="mt-3 text-xl font-bold text-kolbe-navy"><?= htmlspecialchars($row["judul_berita"]) ?></h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600"><?= htmlspecialchars(substr(strip_tags($row["isi_berita"]), 0, 170)) ?><?= strlen(strip_tags($row["isi_berita"])) > 170 ? "..." : "" ?></p>
                  </div>
                </article>
              <?php } ?>
            <?php } else { ?>
              <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft md:col-span-3">Belum ada berita yang dipublikasikan.</div>
            <?php } ?>
          </div>
        <?php } else if ($page == "pengumuman") { ?>
          <div class="grid gap-5">
            <?php if (count($rows) > 0) { ?>
              <?php foreach ($rows as $row) {
                $tanggal = date_create($row["tanggal"]);
              ?>
                <article class="rounded-3xl bg-white p-6 shadow-soft">
                  <div class="flex flex-col justify-between gap-5 md:flex-row md:items-start">
                    <div>
                      <span class="rounded-full bg-kolbe-cream px-3 py-1 text-sm font-semibold text-kolbe-navy"><?= date_format($tanggal, "d M Y") ?></span>
                      <h3 class="mt-4 text-xl font-bold text-kolbe-navy"><?= htmlspecialchars($row["judul"]) ?></h3>
                      <p class="mt-3 leading-7 text-slate-600"><?= nl2br(htmlspecialchars($row["isi_pengumuman"])) ?></p>
                    </div>
                    <?php if (!empty($row["file_lampiran"])) { ?>
                      <a href="<?= $baseURL ?>assets/files/pengumuman/<?= htmlspecialchars($row["file_lampiran"]) ?>" target="_blank" class="shrink-0 rounded-full bg-kolbe-blue px-5 py-2 text-sm font-semibold text-white">Unduh Lampiran</a>
                    <?php } ?>
                  </div>
                </article>
              <?php } ?>
            <?php } else { ?>
              <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft">Belum ada pengumuman.</div>
            <?php } ?>
          </div>
        <?php } else if ($page == "galeri") { ?>
          <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php if (count($rows) > 0) { ?>
              <?php foreach ($rows as $row) { ?>
                <figure class="group overflow-hidden rounded-3xl bg-white shadow-soft">
                  <img src="<?= $baseURL ?>assets/img/galeri/<?= htmlspecialchars($row["file_foto"]) ?>" alt="<?= htmlspecialchars($row["judul_foto"]) ?>" class="h-72 w-full object-cover transition duration-300 group-hover:scale-105">
                  <figcaption class="p-5">
                    <h3 class="font-bold text-kolbe-navy"><?= htmlspecialchars($row["judul_foto"]) ?></h3>
                  </figcaption>
                </figure>
              <?php } ?>
            <?php } else { ?>
              <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft lg:col-span-3">Belum ada foto galeri.</div>
            <?php } ?>
          </div>
        <?php } else if ($page == "video") { ?>
          <div class="grid gap-6 md:grid-cols-3">
            <?php if (count($rows) > 0) { ?>
              <?php foreach ($rows as $row) { ?>
                <article class="rounded-3xl bg-white p-6 shadow-soft">
                  <div class="flex h-44 items-center justify-center rounded-2xl bg-kolbe-navy text-white">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white text-kolbe-blue">
                      <i class="bi bi-play-fill text-4xl"></i>
                    </span>
                  </div>
                  <h3 class="mt-5 text-xl font-bold text-kolbe-navy"><?= htmlspecialchars($row["judul_video"]) ?></h3>
                  <a href="<?= htmlspecialchars($row["link_video"]) ?>" target="_blank" class="mt-5 inline-flex rounded-full bg-kolbe-blue px-5 py-2 text-sm font-semibold text-white">Lihat Video</a>
                </article>
              <?php } ?>
            <?php } else { ?>
              <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft md:col-span-3">Belum ada video promosi.</div>
            <?php } ?>
          </div>
        <?php } ?>
      <?php } else if (in_array($page, ["informasi-pendaftaran", "jadwal-pendaftaran", "alur-pendaftaran"])) {
        if ($page == "informasi-pendaftaran") $rows = public_rows(mysqli_query($conn, "SELECT * FROM informasi_pendaftaran ORDER BY id_info_ppdb DESC"));
        if ($page == "jadwal-pendaftaran") $rows = public_rows(mysqli_query($conn, "SELECT jadwal_ppdb.*, informasi_pendaftaran.tahun_ajaran FROM jadwal_ppdb LEFT JOIN informasi_pendaftaran ON jadwal_ppdb.id_info_ppdb=informasi_pendaftaran.id_info_ppdb ORDER BY tanggal_mulai ASC"));
        if ($page == "alur-pendaftaran") $rows = public_rows(mysqli_query($conn, "SELECT alur_ppdb.*, informasi_pendaftaran.tahun_ajaran FROM alur_ppdb LEFT JOIN informasi_pendaftaran ON alur_ppdb.id_info_ppdb=informasi_pendaftaran.id_info_ppdb ORDER BY urutan ASC")); ?>
        <?php if ($page == "informasi-pendaftaran") { ?>
          <div class="grid gap-8 lg:grid-cols-[.85fr_1.15fr]">
            <aside class="rounded-3xl bg-kolbe-navy p-8 text-white shadow-soft">
              <span class="text-sm font-bold uppercase tracking-[.25em] text-kolbe-gold">PPDB</span>
              <h2 class="mt-4 text-3xl font-bold">Informasi Pendaftaran</h2>
              <p class="mt-5 leading-8 text-blue-100">Pantau status penerimaan dan persyaratan yang perlu disiapkan calon peserta didik.</p>
              <a href="visitor-page.php?p=jadwal-pendaftaran" class="mt-8 inline-flex rounded-full bg-kolbe-gold px-5 py-3 font-semibold text-kolbe-navy">Lihat Jadwal</a>
            </aside>
            <div class="grid gap-5">
              <?php if (count($rows) > 0) { ?>
                <?php foreach ($rows as $row) { ?>
                  <article class="rounded-3xl bg-white p-6 shadow-soft">
                    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                      <div>
                        <div class="text-sm font-bold uppercase tracking-[.18em] text-kolbe-blue">Tahun Ajaran</div>
                        <h3 class="mt-1 text-2xl font-bold text-kolbe-navy"><?= htmlspecialchars($row["tahun_ajaran"]) ?></h3>
                      </div>
                      <span class="rounded-full px-4 py-2 text-sm font-bold <?= $row["status_buka"] == "Buka" ? "bg-emerald-100 text-emerald-700" : "bg-red-100 text-red-700" ?>">
                        <?= htmlspecialchars($row["status_buka"]) ?>
                      </span>
                    </div>
                    <div class="mt-6 rounded-2xl bg-slate-50 p-5">
                      <h4 class="font-bold text-kolbe-navy">Syarat Pendaftaran</h4>
                      <div class="mt-3 leading-7 text-slate-600 visitor-rich-text"><?= richTextHtml($row["syarat_daftar"] ?? null) ?></div>
                    </div>
                  </article>
                <?php } ?>
              <?php } else { ?>
                <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft">Informasi pendaftaran belum tersedia.</div>
              <?php } ?>
            </div>
          </div>
        <?php } else if ($page == "jadwal-pendaftaran") { ?>
          <div class="rounded-3xl bg-white p-6 shadow-soft md:p-10">
            <?php if (count($rows) > 0) { ?>
              <div class="relative pl-8">
                <div class="absolute bottom-4 left-3 top-4 w-px bg-slate-200"></div>
                <div class="grid gap-7">
                  <?php foreach ($rows as $row) {
                    $mulai = date_create($row["tanggal_mulai"]);
                    $selesai = date_create($row["tanggal_selesai"]);
                  ?>
                    <article class="relative rounded-2xl bg-slate-50 p-6">
                      <span class="absolute -left-[34px] top-7 h-5 w-5 rounded-full border-4 border-white bg-kolbe-blue shadow"></span>
                      <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                        <div>
                          <span class="text-sm font-semibold text-kolbe-blue"><?= htmlspecialchars($row["tahun_ajaran"] ?? "-") ?></span>
                          <h3 class="mt-1 text-xl font-bold text-kolbe-navy"><?= htmlspecialchars($row["nama_kegiatan"]) ?></h3>
                        </div>
                        <div class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-slate-600">
                          <?= date_format($mulai, "d M Y") ?> - <?= date_format($selesai, "d M Y") ?>
                        </div>
                      </div>
                    </article>
                  <?php } ?>
                </div>
              </div>
            <?php } else { ?>
              <div class="text-center text-slate-600">Jadwal pendaftaran belum tersedia.</div>
            <?php } ?>
          </div>
        <?php } else if ($page == "alur-pendaftaran") { ?>
          <div class="grid gap-6 md:grid-cols-3">
            <?php if (count($rows) > 0) { ?>
              <?php foreach ($rows as $row) { ?>
                <article class="rounded-3xl bg-white p-6 shadow-soft">
                  <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-kolbe-navy text-xl font-bold text-kolbe-gold"><?= htmlspecialchars($row["urutan"]) ?></div>
                  <span class="mt-5 block text-sm font-semibold text-kolbe-blue"><?= htmlspecialchars($row["tahun_ajaran"] ?? "-") ?></span>
                  <h3 class="mt-2 text-xl font-bold text-kolbe-navy"><?= htmlspecialchars($row["langkah"]) ?></h3>
                  <p class="mt-3 leading-7 text-slate-600"><?= nl2br(htmlspecialchars($row["deskripsi"])) ?></p>
                </article>
              <?php } ?>
            <?php } else { ?>
              <div class="rounded-3xl bg-white p-8 text-slate-600 shadow-soft md:col-span-3">Alur pendaftaran belum tersedia.</div>
            <?php } ?>
          </div>
        <?php } ?>
      <?php } else if ($page == "kontak-kami") { ?>
        <div class="grid gap-10 lg:grid-cols-[.9fr_1.1fr]">
          <div class="space-y-6">
            <div class="rounded-3xl bg-kolbe-navy p-8 text-white shadow-soft">
              <span class="text-sm font-bold uppercase tracking-[.25em] text-kolbe-gold">Kontak Sekolah</span>
              <h2 class="mt-4 text-3xl font-bold">Hubungi Kami</h2>
              <p class="mt-5 leading-8 text-blue-100">Kami siap membantu pertanyaan seputar profil sekolah, kegiatan akademik, dan penerimaan peserta didik baru.</p>
              <div class="mt-8 grid gap-4">
                <div class="rounded-2xl bg-white/10 p-4">
                  <div class="text-sm font-semibold text-kolbe-gold">Alamat</div>
                  <div class="mt-1 text-blue-50">Jl. Pendidikan Katolik, <?= htmlspecialchars($visitor_name) ?></div>
                </div>
                <div class="rounded-2xl bg-white/10 p-4">
                  <div class="text-sm font-semibold text-kolbe-gold">Email</div>
                  <div class="mt-1 text-blue-50">info@stkolbe.sch.id</div>
                </div>
                <div class="rounded-2xl bg-white/10 p-4">
                  <div class="text-sm font-semibold text-kolbe-gold">Layanan</div>
                  <div class="mt-1 text-blue-50">Senin - Jumat, 08.00 - 14.00</div>
                </div>
              </div>
            </div>
            <div class="overflow-hidden rounded-3xl bg-white shadow-soft">
              <div class="border-b border-slate-100 p-5">
                <h3 class="font-bold text-kolbe-navy">Lokasi Sekolah</h3>
                <p class="mt-1 text-sm text-slate-500">Gunakan peta untuk mencari rute menuju sekolah.</p>
              </div>
              <iframe
                title="Lokasi <?= htmlspecialchars($visitor_name) ?>"
                src="https://www.google.com/maps?q=<?= urlencode($visitor_name) ?>&output=embed"
                class="h-80 w-full border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
          <form action="" method="post" class="h-fit self-start rounded-3xl bg-white p-8 shadow-soft">
            <div class="mb-7">
              <span class="text-sm font-bold uppercase tracking-[.25em] text-kolbe-gold">Form Pesan</span>
              <h3 class="mt-3 text-2xl font-bold text-kolbe-navy">Kirim pesan kepada kami</h3>
              <p class="mt-3 text-sm leading-6 text-slate-500">Isi data dengan benar agar pihak sekolah dapat menghubungi kembali bila diperlukan.</p>
            </div>
            <?php if (isset($_SESSION["visitor_message_success"])) { ?><div class="mb-5 rounded-xl bg-emerald-50 p-3 text-emerald-700"><?= $_SESSION["visitor_message_success"] ?></div><?php unset($_SESSION["visitor_message_success"]); } ?>
            <?php if (isset($_SESSION["visitor_message_error"])) { ?><div class="mb-5 rounded-xl bg-red-50 p-3 text-red-700"><?= $_SESSION["visitor_message_error"] ?></div><?php unset($_SESSION["visitor_message_error"]); } ?>
            <div class="grid gap-5">
              <div class="grid gap-5 md:grid-cols-2">
                <div>
                  <label for="nama" class="mb-2 block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                  <input type="text" name="nama" id="nama" placeholder="Nama anda" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none transition focus:border-kolbe-blue focus:ring-4 focus:ring-blue-50" required>
                </div>
                <div>
                  <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                  <input type="email" name="email" id="email" placeholder="nama@email.com" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none transition focus:border-kolbe-blue focus:ring-4 focus:ring-blue-50" required>
                </div>
              </div>
              <div>
                <label for="subjek" class="mb-2 block text-sm font-semibold text-slate-700">Subjek</label>
                <input type="text" name="subjek" id="subjek" placeholder="Topik pesan" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none transition focus:border-kolbe-blue focus:ring-4 focus:ring-blue-50" required>
              </div>
              <div>
                <label for="isi_pesan" class="mb-2 block text-sm font-semibold text-slate-700">Pesan</label>
                <textarea name="isi_pesan" id="isi_pesan" rows="6" placeholder="Tulis pesan anda..." class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none transition focus:border-kolbe-blue focus:ring-4 focus:ring-blue-50" required></textarea>
              </div>
              <button type="submit" name="send_contact_message" class="rounded-full bg-kolbe-blue px-6 py-3 font-semibold text-white shadow-soft transition hover:bg-kolbe-navy">Kirim Pesan</button>
            </div>
          </form>
        </div>
      <?php } ?>
    </div>
  </section>
</main>

<?php require_once("sections/visitor_footer.php"); ?>

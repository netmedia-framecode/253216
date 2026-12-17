<body class="bg-slate-50 text-slate-800 antialiased">
  <?php
  $visitor_logo = $baseURL . "assets/img/" . (!empty($data_utilities["logo"]) ? $data_utilities["logo"] : "logo.png");
  $visitor_name = !empty($data_utilities["name_web"]) ? $data_utilities["name_web"] : $name_website;
  ?>
  <header class="sticky top-0 z-50 border-b border-white/40 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex h-20 w-full max-w-[1760px] items-center justify-between px-4 sm:px-6 lg:px-10 2xl:px-12">
      <a href="<?= $baseURL ?>" class="flex items-center gap-3">
        <img src="<?= htmlspecialchars($visitor_logo) ?>" alt="Logo <?= htmlspecialchars($visitor_name) ?>" class="h-12 w-12 rounded-lg object-contain">
        <span class="leading-tight">
          <span class="block text-sm font-bold uppercase tracking-wide text-kolbe-navy"><?= htmlspecialchars($visitor_name) ?></span>
          <span class="block text-xs text-slate-500">Iman, ilmu, dan pelayanan</span>
        </span>
      </a>

      <div class="hidden items-center gap-2 text-sm font-medium text-slate-600 lg:flex">
        <a href="<?= $baseURL ?>" class="rounded-full px-4 py-2 hover:bg-blue-50 hover:text-kolbe-blue">Beranda</a>

        <div class="nav-group relative">
          <button class="inline-flex items-center gap-2 rounded-full px-4 py-2 hover:bg-blue-50 hover:text-kolbe-blue">
            Tentang Kami
          </button>
          <div class="nav-dropdown invisible absolute left-0 top-full w-64 translate-y-3 rounded-2xl border border-slate-100 bg-white p-3 opacity-0 shadow-soft transition">
            <a href="<?= $baseURL ?>visitor-page.php?p=sejarah" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Sejarah</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=visi-dan-misi" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Visi dan Misi</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=struktur-organisasi" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Struktur Organisasi</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=fasilitas" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Fasilitas</a>
          </div>
        </div>

        <div class="nav-group relative">
          <button class="inline-flex items-center gap-2 rounded-full px-4 py-2 hover:bg-blue-50 hover:text-kolbe-blue">
            Akademik
          </button>
          <div class="nav-dropdown invisible absolute left-0 top-full w-64 translate-y-3 rounded-2xl border border-slate-100 bg-white p-3 opacity-0 shadow-soft transition">
            <a href="<?= $baseURL ?>visitor-page.php?p=informasi-akademik" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Informasi Akademik</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=kalender-akademik" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Kalender Akademik</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=daftar-guru" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Daftar Guru</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=ekstrakurikuler" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Ekstrakurikuler</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=prestasi" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Prestasi</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=unduh-dokumen" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Unduh Dokumen</a>
          </div>
        </div>

        <div class="nav-group relative">
          <button class="inline-flex items-center gap-2 rounded-full px-4 py-2 hover:bg-blue-50 hover:text-kolbe-blue">
            Media & Informasi
          </button>
          <div class="nav-dropdown invisible absolute left-0 top-full w-56 translate-y-3 rounded-2xl border border-slate-100 bg-white p-3 opacity-0 shadow-soft transition">
            <a href="<?= $baseURL ?>visitor-page.php?p=berita" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Berita</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=pengumuman" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Pengumuman</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=galeri" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Galeri</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=video" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Video</a>
          </div>
        </div>

        <div class="nav-group relative">
          <button class="inline-flex items-center gap-2 rounded-full px-4 py-2 hover:bg-blue-50 hover:text-kolbe-blue">
            Info PPDB
          </button>
          <div class="nav-dropdown invisible absolute left-0 top-full w-64 translate-y-3 rounded-2xl border border-slate-100 bg-white p-3 opacity-0 shadow-soft transition">
            <a href="<?= $baseURL ?>visitor-page.php?p=informasi-pendaftaran" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Informasi Pendaftaran</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=jadwal-pendaftaran" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Jadwal Pendaftaran</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=alur-pendaftaran" class="block rounded-xl px-4 py-3 hover:bg-slate-50">Alur Pendaftaran</a>
          </div>
        </div>

        <a href="<?= $baseURL ?>visitor-page.php?p=kontak-kami" class="inline-flex items-center gap-2 rounded-full px-4 py-2 hover:bg-blue-50 hover:text-kolbe-blue">
          Kontak Kami
        </a>
      </div>

      <div class="flex items-center gap-3">
        <a href="<?= $baseURL ?>auth/" class="hidden rounded-full border border-kolbe-blue px-4 py-2 text-sm font-semibold text-kolbe-blue hover:bg-blue-50 md:inline-flex">Login</a>
        <a href="<?= $baseURL ?>visitor-page.php?p=informasi-pendaftaran" class="rounded-full bg-kolbe-blue px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-kolbe-navy">PPDB</a>
      </div>
    </nav>

    <details class="border-t border-slate-100 bg-white px-5 py-3 lg:hidden">
      <summary class="cursor-pointer text-sm font-semibold text-kolbe-navy">Menu Website</summary>
      <div class="mt-4 grid gap-4 pb-3 text-sm">
        <a href="<?= $baseURL ?>" class="font-semibold">Beranda</a>
        <div>
          <div class="font-bold">Tentang Kami</div>
          <div class="mt-2 grid gap-2 pl-4 text-slate-600">
            <a href="<?= $baseURL ?>visitor-page.php?p=sejarah">Sejarah</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=visi-dan-misi">Visi dan Misi</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=struktur-organisasi">Struktur Organisasi</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=fasilitas">Fasilitas</a>
          </div>
        </div>
        <div>
          <div class="font-bold">Akademik</div>
          <div class="mt-2 grid gap-2 pl-4 text-slate-600">
            <a href="<?= $baseURL ?>visitor-page.php?p=informasi-akademik">Informasi Akademik</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=kalender-akademik">Kalender Akademik</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=daftar-guru">Daftar Guru</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=ekstrakurikuler">Ekstrakurikuler</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=prestasi">Prestasi</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=unduh-dokumen">Unduh Dokumen</a>
          </div>
        </div>
        <div>
          <div class="font-bold">Media & Informasi</div>
          <div class="mt-2 grid gap-2 pl-4 text-slate-600">
            <a href="<?= $baseURL ?>visitor-page.php?p=berita">Berita</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=pengumuman">Pengumuman</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=galeri">Galeri</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=video">Video</a>
          </div>
        </div>
        <div>
          <div class="font-bold">Info PPDB</div>
          <div class="mt-2 grid gap-2 pl-4 text-slate-600">
            <a href="<?= $baseURL ?>visitor-page.php?p=informasi-pendaftaran">Informasi Pendaftaran</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=jadwal-pendaftaran">Jadwal Pendaftaran</a>
            <a href="<?= $baseURL ?>visitor-page.php?p=alur-pendaftaran">Alur Pendaftaran</a>
          </div>
        </div>
        <a href="<?= $baseURL ?>visitor-page.php?p=kontak-kami" class="font-bold">Kontak Kami</a>
      </div>
    </details>
  </header>

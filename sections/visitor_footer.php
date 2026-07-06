  <footer class="bg-kolbe-navy text-white">
    <?php
    $visitor_logo = $baseURL . "assets/img/" . (!empty($data_utilities["logo"]) ? $data_utilities["logo"] : "logo.png");
    $visitor_name = !empty($data_utilities["name_web"]) ? $data_utilities["name_web"] : $name_website;
    ?>
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-12 md:grid-cols-4 lg:px-8">
      <div class="md:col-span-2">
        <div class="flex items-center gap-3">
          <img src="<?= htmlspecialchars($visitor_logo) ?>" alt="Logo <?= htmlspecialchars($visitor_name) ?>" class="h-12 w-12 rounded-lg bg-white object-contain p-1">
          <div>
            <div class="font-bold"><?= htmlspecialchars($visitor_name) ?></div>
            <div class="text-sm text-blue-100">Bertumbuh dalam iman, ilmu, dan karakter.</div>
          </div>
        </div>
        <p class="mt-5 max-w-xl text-sm leading-6 text-blue-100">Sekolah swasta Katolik yang membentuk peserta didik menjadi pribadi berintegritas, peduli, dan siap melayani sesama.</p>
      </div>
      <div>
        <h3 class="font-semibold">Menu</h3>
        <div class="mt-4 grid gap-2 text-sm text-blue-100">
          <a href="<?= $baseURL ?>visitor-page.php?p=sejarah" class="hover:text-white">Tentang Kami</a>
          <a href="<?= $baseURL ?>visitor-page.php?p=informasi-akademik" class="hover:text-white">Akademik</a>
          <a href="<?= $baseURL ?>visitor-page.php?p=berita" class="hover:text-white">Media & Informasi</a>
          <a href="<?= $baseURL ?>visitor-page.php?p=informasi-pendaftaran" class="hover:text-white">Info PPDB</a>
          <a href="<?= $baseURL ?>visitor-page.php?p=kontak-kami" class="hover:text-white">Kontak Kami</a>
        </div>
      </div>
      <div>
        <h3 class="font-semibold">Kontak</h3>
        <div class="mt-4 space-y-2 text-sm text-blue-100">
          <p>Jl. Pendidikan Katolik</p>
          <p>SMA St. Maximilianus Kolbe</p>
          <p>info@stkolbe.sch.id</p>
        </div>
      </div>
    </div>
    <div class="border-t border-white/10 px-5 py-5 text-center text-xs text-blue-100">
      Copyright &copy; <?= date("Y") ?> <?= htmlspecialchars($visitor_name) ?>.
    </div>
  </footer>
</body>

</html>

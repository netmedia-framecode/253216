<?php
$agendaRows = public_rows($conn->query('SELECT nama_kegiatan, tanggal_mulai, tanggal_selesai, keterangan
  FROM kalender_akademik ORDER BY tanggal_mulai DESC, id DESC'));
$timezone = new DateTimeZone('Asia/Makassar');
$today = new DateTimeImmutable('today', $timezone);
$months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$currentMonth = '';
?>

<h2 class="mb-6 text-3xl font-bold text-kolbe-navy">Jadwal Kegiatan</h2>

<?php if (!$agendaRows) { ?>
  <div class="rounded-3xl border border-slate-100 bg-white p-10 text-center shadow-soft">
    <h3 class="text-lg font-bold text-kolbe-navy">Tidak Ada Agenda</h3>
    <p class="mt-2 text-slate-500">Belum ada data kalender akademik yang ditambahkan.</p>
  </div>
<?php } else { ?>
  <div class="relative overflow-hidden rounded-3xl border border-slate-100 bg-white p-6 shadow-soft md:p-12">
    <div class="absolute inset-y-0 left-8 w-px bg-slate-200 md:left-1/2"></div>
    <div class="space-y-8 md:space-y-12">
      <?php foreach ($agendaRows as $agenda) {
        $start = new DateTimeImmutable($agenda['tanggal_mulai'], $timezone);
        $end = new DateTimeImmutable($agenda['tanggal_selesai'], $timezone);
        $monthKey = $start->format('Y-m');
        $days = $start->diff($end)->days + 1;
        if ($today < $start) {
          $status = 'Akan Datang';
          $badge = 'bg-blue-100 text-blue-700';
          $border = 'border-l-blue-500';
        } elseif ($today <= $end) {
          $status = 'Sedang Berlangsung';
          $badge = 'bg-green-100 text-green-700';
          $border = 'border-l-green-500';
        } else {
          $status = 'Selesai';
          $badge = 'bg-slate-100 text-slate-600';
          $border = 'border-l-slate-300';
        }

        if ($monthKey !== $currentMonth) {
          $currentMonth = $monthKey; ?>
          <div class="relative pl-6 md:pl-0 md:text-center">
            <span class="inline-block rounded-full border border-slate-200 bg-white px-6 py-2 text-sm font-bold uppercase tracking-wider text-kolbe-navy shadow-sm">
              <?= $months[$start->format('n')] . ' ' . $start->format('Y') ?>
            </span>
          </div>
        <?php } ?>

        <div class="relative flex flex-col gap-3 pl-7 md:flex-row md:items-center md:justify-between md:gap-6 md:pl-0">
          <span class="absolute left-2 top-2 h-4 w-4 -translate-x-1/2 rounded-full border-4 border-kolbe-blue bg-white md:left-1/2 md:top-auto"></span>
          <div class="font-bold text-kolbe-navy md:w-5/12 md:text-right">
            <time datetime="<?= $start->format('Y-m-d') ?>"><?= $start->format('d') . ' ' . $months[$start->format('n')] ?></time>
            <?php if ($days > 1) { ?>
              <span class="text-slate-500">–</span>
              <time datetime="<?= $end->format('Y-m-d') ?>"><?= $end->format('d') . ' ' . $months[$end->format('n')] . ($end->format('Y') !== $start->format('Y') ? ' ' . $end->format('Y') : '') ?></time>
            <?php } ?>
          </div>
          <article class="rounded-2xl border border-l-4 border-slate-100 <?= $border ?> bg-white p-5 shadow-sm md:w-5/12">
            <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
              <span class="rounded-full px-3 py-1 text-xs font-bold <?= $badge ?>"><?= $status ?></span>
              <span class="text-xs text-slate-500"><?= $days ?> Hari</span>
            </div>
            <h3 class="text-lg font-bold text-kolbe-navy"><?= htmlspecialchars($agenda['nama_kegiatan']) ?></h3>
            <?php if ($agenda['keterangan'] !== null && $agenda['keterangan'] !== '') { ?>
              <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600"><?= htmlspecialchars($agenda['keterangan']) ?></p>
            <?php } ?>
          </article>
        </div>
      <?php } ?>
    </div>
  </div>
<?php } ?>

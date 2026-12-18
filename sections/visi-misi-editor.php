<?php if (isset($visiMisiFormError)) { ?>
  <div class="alert alert-danger" role="alert"><?= htmlspecialchars($visiMisiFormError) ?></div>
<?php } ?>
<?php
$richTextFields = [
  'teks_visi' => ['label' => 'Visi', 'rows' => 5, 'placeholder' => 'Masukkan visi sekolah'],
  'teks_misi' => ['label' => 'Misi', 'rows' => 8, 'placeholder' => 'Masukkan misi sekolah'],
];
$richTextValues = $visiMisiForm ?? [];
require __DIR__ . '/rich-text-editor.php';

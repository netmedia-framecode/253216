<?php
$richTextFields = [
  'syarat_daftar' => ['label' => 'Syarat Daftar', 'rows' => 8, 'placeholder' => 'Masukkan syarat pendaftaran'],
];
$richTextValues = $registrationForm ?? [];
require __DIR__ . '/rich-text-editor.php';

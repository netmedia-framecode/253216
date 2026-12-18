<?php $editorAssets = htmlspecialchars($baseURL . 'assets/ckeditor5/49.3.1/'); ?>
<link rel="stylesheet" href="<?= $editorAssets ?>rich-text-editor.css">
<style>
  [data-rich-text-form] .ck-editor__editable_inline { min-height: 14rem; }
  [data-rich-text-form] .rich-text-short .ck-editor__editable_inline { min-height: 10rem; }
</style>
<script type="module" src="<?= $editorAssets ?>rich-text-editor.js"></script>

<?php foreach ($richTextFields as $field => $settings) { ?>
  <div class="mb-3<?= $settings['rows'] <= 5 ? ' rich-text-short' : '' ?>">
    <label for="<?= $field ?>" id="<?= $field ?>_label" class="form-label"><?= $settings['label'] ?></label>
    <textarea name="<?= $field ?>" id="<?= $field ?>" class="form-control" rows="<?= $settings['rows'] ?>" placeholder="<?= $settings['placeholder'] ?>" required><?= htmlspecialchars(richTextHtml($richTextValues[$field] ?? null)) ?></textarea>
    <div class="mt-1 text-danger" id="<?= $field ?>_error" role="alert" hidden><?= $settings['label'] ?> wajib diisi.</div>
  </div>
<?php } ?>

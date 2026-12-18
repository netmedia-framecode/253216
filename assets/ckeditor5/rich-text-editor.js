// Build with esbuild --bundle --minify --format=esm and ckeditor5@49.3.1.
import {
  BlockQuote, Bold, ClassicEditor, Essentials, Heading, Italic, List, Paragraph, Underline
} from 'ckeditor5';
import indonesian from 'ckeditor5/translations/id.js';
import 'ckeditor5/ckeditor5.css';

const form = document.querySelector('[data-rich-text-form]');
const editors = new Map();

for (const field of form.querySelectorAll('textarea')) {
  ClassicEditor.create({
    attachTo: field,
    licenseKey: 'GPL',
    language: 'id',
    translations: [indonesian],
    plugins: [Essentials, Paragraph, Heading, Bold, Italic, Underline, List, BlockQuote],
    toolbar: [
      'undo', 'redo', '|', 'heading', '|', 'bold', 'italic', 'underline', '|',
      'bulletedList', 'numberedList', 'blockQuote'
    ],
    heading: {
      options: [
        { model: 'paragraph', title: 'Paragraf', class: 'ck-heading_paragraph' },
        { model: 'heading1', view: 'h3', title: 'Judul', class: 'ck-heading_heading1' },
        { model: 'heading2', view: 'h4', title: 'Subjudul', class: 'ck-heading_heading2' }
      ]
    },
    root: { placeholder: field.placeholder }
  }).then(editor => {
    field.required = false;
    const editable = editor.ui.getEditableElement();
    const label = field.labels[0];
    const error = document.getElementById(field.id + '_error');
    editable.setAttribute('aria-labelledby', label.id);
    editable.setAttribute('aria-describedby', error.id);
    editable.setAttribute('aria-required', 'true');
    label.addEventListener('click', () => editor.editing.view.focus());
    editor.model.document.on('change:data', () => { error.hidden = true; });
    editors.set(field, { editor, error });
  }).catch(error => {
    console.error('CKEditor gagal dimuat:', error);
  });
}

form.addEventListener('submit', event => {
  for (const { editor, error } of editors.values()) {
    if (!editor.getData().trim()) {
      event.preventDefault();
      error.hidden = false;
      editor.editing.view.focus();
      return;
    }
  }
});

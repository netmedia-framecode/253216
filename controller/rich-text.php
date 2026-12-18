<?php

const RICH_TEXT_HTML_MARKER = '<!-- ckeditor -->';

function cleanRichTextHtml(string $html): string
{
  if ($html === '') {
    return '';
  }

  $document = new DOMDocument();
  $document->loadHTML('<!doctype html><meta charset="UTF-8"><body>' . $html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
  $body = $document->getElementsByTagName('body')->item(0);

  // Rebuild only the elements produced by the editor. No input attributes are copied.
  $allowed = ['p', 'br', 'strong', 'em', 'u', 'h3', 'h4', 'ul', 'ol', 'li', 'blockquote'];
  $discard = ['script', 'style', 'template', 'iframe', 'svg', 'math'];
  $render = static function (DOMNode $node) use (&$render, $allowed, $discard): string {
    if ($node instanceof DOMText) {
      return htmlspecialchars($node->data, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    if (!$node instanceof DOMElement || in_array($node->tagName, $discard, true)) {
      return '';
    }
    if ($node->tagName === 'br') {
      return '<br>';
    }

    $content = '';
    foreach ($node->childNodes as $child) {
      $content .= $render($child);
    }
    $tag = $node->tagName;
    return in_array($tag, $allowed, true) ? "<$tag>$content</$tag>" : $content;
  };

  return $body ? $render($body) : '';
}

function richTextHtml(?string $content): string
{
  $content ??= '';
  if (str_starts_with($content, RICH_TEXT_HTML_MARKER)) {
    return cleanRichTextHtml(substr($content, strlen(RICH_TEXT_HTML_MARKER)));
  }

  // Older entries use line breaks or store <br> as text.
  $text = preg_replace('~(?:<br\s*/?>|&(?:amp;)*lt;br\s*/?&(?:amp;)*gt;)(?:\r\n|\r|\n)?~i', "\n", $content);
  $lines = preg_split('/\r\n|\r|\n/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
  if (count($lines) > 1) {
    $items = [];
    foreach ($lines as $index => $line) {
      if (!preg_match('/^\s*(\d+)[.)]\s+(.+)$/', $line, $match) || (int) $match[1] !== $index + 1) {
        break;
      }
      $items[] = '<li>' . htmlspecialchars($match[2], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</li>';
    }
    if (count($items) === count($lines)) {
      return '<ol>' . implode('', $items) . '</ol>';
    }
  }

  return nl2br(htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
}

function richTextPlainText(string $html): string
{
  $withBreaks = preg_replace('#</(?:p|h3|h4|li|blockquote)>|<br\s*/?>#i', "\n", $html);
  $text = html_entity_decode(strip_tags($withBreaks), ENT_QUOTES | ENT_HTML5, 'UTF-8');
  return trim(str_replace("\u{00A0}", ' ', $text));
}

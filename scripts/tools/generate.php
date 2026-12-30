<?php

declare(strict_types=1);

// Generate the PDF of an HTML content with a version of Html2Pdf. LOGO is replaced by the path of an image.
// If Html2Pdf refuses the content, the PDF contains the error.
// Usage: php generate.php <library folder> <html> <pdf to create>

error_reporting(E_ALL & ~E_DEPRECATED);

[, $library, $html, $target] = $argv;

require $library . '/vendor/autoload.php';
require dirname(__DIR__) . '/lib/create-document.php';

$html = str_replace('LOGO', $library . '/examples/res/logo.gif', $html);
if (!str_contains($html, '<page')) {
    $html = '<page>' . $html . '</page>';
}

try {
    $html2pdf = createDocument();
    $html2pdf->writeHTML($html);
    $content = $html2pdf->output('document.pdf', 'S');
} catch (Throwable $e) {
    $html2pdf = createDocument();
    $html2pdf->writeHTML('<page>' . htmlspecialchars(get_class($e) . ': ' . $e->getMessage()) . '</page>');
    $content = $html2pdf->output('document.pdf', 'S');
}

file_put_contents($target, $content);

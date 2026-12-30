<?php

declare(strict_types=1);

// Give the position, in mm, of everything that is drawn for an HTML content: texts, images and rectangles.
// An alignment is checked with these numbers, not with the eyes. Only for the standard fonts (helvetica, times, courier).
// Usage: php scripts/tools/measure.php <html> [<library folder>]

error_reporting(E_ALL & ~E_DEPRECATED);

$library = realpath($argv[2] ?? __DIR__ . '/../../html2pdf');
require $library . '/vendor/autoload.php';
require dirname(__DIR__) . '/lib/create-document.php';

$html2pdf = createDocument();
$pdf = $html2pdf->getTcpdf();
$pdf->setCompression(false);
$html2pdf->writeHTML('<page>' . str_replace('LOGO', $library . '/examples/res/logo.gif', $argv[1]) . '</page>');
$pageHeight = $pdf->getPageHeight();

// TCPDF forgets its fonts when it creates the PDF
$fonts = [];
foreach ((new ReflectionProperty(TCPDF::class, 'fonts'))->getValue($pdf) as $font) {
    $fonts[$font['i']] = $font['cw'];
}

$content = $html2pdf->output('document.pdf', 'S');

$mm = 25.4 / 72;
$show = static function (string $type, float $left, float $right, float $top, string $detail) use ($pageHeight): void {
    printf("%-9s x %7.2f > %7.2f   y %7.2f   %s\n", $type, $left, $right, $pageHeight - $top, $detail);
};

$number = '(-?[\d.]+)';
$pattern = "/$number Tw|\/F(\d+) $number Tf|BT $number $number Td \[\((.*)\)\] TJ|"
    . "q $number 0 0 $number $number $number cm \/I|$number $number $number $number re/";
preg_match_all($pattern, $content, $matches, PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL);

$spacing = 0.;
$size = 10.;
$widths = [];
foreach ($matches as $match) {
    if (($match[1] ?? null) !== null) {
        $spacing = (float) $match[1];
        continue;
    }

    if (($match[2] ?? null) !== null) {
        $widths = $fonts[(int) $match[2]];
        $size = (float) $match[3];
        continue;
    }

    if (($match[6] ?? null) !== null) {
        $text = stripslashes($match[6]);
        $width = 0.;
        foreach (str_split($text) as $character) {
            $width += ($widths[ord($character)] ?? 0) * $size / 1000;
        }
        $width += $spacing * substr_count($text, ' ');
        $left = (float) $match[4];
        $show('text', $left * $mm, ($left + $width) * $mm, (float) $match[5] * $mm, sprintf('spacing %.3f  "%s"', $spacing * $mm, $text));
        continue;
    }

    if (($match[7] ?? null) !== null) {
        $left = (float) $match[9];
        $show('image', $left * $mm, ($left + (float) $match[7]) * $mm, (float) $match[10] * $mm, '');
        continue;
    }

    $left = (float) $match[11];
    $show('rectangle', $left * $mm, ($left + (float) $match[13]) * $mm, (float) $match[12] * $mm, sprintf('height %.2f', abs((float) $match[14]) * $mm));
}

<?php

declare(strict_types=1);

// Check the end of the lines and the width of the spaces in random justified texts, with inline tags, images and &nbsp;.
// The same seed gives the same texts: two versions of the library can be compared.
// Usage: php scripts/tools/check-justified-lines.php [<library folder>] [<number of texts>] [<seed>]

const TAGS = ['a href="#a"', 'b', 'i', 'u', 'span', 'del', 'small', 'big', 'code', 'sub', 'label', 'font'];
const TOLERANCE = 0.1; // in mm
const MARGIN = 5.;     // left margin of the page, in mm
const MM = 25.4 / 72;

error_reporting(E_ALL & ~E_DEPRECATED);

$library = realpath($argv[1] ?? __DIR__ . '/../../html2pdf');
$nbTexts = (int) ($argv[2] ?? 1000);
mt_srand((int) ($argv[3] ?? 7));

require $library . '/vendor/autoload.php';
require dirname(__DIR__) . '/lib/create-document.php';

function getRandomText(string $image): string
{
    $html = '';
    $nbWords = mt_rand(8, 40);
    for ($index = 0; $index < $nbWords; $index++) {
        $word = '';
        $length = mt_rand(1, 9);
        for ($letter = 0; $letter < $length; $letter++) {
            $word .= chr(mt_rand(97, 122));
        }

        // sometimes, there is no space before a tag or an image
        $space = ' ';
        if (($index === 0) || (mt_rand(0, 5) === 0)) {
            $space = '';
        }

        $type = mt_rand(0, 19);
        if ($type < 5) {
            $tag = TAGS[array_rand(TAGS)];
            $end = ['', ' word'][mt_rand(0, 1)];
            // the spaces of a code tag do not cut the line: with two words, it can be larger than the block
            if ($tag === 'code') {
                $end = '';
            }
            $html .= $space . '<' . $tag . '>' . $word . $end . '</' . strtok($tag, ' ') . '>';
            continue;
        }
        if ($type === 5) {
            $html .= $space . sprintf($image, mt_rand(4, 25));
            continue;
        }
        if ($type === 6) {
            $html .= $space . $word . '&nbsp;x';
            continue;
        }
        $html .= ' ' . $word;
    }

    return $html;
}

/**
 * Texts and images of the document, in the order of their drawing: position of their start and of their end, in mm
 */
function getElements(object $html2pdf): array
{
    $pdf = $html2pdf->getTcpdf();
    $fonts = [];
    foreach ((new ReflectionProperty(TCPDF::class, 'fonts'))->getValue($pdf) as $font) {
        $fonts[$font['i']] = $font['cw'];
    }

    $pattern = '/([\d.]+) Tw|\/F(\d+) ([\d.]+) Tf|BT ([\d.]+) [\d.]+ Td \[\((.*)\)\] TJ|q ([\d.]+) 0 0 [\d.]+ ([\d.]+) [\d.]+ cm \/I/';
    preg_match_all($pattern, $html2pdf->output('document.pdf', 'S'), $matches, PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL);

    $elements = [];
    $spacing = 0.;
    $size = 10.;
    $widths = [];
    foreach ($matches as $match) {
        if ($match[1] !== null) {
            $spacing = (float) $match[1];
            continue;
        }
        if ($match[2] !== null) {
            $widths = $fonts[(int) $match[2]];
            $size = (float) $match[3];
            continue;
        }
        if ($match[6] !== null) {
            $left = (float) $match[7];
            $right = $left + (float) $match[6];
            $elements[] = ['left' => $left * MM, 'right' => $right * MM, 'end' => $right * MM, 'text' => 'image', 'nbSpaces' => 0];
            continue;
        }

        $text = stripslashes($match[5]);
        if (str_contains($text, 'Powered by TCPDF')) {
            continue;
        }

        $getWidth = static function (string $text) use ($widths, $size, $spacing): float {
            $width = $spacing * substr_count($text, ' ');
            for ($index = 0; $index < strlen($text); $index++) {
                $width += $widths[ord($text[$index])] * $size / 1000;
            }
            return $width;
        };

        $left = (float) $match[4];
        $elements[] = [
            'left'     => $left * MM,
            'right'    => ($left + $getWidth($text)) * MM,         // with the space at its end
            'end'      => ($left + $getWidth(rtrim($text))) * MM,  // without it
            'text'     => $text,
            'nbSpaces' => substr_count(rtrim($text), ' '),
        ];
    }

    return $elements;
}

function getLines(array $elements): array
{
    $lines = [];
    $previous = null;
    foreach ($elements as $element) {
        $isNewLine = ($previous === null) || ($element['left'] < MARGIN + TOLERANCE);
        if ($isNewLine) {
            $lines[] = ['end' => 0., 'nbSpaces' => 0, 'hasGap' => false];
        }

        $line = &$lines[array_key_last($lines)];
        if (!$isNewLine && (abs($element['left'] - $previous['right']) > TOLERANCE)) {
            $line['hasGap'] = true;
        }
        if (trim($element['text']) !== '') {
            $line['end'] = $element['end'];
        }
        $line['nbSpaces'] += $element['nbSpaces'];
        unset($line);

        $previous = $element;
    }

    return $lines;
}

$image = '<img src="' . $library . '/examples/res/logo.gif" style="width:%dmm;height:3mm">';
$nbLines = 0;
$errors = ['after the margin' => [], 'too short' => [], 'with a gap between two texts' => []];
for ($index = 0; $index < $nbTexts; $index++) {
    $html = getRandomText($image);
    $width = mt_rand(40, 120);

    $html2pdf = createDocument();
    $html2pdf->getTcpdf()->setCompression(false);
    $html2pdf->writeHTML('<page><div style="text-align:justify;width:' . $width . 'mm">' . $html . '</div></page>');

    $lines = getLines(getElements($html2pdf));
    $nbLines += count($lines);
    foreach ($lines as $number => $line) {
        $description = sprintf('width %d mm, line %d: %s', $width, $number + 1, str_replace($library, '', $html));
        $difference = $line['end'] - MARGIN - $width;

        if ($difference > TOLERANCE) {
            $errors['after the margin'][] = $description;
        }
        if (($difference < -TOLERANCE) && ($line['nbSpaces'] > 0) && ($number < count($lines) - 1)) {
            $errors['too short'][] = $description;
        }
        if ($line['hasGap']) {
            $errors['with a gap between two texts'][] = $description;
        }
    }
}

echo "$nbTexts texts, $nbLines lines\n";
foreach ($errors as $type => $descriptions) {
    echo ' - ' . $type . ': ' . count($descriptions) . "\n";

    usort($descriptions, static fn (string $first, string $second): int => strlen($first) <=> strlen($second));
    foreach (array_slice($descriptions, 0, 3) as $description) {
        echo '     ' . $description . "\n";
    }
}

exit((int) (array_sum(array_map('count', $errors)) > 0));

<?php

declare(strict_types=1);

// Check that each word of random documents is drawn once, inside the page.
// The same seed gives the same documents: two versions of the library can be compared.
// Usage: php scripts/tools/check-random-documents.php [<library folder>] [<number of documents>] [<seed>]

const TAGS = ['a href="#a"', 'b', 'big', 'i', 'small', 'span', 'sub', 'u'];
const ALIGNS = ['left', 'right', 'center', 'justify'];
const MAX_X = 205.;   // right margin of the page, in mm
const TOLERANCE = 1.; // in mm: the text of a cell without width can go over the margin by the padding of the cell
const MM = 25.4 / 72;

error_reporting(E_ALL & ~E_DEPRECATED);

$library = realpath($argv[1] ?? __DIR__ . '/../../html2pdf');
$nbDocuments = (int) ($argv[2] ?? 500);
mt_srand((int) ($argv[3] ?? 7));

require $library . '/vendor/autoload.php';
require dirname(__DIR__) . '/lib/create-document.php';

class RandomDocument
{
    public int $nbWords = 0;

    private bool $hasFloats;

    public function __construct(private readonly string $image)
    {
        $this->hasFloats = (mt_rand(0, 3) === 0);
    }

    public function getHtml(): string
    {
        $html = '';
        for ($nbBlocks = mt_rand(1, 4); $nbBlocks > 0; $nbBlocks--) {
            $html .= $this->getBlock();
        }

        return $html;
    }

    private function getBlock(): string
    {
        $align = 'text-align:' . ALIGNS[array_rand(ALIGNS)];
        $width = ['', 'width:' . mt_rand(50, 150) . 'mm;'][mt_rand(0, 1)];
        $cellWidth = ['', 'width:60mm;'][mt_rand(0, 1)];

        return match (mt_rand(0, 4)) {
            0 => '<p style="' . $align . '">' . $this->getContent(0) . '</p>',
            1 => '<div style="' . $width . $align . '">' . $this->getContent(0) . '</div>',
            2 => '<table><tr><td style="' . $cellWidth . $align . '"><div>' . $this->getContent(1) . '</div>' . $this->getContent(1) . '</td></tr></table>',
            3 => '<ul><li>' . $this->getContent(1) . '</li></ul>',
            4 => $this->getContent(0),
        };
    }

    private function getContent(int $level): string
    {
        $html = '';
        for ($nbElements = mt_rand(2, 9); $nbElements > 0; $nbElements--) {
            // sometimes, there is no space between two elements
            $html .= ['', ' ', ' ', ' '][mt_rand(0, 3)] . $this->getElement($level);
        }

        return $html . ' ';
    }

    private function getElement(int $level): string
    {
        $type = mt_rand(0, 13);
        if (($type < 4) && ($level < 3)) {
            $tag = TAGS[array_rand(TAGS)];
            return '<' . $tag . '>' . $this->getContent($level + 1) . '</' . strtok($tag, ' ') . '>';
        }
        if ($type === 4) {
            return sprintf($this->image, '', mt_rand(3, 20) . 'mm');
        }
        if ($type === 5) {
            return '<br> ';
        }
        if ($type === 6) {
            return $this->getNobreak($level);
        }
        if (($type === 7) && $this->hasFloats && ($level === 0)) {
            $width = [mt_rand(5, 30) . 'mm', '100%'][(int) (mt_rand(0, 3) === 0)];
            return sprintf($this->image, 'float:' . ['left', 'right'][mt_rand(0, 1)] . ';', $width);
        }
        if ($type === 8) {
            return '<bookmark title="a" level="0"></bookmark>';
        }

        return $this->getWord();
    }

    private function getNobreak(int $level): string
    {
        $type = mt_rand(0, 2);
        if (($type === 0) && ($level < 3)) {
            return '<nobreak>' . $this->getContent($level + 1) . '</nobreak>';
        }
        // known limit: a block next to a floating image can go out of the page
        if (($type === 1) && ($level === 0) && !$this->hasFloats) {
            return '<nobreak><div>' . $this->getContent(1) . '</div></nobreak>';
        }

        return '<nobreak>' . $this->getWord() . '</nobreak>';
    }

    private function getWord(): string
    {
        $this->nbWords++;

        return 'w' . $this->nbWords . str_repeat('x', mt_rand(0, 6));
    }
}

/**
 * Texts of the document, with the position of their start and of their end, in mm
 */
function getTexts(object $html2pdf): array
{
    $pdf = $html2pdf->getTcpdf();
    $fonts = [];
    foreach ((new ReflectionProperty(TCPDF::class, 'fonts'))->getValue($pdf) as $font) {
        $fonts[$font['i']] = $font['cw'];
    }

    $pattern = '/([\d.]+) Tw|\/F(\d+) ([\d.]+) Tf|BT ([\d.-]+) [\d.-]+ Td \[\((.*)\)\] TJ/';
    preg_match_all($pattern, $html2pdf->output('document.pdf', 'S'), $matches, PREG_SET_ORDER | PREG_UNMATCHED_AS_NULL);

    $texts = [];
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

        $text = rtrim(stripslashes($match[5]));
        $width = $spacing * substr_count($text, ' ');
        foreach (str_split($text) as $letter) {
            $width += ($widths[ord($letter)] ?? 0.) * $size / 1000;
        }
        $texts[] = ['text' => $text, 'left' => (float) $match[4] * MM, 'right' => ((float) $match[4] + $width) * MM];
    }

    return $texts;
}

$image = '<img src="' . $library . '/examples/res/logo.gif" style="%swidth:%s;height:3mm">';
$errors = ['with a lost or repeated word' => [], 'with a text out of the page' => [], 'with an exception' => []];
for ($index = 0; $index < $nbDocuments; $index++) {
    $document = new RandomDocument($image);
    $html = $document->getHtml();
    $description = str_replace($library, '', $html);

    $html2pdf = createDocument();
    $html2pdf->getTcpdf()->setCompression(false);
    try {
        $html2pdf->writeHTML('<page>' . $html . '</page>');
        $texts = getTexts($html2pdf);
    } catch (Throwable $exception) {
        $errors['with an exception'][] = $exception->getMessage() . ': ' . $description;
        continue;
    }

    preg_match_all('/w(\d+)/', implode(' ', array_column($texts, 'text')), $words);
    $numbers = array_map('intval', $words[1]);
    sort($numbers);
    if ($numbers !== array_keys(array_fill(1, $document->nbWords, true))) {
        $errors['with a lost or repeated word'][] = $description;
    }

    $outside = array_filter($texts, static fn (array $text): bool => str_contains($text['text'], 'w') && ($text['right'] > MAX_X + TOLERANCE));
    if (count($outside) > 0) {
        $errors['with a text out of the page'][] = $description;
    }
}

echo "$nbDocuments documents\n";
foreach ($errors as $type => $descriptions) {
    echo ' - ' . $type . ': ' . count($descriptions) . "\n";

    usort($descriptions, static fn (string $first, string $second): int => strlen($first) <=> strlen($second));
    foreach (array_slice($descriptions, 0, 3) as $description) {
        echo '     ' . $description . "\n";
    }
}

exit((int) (array_sum(array_map('count', $errors)) > 0));

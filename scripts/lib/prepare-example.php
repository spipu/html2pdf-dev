<?php

declare(strict_types=1);

// Copy an example and insert a fixed random seed (QR code masks drawn by TCPDF with rand())
// and a fixed generation date, so that the example gives the same PDF at each run.
// Usage: php prepare-example.php <example> <copy> <generation date> <random seed>

[, $source, $target, $generationDateTime, $randomSeed] = $argv;

$code = (string) file_get_contents($source);

// the seed is set before the creation of the Html2Pdf object, which already calls rand()
$code = (string) preg_replace('/^<\?php/', '<?php mt_srand(' . (int) $randomSeed . ');', $code, 1, $seedCount);

$date = "new DateTimeImmutable('$generationDateTime')";
$code = str_replace(
    ['(new Config())', '->create()'],
    [
        "(new Config())->setGenerationDateTime($date)",
        "->create((new \\Spipu\\Html2Pdf\\Model\\Config())->setGenerationDateTime($date))",
    ],
    $code,
    $dateCount
);

// example of a version before Html2PdfFactory
if ($dateCount === 0) {
    $code = (string) preg_replace(
        '/(\$html2pdf\s*=\s*new Html2Pdf\([^;]*\);)/',
        "$1 \$html2pdf->setGenerationDateTime($date);",
        $code,
        -1,
        $dateCount
    );
}

if (($seedCount !== 1) || ($dateCount !== 1)) {
    fwrite(STDERR, "ERROR - cannot prepare $source (seed: $seedCount, date: $dateCount)\n");
    exit(1);
}

file_put_contents($target, $code);

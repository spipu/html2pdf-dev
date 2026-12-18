<?php

// Generate the PDF of all the comparison cases with a version of the library.
// Usage: php build.php <library folder> <output folder>
// See README.md for the format of the cases.
// When a case raises an error, its message is saved in a .txt file instead of the PDF: it is compared too.

[, $library, $output] = $argv;

// same timezone as the container, for the dates of the PDF
date_default_timezone_set('Europe/Paris');

// TCPDF displays a deprecation in its constructor, and some cases are wrong HTML on purpose
error_reporting(0);

require $library.'/vendor/autoload.php';
require __DIR__.'/functions.php';

$allCases = loadCases();
$nbDone = 0;
foreach ($allCases as $caseName => $case) {
    [$extension, $content] = buildCase($case);
    file_put_contents($output.'/'.$caseName.'.'.$extension, $content);

    $nbDone++;
    displayProgress($nbDone, count($allCases));
}

displayResources();

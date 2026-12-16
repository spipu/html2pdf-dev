<?php

// Generate the PDF of all the comparison cases with a version of the library.
// Usage: php build.php <library folder> <output folder>
// A case is a HTML content, or an array with "html", and the optional "before" and "after" functions to call on the Html2Pdf object.
// When a case raises an error, its message is saved in a .txt file instead of the PDF: it is compared too.

[, $library, $output] = $argv;

// TCPDF displays a deprecation in its constructor, and some cases are wrong HTML on purpose
error_reporting(0);

require $library.'/vendor/autoload.php';

foreach (glob(__DIR__.'/cases/*.php') as $file) {
    $cases = (static fn () => require $file)();
    foreach ($cases as $name => $case) {
        if (!is_array($case)) {
            $case = ['html' => $case];
        }

        $target = $output.'/'.basename($file, '.php').'-'.$name;

        // same values as the examples: the same PDF at each generation
        mt_srand(42);

        try {
            $html2pdf = new Spipu\Html2Pdf\Html2Pdf('P', 'A4', 'fr');
            $html2pdf->setGenerationDateTime(new DateTimeImmutable('2027-07-14 12:45:30'));
            $html2pdf->getTcpdf()->setCompression(false);
            if (isset($case['before'])) {
                $case['before']($html2pdf);
            }
            $html2pdf->writeHTML($case['html']);
            if (isset($case['after'])) {
                $case['after']($html2pdf);
            }
            file_put_contents($target.'.pdf', $html2pdf->output('case.pdf', 'S'));
        } catch (Throwable $exception) {
            file_put_contents($target.'.txt', get_class($exception).': '.$exception->getMessage()."\n");
        }
    }
}

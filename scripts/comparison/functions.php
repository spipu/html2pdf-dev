<?php

// Functions shared by build.php and timing.php

require_once dirname(__DIR__).'/lib/create-document.php';

/**
 * @return array[] all the comparison cases, by name: <theme>-<case>
 */
function loadCases(): array
{
    $allCases = [];
    foreach (glob(__DIR__.'/cases/*.php') as $file) {
        $cases = (static fn () => require $file)();
        foreach ($cases as $name => $case) {
            $allCases[basename($file, '.php').'-'.$name] = $case;
        }
    }

    return $allCases;
}

/**
 * @return string[] the extension of the file, and its content
 */
function buildCase(array $case): array
{
    // same values as the examples: the same PDF at each generation
    mt_srand(42);

    try {
        $html2pdf = createDocument($case['settings'] ?? [], new DateTimeImmutable('2027-07-14 12:45:30'));
        $html2pdf->getTcpdf()->setCompression(false);
        if (isset($case['before'])) {
            $case['before']($html2pdf);
        }
        $html2pdf->writeHTML($case['html']);
        if (isset($case['after'])) {
            $case['after']($html2pdf);
        }

        return ['pdf', $html2pdf->output('case.pdf', 'S')];
    } catch (Throwable $exception) {
        return ['txt', get_class($exception).': '.$exception->getMessage()."\n"];
    }
}

/**
 * Duration of the script and peak of memory, like PHPUnit: "Time: 00:38.590, Memory: 24.00 MB"
 */
function displayResources(): void
{
    $duration = microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'];
    printf(
        "\nTime: %02d:%06.3f, Memory: %.2f MB\n",
        intdiv((int) $duration, 60),
        fmod($duration, 60.),
        memory_get_peak_usage(true) / 1048576.
    );
}

/**
 * Progress like PHPUnit: one point by step, and the progress at the end of each line of 63 points
 */
function displayProgress(int $nbDone, int $nbTotal): void
{
    echo '.';
    if ((($nbDone % 63) === 0) || ($nbDone === $nbTotal)) {
        echo str_repeat(' ', (63 - ($nbDone - 1) % 63 - 1)).sprintf(" %3d / %d (%3d%%)\n", $nbDone, $nbTotal, 100 * $nbDone / $nbTotal);
    }
}

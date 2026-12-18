<?php

// Measure the average generation time of the comparison cases that have a time, with a version of the library.
// Usage: php timing.php <library folder> <output folder of build.php>
// Each case with a time is generated 10 times: the average of its 8 middle times is written in <output folder>.times,
// see check.php.

[, $library, $output] = $argv;

// same configuration as build.php
date_default_timezone_set('Europe/Paris');
error_reporting(0);

require $library.'/vendor/autoload.php';
require __DIR__.'/functions.php';

$nbRuns = 10;
$timedCases = array_filter(loadCases(), static fn (array $case): bool => isset($case['time']));

$times = [];
foreach ($timedCases as $caseName => $case) {
    // the expected times come from the case, the measured ones are on the last line
    echo (($times === []) ? '' : "\n")."Case \"$caseName\":\n";
    printf(" - Step  time: %.3f s\n", $case['time']);
    printf(" - Total time: %.3f s\n", $case['time'] * $nbRuns);

    memory_reset_peak_usage();
    $runTimes = [];
    for ($run = 0; $run < $nbRuns; $run++) {
        $start = hrtime(true);
        buildCase($case);
        $runTimes[] = (hrtime(true) - $start) / 1e9;
        echo '.';
    }

    // the fastest and the slowest generations are ignored: a peak of load on the computer must not change the average
    sort($runTimes);
    $stepTime = array_sum(array_slice($runTimes, 1, -1)) / ($nbRuns - 2);

    printf(
        "\nStep time: %.3f s | Total time: %.3f s | Memory: %.2f MB\n",
        $stepTime,
        array_sum($runTimes),
        memory_get_peak_usage(true) / 1048576.
    );
    $times[] = sprintf('%s %.3f', $caseName, $stepTime);
}

file_put_contents(rtrim($output, '/').'.times', implode("\n", $times)."\n");

displayResources();

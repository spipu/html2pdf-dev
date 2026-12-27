<?php

declare(strict_types=1);

// Display the signature of each given PDF, in the sha1sum format: "<sha1>  <file name>".
// Usage: php signature.php <pdf> [<pdf> ...]

require __DIR__ . '/signature-function.php';

$files = array_slice($argv, 1);
if (count($files) === 0) {
    fwrite(STDERR, "ERROR - no PDF given\n");
    exit(1);
}

foreach ($files as $file) {
    $content = file_get_contents($file);
    if ($content === false) {
        fwrite(STDERR, "ERROR - cannot read $file\n");
        exit(1);
    }

    echo getSignature($content) . '  ' . basename($file) . "\n";
}

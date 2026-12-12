<?php

declare(strict_types=1);

// Display the signature of each given PDF, in the sha1sum format: "<sha1>  <file name>".
// The /ID of the trailer and the XMP uuids are drawn at random by TCPDF: they are replaced by zeros before the hash.
// Usage: php signature.php <pdf> [<pdf> ...]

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

    $content = (string) preg_replace_callback(
        '/\/ID \[ <([0-9a-f]+)> <([0-9a-f]+)> \]/',
        static fn (array $match): string => '/ID [ <' . str_repeat('0', strlen($match[1])) . '> <'
            . str_repeat('0', strlen($match[2])) . '> ]',
        $content
    );
    $content = (string) preg_replace(
        '/uuid:[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/',
        'uuid:00000000-0000-0000-0000-000000000000',
        $content
    );

    echo sha1($content) . '  ' . basename($file) . "\n";
}

<?php

declare(strict_types=1);

use Spipu\Html2Pdf\Html2Pdf;
use Spipu\Html2Pdf\Html2PdfFactory;
use Spipu\Html2Pdf\Model\Config;

/**
 * Create an A4 document with the loaded version of the library.
 * The versions before Html2PdfFactory received their settings with the methods of Html2Pdf: they can still be compared
 *
 * @param array<string, mixed> $settings value of each setting, by the name of its method: ['setImageRequired' => false]
 * @param DateTimeImmutable|null $generationDateTime fixed date to always have the same PDF, now if null
 *
 * @return object the document
 */
function createDocument(array $settings = [], ?DateTimeImmutable $generationDateTime = null): object
{
    if ($generationDateTime !== null) {
        $settings['setGenerationDateTime'] = $generationDateTime;
    }

    if (!class_exists(Html2PdfFactory::class)) {
        return createOldDocument($settings);
    }

    $config = new Config();
    foreach ($settings as $method => $value) {
        $config->$method($value);
    }

    return (new Html2PdfFactory())->create($config);
}

/**
 * @param array<string, mixed> $settings value of each setting, by the name of its method in Config
 */
function createOldDocument(array $settings): Html2Pdf
{
    $oldMethods = [
        'setCellOnOnePageRequired' => 'setTestTdInOnePage',
        'setImageRequired'         => 'setTestIsImage',
    ];

    $document = new Html2Pdf('P', 'A4');
    foreach ($settings as $method => $value) {
        $method = $oldMethods[$method] ?? $method;
        $document->$method($value);
    }

    return $document;
}

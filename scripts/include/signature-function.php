<?php

declare(strict_types=1);

/**
 * Signature of a PDF, without what changes from one generation to another or from one version of TCPDF to another
 */
function getSignature(string $content): string
{
    // the /ID of the trailer and the XMP uuids are drawn at random by TCPDF
    $content = (string) preg_replace('/\/ID \[ <[0-9a-f]+> <[0-9a-f]+> \]/', '/ID', $content);
    $content = (string) preg_replace('/uuid:[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/', 'uuid', $content);

    // the version of TCPDF is in the XMP, and in UTF-16 in the properties of the document
    $content = (string) preg_replace('/TCPDF \d+(\.\d+)+/', 'TCPDF', $content);
    $content = (string) preg_replace('/T\x00C\x00P\x00D\x00F\x00 (\x00[\d.])+/', 'TCPDF', $content);

    // its length changes the size of the XMP, and the position of the objects that follow it
    $content = (string) preg_replace('/(\/Type \/Metadata \/Subtype \/XML \/Length) \d+/', '$1', $content);
    $content = (string) preg_replace('/\nxref\n[\d nf\r\n]+trailer\n/', "\ntrailer\n", $content);
    $content = (string) preg_replace('/startxref\n\d+\n/', "startxref\n", $content);

    return sha1($content);
}

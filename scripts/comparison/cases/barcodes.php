<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'barcodes' => [
        'desc' => 'barcode tags: types, sizes, colors, with or without label, empty value, in a table and in a text aligned on the right',
        'html' => "<page>$barcodes<table border=\"1\"><tr><td>$barcodes</td>"
            . "<td style=\"width:60mm\">x<barcode value=\"1\"></barcode></td></tr></table>"
            . "<div style=\"text-align:right\">z<barcode value=\"2\" style=\"width:30mm\"></barcode></div></page>",
        'hash' => '7af7b69012c5d891d86f434c46f6f27078d22ded',
    ],
    'qrcodes' => [
        'desc' => 'qrcode tags: error correction levels, sizes, colors, with or without border, empty value, in a table, a centered text and a list',
        'html' => "<page>$qrcodes<table border=\"1\"><tr><td>$qrcodes</td></tr></table>"
            . "<div style=\"text-align:center\">z<qrcode value=\"2\" style=\"width:30mm\"></qrcode></div><ul>"
            . "<li><qrcode value=\"3\" style=\"width:10mm\"></qrcode></li></ul></page>",
        'hash' => '9f9c477c020521a8a4bc413ed17462c32bceed99',
    ],
    'without-page-tag' => [
        'desc' => 'barcode and qrcode tags as the first tags of a document without page tag',
        'html' => '<barcode value="9"></barcode><qrcode value="9"></qrcode>',
        'hash' => '068c1d63819e39729b1a1874c32dec81a627b786',
    ],
];

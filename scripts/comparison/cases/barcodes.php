<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'barcodes' => [
        'desc' => 'barcode tags: types, sizes, colors, with or without label, empty value, in a table and in a text aligned on the right',
        'html' => "<page>$barcodes<table border=\"1\"><tr><td>$barcodes</td>"
            . "<td style=\"width:60mm\">x<barcode value=\"1\"></barcode></td></tr></table>"
            . "<div style=\"text-align:right\">z<barcode value=\"2\" style=\"width:30mm\"></barcode></div></page>",
        'hash' => 'e21d9b27f2394b400151e8454fd362bd2e3ecc49',
    ],
    'qrcodes' => [
        'desc' => 'qrcode tags: error correction levels, sizes, colors, with or without border, empty value, in a table, a centered text and a list',
        'html' => "<page>$qrcodes<table border=\"1\"><tr><td>$qrcodes</td></tr></table>"
            . "<div style=\"text-align:center\">z<qrcode value=\"2\" style=\"width:30mm\"></qrcode></div><ul>"
            . "<li><qrcode value=\"3\" style=\"width:10mm\"></qrcode></li></ul></page>",
        'hash' => 'd876a4e9b45d7e7c96f52818e97d2a95e3d577b4',
    ],
    'without-page-tag' => [
        'desc' => 'barcode and qrcode tags as the first tags of a document without page tag',
        'html' => '<barcode value="9"></barcode><qrcode value="9"></qrcode>',
        'hash' => '8412c7d02f1a8b9f7f559f359abc25d4ac60d3a7',
    ],
];

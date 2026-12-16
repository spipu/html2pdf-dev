<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'barcodes' => "<page>$barcodes<table border=\"1\"><tr><td>$barcodes</td><td style=\"width:60mm\">x<barcode value=\"1\"></barcode></td></tr></table><div style=\"text-align:right\">z<barcode value=\"2\" style=\"width:30mm\"></barcode></div></page>",
    'qrcodes' => "<page>$qrcodes<table border=\"1\"><tr><td>$qrcodes</td></tr></table><div style=\"text-align:center\">z<qrcode value=\"2\" style=\"width:30mm\"></qrcode></div><ul><li><qrcode value=\"3\" style=\"width:10mm\"></qrcode></li></ul></page>",
    'without-page-tag' => '<barcode value="9"></barcode><qrcode value="9"></qrcode>',
];

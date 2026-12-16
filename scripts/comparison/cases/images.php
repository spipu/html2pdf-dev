<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'float-and-table' => [
        'desc' => 'floating image, followed by a text, a div and a table',
        'html' => '<page><img src="' . $logo
            . '" style="float:left;width:30mm">text<div style="width:50mm;border:solid 1px">d</div><table><tr>'
            . '<td>t</td></tr></table></page>',
        'hash' => 'c12796db2eef2b0eb0b6104da89fcf81da69404a',
    ],
    'sizes' => [
        'desc' => 'size of an image: width, height, max-width, max-height, attributes, percent, margins and border',
        'html' => '<page>a' . $image() . 'b' . $image('width:20mm') . $image('height:20mm') . $image('width:20mm;height:30mm')
            . $image('max-width:15mm') . $image('width:50mm;max-height:8mm')
            . $image('width:50mm;max-width:30mm;height:20mm;max-height:10mm') . $image('','width="50" height="20"') . 'c<br>'
            . $image('width:10mm;margin:3mm;border:solid 1mm red') . $image('width:50%') . '</page>',
        'hash' => 'afc9c37efa3cab34f902ae905850dce05bf6c701',
    ],
    'floats' => [
        'desc' => 'texts around images with a float on the left, on the right, and with the align attribute',
        'html' => '<page>' . $image('float:left;width:40mm;margin:2mm') . $lorem . $image('float:right;width:30mm') . $lorem . 'x'
            . $image('float:left;width:20mm') . 'y' . $lorem . $image('width:20mm','align="right"') . $lorem . '</page>',
        'hash' => '29330e14371ac4da18bfec5540a1d66d4a8aed90',
    ],
    'in-text' => [
        'desc' => 'images in a text on several lines, in a centered text, in a text aligned on the right, and in a div with a hidden overflow',
        'html' => '<page>' . str_repeat('word '.$image('width:45mm'),30) . '<div style="text-align:center">c' . $image('width:20mm')
            . '</div><div style="text-align:right">r' . $image('width:20mm') . $image('float:right;width:20mm')
            . '</div><div style="overflow:hidden;width:30mm;height:10mm">' . $image('width:60mm') . '</div></page>',
        'hash' => '0e5db93bef0fac12eb03d1765c8532d3f99ce3c8',
    ],
    'in-containers' => [
        'desc' => 'images in cells, in a list, and as the bullet of a list',
        'html' => '<page><table border="1"><tr><td>' . $image('width:20mm') . 't' . $image('float:left;width:10mm') . 'u</td><td>'
            . $image('width:200mm') . '</td></tr></table><ul><li>' . $image('width:20mm')
            . '</li></ul><ul style="list-style-image:url(' . $logo . ')"><li style="font-size:40pt">big</li></ul></page>',
        'hash' => '6abf4966c48f0e5e8755f578cc7393e0c59b7f30',
    ],
    'in-links' => [
        'desc' => 'images in external links and in internal links',
        'html' => '<page><a name="top">t</a><a href="http://x.y/?a=1&amp;b=2">l' . $image('width:20mm') . '</a><a href="#down">d'
            . $image('width:10mm') . '</a>' . $image('width:5mm') . '<br><br><a name="down">down</a><a href="#top">up</a></page>',
        'hash' => '84c99250d42311b26ba4ec192c6803dc304e529a',
    ],
    'data-uri' => [
        'desc' => 'image given with its content, in a data URI',
        'html' => '<page><img src="data:image/gif;base64,' . base64_encode(file_get_contents($logo)) . '" style="width:20mm"></page>',
        'hash' => 'fa1291f7528fc5afa3d71240b06241ae7bf2c2ca',
    ],
    'missing' => [
        'desc' => 'image that does not exist: an exception is thrown',
        'html' => '<page>a<img src="/none.gif">b</page>',
        'hash' => '5ffa96f33d004e8648ddae697557e7c044810884',
    ],
    'bigger-than-the-page' => [
        'desc' => 'image wider and higher than the page',
        'html' => '<page>a' . $image('width:300mm;height:500mm') . 'b</page>',
        'hash' => 'a215c380835a8731a14e31cc85680da6cd63c0d4',
    ],
    'height-only' => [
        'desc' => 'image with a height only: its width is calculated, limited by max-width',
        'html' => '<page>a' . $image('height:12mm') . 'b<table><tr><td>' . $image('height:9mm;max-width:5mm')
            . '</td></tr></table></page>',
        'hash' => 'ec0cb4733463a43f0957000b0cc62bfdfbf8bd23',
    ],
    'on-several-pages' => [
        'desc' => 'images, paragraphs and horizontal lines in blocks with a border, on several pages (known bug: the width, the border and the left margin of a block taller than a page are wrong)',
        'html' => '<page><div style="border:solid 1px">' . str_repeat('text '.$image('width:30mm'),90)
            . '</div><div style="border:solid 1px">' . str_repeat('<p>par</p><hr>', 60) . '</div></page>',
        'hash' => '64842b05426ef171864949e4eb2851094b09e517',
    ],
    'missing-gray-area' => [
        'desc' => 'images that do not exist, without the test of the images: a colored area is drawn',
        'html' => $missingImages,
        'before' => static fn ($pdf) => $pdf->setTestIsImage(false),
        'hash' => '23127b6a9a3a5ef9b8884e2bebc19ad0d9f60c43',
    ],
    'missing-with-fallback' => [
        'desc' => 'images that do not exist, replaced by the fallback image',
        'html' => $missingImages,
        'before' => static fn ($pdf) => $pdf->setTestIsImage(false)->setFallbackImage($logo),
        'hash' => '35f716913957d7674be5cad0d201a1eba41318c7',
    ],
    'missing-fallback' => [
        'desc' => 'images that do not exist, with a fallback image that does not exist: an exception is thrown',
        'html' => $missingImages,
        'before' => static fn ($pdf) => $pdf->setTestIsImage(false)->setFallbackImage('/missing.gif'),
        'hash' => '64138c50d82e1bdc7e1c31e387fdc927e1125400',
    ],
];

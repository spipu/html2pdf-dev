<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'float-and-table' => [
        'desc' => 'floating image, followed by a text, a div and a table',
        'html' => '<page><img src="' . $logo
            . '" style="float:left;width:30mm">text<div style="width:50mm;border:solid 1px">d</div><table><tr>'
            . '<td>t</td></tr></table></page>',
        'hash' => '061a340fd28223b5c72f3db0b1b0052944ec34d8',
    ],
    'sizes' => [
        'desc' => 'size of an image: width, height, max-width, max-height, attributes, percent, margins and border',
        'html' => '<page>a' . $image() . 'b' . $image('width:20mm') . $image('height:20mm') . $image('width:20mm;height:30mm')
            . $image('max-width:15mm') . $image('width:50mm;max-height:8mm')
            . $image('width:50mm;max-width:30mm;height:20mm;max-height:10mm') . $image('','width="50" height="20"') . 'c<br>'
            . $image('width:10mm;margin:3mm;border:solid 1mm red') . $image('width:50%') . '</page>',
        'hash' => 'ee1ce6f08012c052fb957e9d2fe124178c772a8f',
    ],
    'floats' => [
        'desc' => 'texts around images with a float on the left, on the right, and with the align attribute',
        'html' => '<page>' . $image('float:left;width:40mm;margin:2mm') . $lorem . $image('float:right;width:30mm') . $lorem . 'x'
            . $image('float:left;width:20mm') . 'y' . $lorem . $image('width:20mm','align="right"') . $lorem . '</page>',
        'hash' => '29330e14371ac4da18bfec5540a1d66d4a8aed90',
    ],
    'aligned-texts-around-floats' => [
        'desc' => 'justified, right and centered texts around a floating image, with a line break between the image and the text in the HTML',
        'html' => '<page>' . implode('', array_map(
            static fn ($align) => '<div style="text-align:' . $align . ';width:100mm;border:solid 1px #999">'
                . $image('float:left;width:30mm;margin:2mm') . "\n    " . substr($lorem, 0, 360) . '</div><br>'
                . '<div style="text-align:' . $align . ';width:100mm;border:solid 1px #999">'
                . $image('float:right;width:30mm;margin:2mm') . "\n    " . substr($lorem, 0, 360) . '</div><br>',
            ['justify', 'right', 'center']
        )) . '</page>',
        'hash' => 'd842623493d32c880256a29e8c2cd0e3b2bbe3aa',
    ],
    'justified-lines-with-images' => [
        'desc' => 'justified lines before, with and after an image, a draw and an inline div: only the last line of each text is not justified',
        'html' => '<page>' . implode('', array_map(
            static fn ($content) => '<div style="text-align:justify;width:80mm;border:solid 1px #999">' . $content . '</div><br>',
            [
                substr($lorem, 0, 83) . ' ' . $image('width:40mm') . ' ' . substr($lorem, 0, 109),
                substr($lorem, 0, 83) . $image('width:40mm') . substr($lorem, 0, 109),
                $image('width:12mm') . ' ' . substr($lorem, 0, 109),
                'lorem ' . $image('width:12mm') . ' ipsum ' . $image('width:12mm') . ' ' . $image('width:12mm') . ' ' . substr($lorem, 0, 109),
                substr($lorem, 0, 83) . ' <draw style="display:inline;width:40mm;height:5mm;background:#DDF"></draw> ' . substr($lorem, 0, 55),
                substr($lorem, 0, 83) . ' <div style="display:inline;width:40mm;background:#DFD">div</div> ' . substr($lorem, 0, 55),
            ]
        )) . '</page>',
        'hash' => '207c9e93c1d53798e5eec6b0963d81e452037996',
    ],
    'in-text' => [
        'desc' => 'images in a text on several lines, in a centered text, in a text aligned on the right, and in a div with a hidden overflow',
        'html' => '<page>' . str_repeat('word '.$image('width:45mm'),30) . '<div style="text-align:center">c' . $image('width:20mm')
            . '</div><div style="text-align:right">r' . $image('width:20mm') . $image('float:right;width:20mm')
            . '</div><div style="overflow:hidden;width:30mm;height:10mm">' . $image('width:60mm') . '</div></page>',
        'hash' => '288edf43c8ab2dccef5206c6def9646025eab327',
    ],
    'at-the-start-of-a-line' => [
        'desc' => 'images that do not fit at the end of a line, in texts on the left, on the right, centered and justified',
        'html' => '<page>' . implode('', array_map(
            static fn ($align) => '<div style="text-align:' . $align . ';width:70mm;border:solid 1px #999">a text that is long before an image '
                . $image('width:22mm') . ' and the end</div><br>',
            ['left', 'right', 'center', 'justify']
        )) . '</page>',
        'hash' => 'c3feb588f12aac5ae72047af13cadb75e0f9ca21',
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
        'hash' => '140a0e4630bf1a0d88a8ab822c0d7c9f2cfe5ff3',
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
        'hash' => '706fe3105b05c236a146af9d2a6be461ee3bcb56',
    ],
    'height-only' => [
        'desc' => 'image with a height only: its width is calculated, limited by max-width',
        'html' => '<page>a' . $image('height:12mm') . 'b<table><tr><td>' . $image('height:9mm;max-width:5mm')
            . '</td></tr></table></page>',
        'hash' => 'ec0cb4733463a43f0957000b0cc62bfdfbf8bd23',
    ],
    'on-several-pages' => [
        'desc' => 'images in a text, paragraphs and horizontal lines, on several pages',
        'html' => '<page>' . str_repeat('text ' . $image('width:30mm'), 90) . str_repeat('<p>par</p><hr>', 60) . '</page>',
        'hash' => 'e5f07cbe69d78330b18edae00df8a19471f6e715',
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
    'float-on-two-pages' => [
        'desc' => 'floating image after a line break, then paragraphs on two pages: the float is used only on its page',
        'html' => '<page>intro<br>' . $image('float:left;width:30mm')
            . implode('', array_map(static fn ($k) => '<p>paragraph ' . $k . '</p>', range(1, 80))) . '</page>',
        'hash' => '7e6c7a56200578925f438c12602eafb9ec9a6327',
    ],
    'float-paragraph-below' => [
        'desc' => 'paragraph that starts next to a floating image and continues under it: its lines go back to the left',
        'html' => '<page>' . $image('float:left;width:30mm') . '<p>' . str_repeat('word ', 300) . '</p></page>',
        'hash' => '984d86ed0f507d0efd841d4f434c8b8c40f43dbd',
    ],
];

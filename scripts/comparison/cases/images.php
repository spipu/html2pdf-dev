<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'float-and-table' => [
        'desc' => 'floating image, followed by a text, a div and a table',
        'html' => '<page><img src="' . $logo
            . '" style="float:left;width:30mm">text<div style="width:50mm;border:solid 1px">d</div><table><tr>'
            . '<td>t</td></tr></table></page>',
        'hash' => '52720b6281cad22e56f24231372a34e85457e7a1',
    ],
    'sizes' => [
        'desc' => 'size of an image: width, height, max-width, max-height, attributes, percent, margins and border',
        'html' => '<page>a' . $image() . 'b' . $image('width:20mm') . $image('height:20mm') . $image('width:20mm;height:30mm')
            . $image('max-width:15mm') . $image('width:50mm;max-height:8mm')
            . $image('width:50mm;max-width:30mm;height:20mm;max-height:10mm') . $image('','width="50" height="20"') . 'c<br>'
            . $image('width:10mm;margin:3mm;border:solid 1mm red') . $image('width:50%') . '</page>',
        'hash' => '2f7241e15c9f129b9ecf9fce771091e2fbe2c1b9',
    ],
    'floats' => [
        'desc' => 'texts around images with a float on the left, on the right, and with the align attribute',
        'html' => '<page>' . $image('float:left;width:40mm;margin:2mm') . $lorem . $image('float:right;width:30mm') . $lorem . 'x'
            . $image('float:left;width:20mm') . 'y' . $lorem . $image('width:20mm','align="right"') . $lorem . '</page>',
        'hash' => '9ca6dff8146e1489c38dd428f2e05b431b9ddc4b',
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
        'hash' => '7d8f3156866111ae4da9f0760fa5f8a7f4453b2c',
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
        'hash' => '63f4a0be16114c7df32e9e3197d000c476f9b6bc',
    ],
    'in-text' => [
        'desc' => 'images in a text on several lines, in a centered text, in a text aligned on the right, and in a div with a hidden overflow',
        'html' => '<page>' . str_repeat('word '.$image('width:45mm'),30) . '<div style="text-align:center">c' . $image('width:20mm')
            . '</div><div style="text-align:right">r' . $image('width:20mm') . $image('float:right;width:20mm')
            . '</div><div style="overflow:hidden;width:30mm;height:10mm">' . $image('width:60mm') . '</div></page>',
        'hash' => '68bee892cbfd92f9aca975ec94622e7a54417c75',
    ],
    'at-the-start-of-a-line' => [
        'desc' => 'images that do not fit at the end of a line, in texts on the left, on the right, centered and justified',
        'html' => '<page>' . implode('', array_map(
            static fn ($align) => '<div style="text-align:' . $align . ';width:70mm;border:solid 1px #999">a text that is long before an image '
                . $image('width:22mm') . ' and the end</div><br>',
            ['left', 'right', 'center', 'justify']
        )) . '</page>',
        'hash' => '5146f87ac937e75d15c28da6fbafc840fc04b3ca',
    ],
    'in-containers' => [
        'desc' => 'images in cells, in a list, and as the bullet of a list',
        'html' => '<page><table border="1"><tr><td>' . $image('width:20mm') . 't' . $image('float:left;width:10mm') . 'u</td><td>'
            . $image('width:200mm') . '</td></tr></table><ul><li>' . $image('width:20mm')
            . '</li></ul><ul style="list-style-image:url(' . $logo . ')"><li style="font-size:40pt">big</li></ul></page>',
        'hash' => '1db98c5c3c12595f22d1a7ae9bc88576bda4939a',
    ],
    'in-links' => [
        'desc' => 'images in external links and in internal links',
        'html' => '<page><a name="top">t</a><a href="http://x.y/?a=1&amp;b=2">l' . $image('width:20mm') . '</a><a href="#down">d'
            . $image('width:10mm') . '</a>' . $image('width:5mm') . '<br><br><a name="down">down</a><a href="#top">up</a></page>',
        'hash' => 'e8e0bc7ddbd3698b90241e3eb73926279f4cea34',
    ],
    'data-uri' => [
        'desc' => 'image given with its content, in a data URI',
        'html' => '<page><img src="data:image/gif;base64,' . base64_encode(file_get_contents($logo)) . '" style="width:20mm"></page>',
        'hash' => '6fe8c8b15ba3deed07c76b5d4d62c656b6408952',
    ],
    'missing' => [
        'desc' => 'image that does not exist: an exception is thrown',
        'html' => '<page>a<img src="/none.gif">b</page>',
        'hash' => '5ffa96f33d004e8648ddae697557e7c044810884',
    ],
    'bigger-than-the-page' => [
        'desc' => 'image wider and higher than the page',
        'html' => '<page>a' . $image('width:300mm;height:500mm') . 'b</page>',
        'hash' => '8d269996f0067843602f8f26a2962f13826ab872',
    ],
    'height-only' => [
        'desc' => 'image with a height only: its width is calculated, limited by max-width',
        'html' => '<page>a' . $image('height:12mm') . 'b<table><tr><td>' . $image('height:9mm;max-width:5mm')
            . '</td></tr></table></page>',
        'hash' => '9def2dd42f4615d5fc4fbb049dca2e70bc182ee8',
    ],
    'on-several-pages' => [
        'desc' => 'images in a text, paragraphs and horizontal lines, on several pages',
        'html' => '<page>' . str_repeat('text ' . $image('width:30mm'), 90) . str_repeat('<p>par</p><hr>', 60) . '</page>',
        'hash' => '6333235bfb80f1e9e162aa7c900707e993c4d095',
    ],
    'rounded-corners' => [
        'desc' => 'images with rounded corners: distance, percentage, too big radius, one corner, with a border and a padding',
        'html' => '<page>' . $image('width:30mm;height:20mm;border-radius:5mm') . $image('width:20mm;height:20mm;border-radius:50%')
            . $image('width:30mm;height:20mm;border-radius:50%') . $image('width:30mm;height:20mm;border-radius:999px')
            . $image('width:30mm;height:20mm;border-top-left-radius:50%') . '<br>'
            . $image('width:20mm;height:20mm;border:solid 1mm red;border-radius:50%')
            . $image('width:30mm;height:20mm;border:solid 1mm red;padding:2mm;border-radius:20%') . $image('padding:2mm;width:20mm') . 'x</page>',
        'hash' => '8ac41f756cc59710e2d2f6eecf35b3e0a918dcd3',
    ],
    'absolute-right-bottom' => [
        'desc' => 'images on the right or on the bottom of a div, without width, without size, and with a max-width',
        'html' => '<page>' . implode('', array_map(
            static fn ($style) => '<div style="position:relative;width:150mm;height:40mm;border:solid 1mm blue">'
                . $image('position:absolute;' . $style) . '</div>',
            [
                'right:0;top:0;height:10mm',
                'right:0;bottom:0',
                'left:0;bottom:0;width:50mm;max-width:30mm;border:solid 1mm red',
                'right:0;top:20mm;width:50mm;max-width:30mm;border:solid 1mm red',
            ]
        )) . '</page>',
        'hash' => '6efb7896a05f95c4b1e4aa61bd852f4fb6417e8c',
    ],
    'text-after-absolute' => [
        'desc' => 'texts before and after absolute images, and several absolute images in a div: the texts are not moved',
        'html' => '<page>a' . $image('position:absolute;left:50mm;top:30mm;width:20mm') . 'b<br>'
            . '<div style="text-align:center">c' . $image('position:absolute;right:0;top:30mm;width:20mm') . 'd</div>'
            . '<p style="text-align:justify;width:60mm">' . str_repeat('some words ', 6)
            . $image('position:absolute;left:0;top:30mm;width:20mm') . str_repeat('some words ', 6) . '</p>'
            . '<div style="position:relative;width:100mm;height:40mm;margin-top:30mm;border:solid 1mm blue">'
            . $image('position:absolute;right:0;top:0;width:30mm') . $image('position:absolute;right:0;bottom:0;width:30mm')
            . $image('position:absolute;left:0;bottom:0;width:30mm') . 'text</div>end</page>',
        'hash' => 'fd2c43bc8941a9fd9451e1a3ddc819c1fdd6de3d',
    ],
    'missing-gray-area' => [
        'desc' => 'images that do not exist, without the test of the images: a colored area is drawn',
        'html' => $missingImages,
        'before' => static fn ($pdf) => $pdf->setTestIsImage(false),
        'hash' => 'd7d541c64a43a8a13a3f96b9ab125eb0643bd1bc',
    ],
    'missing-with-fallback' => [
        'desc' => 'images that do not exist, replaced by the fallback image',
        'html' => $missingImages,
        'before' => static fn ($pdf) => $pdf->setTestIsImage(false)->setFallbackImage($logo),
        'hash' => '43459e71e1d8965ab41cded0393fbe60119b8842',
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
        'hash' => '10d704cf780e9c1094062388ab3e89451037c52a',
    ],
    'float-paragraph-below' => [
        'desc' => 'paragraph that starts next to a floating image and continues under it: its lines go back to the left',
        'html' => '<page>' . $image('float:left;width:30mm') . '<p>' . str_repeat('word ', 300) . '</p></page>',
        'hash' => 'd69256d0e7b5c054fdc8dc4d714a547c2480ade2',
    ],
];

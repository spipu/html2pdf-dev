<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'draw-in-table' => [
        'desc' => 'draw tag in a cell: its content is measured',
        'html' => '<page><table><tr><td>'
            . '<draw style="width:50mm;height:50mm"><rect x="1mm" y="1mm" w="10mm" h="10mm"></rect></draw></td></tr></table></page>',
        'hash' => '698eff6132b44ac4a8c7882d2d6026c1ea2518a0',
    ],
    'draw-and-nobreak' => [
        'desc' => 'draw tag with a border and a background, then a nobreak tag',
        'html' => '<page>'
            . '<draw style="width:50mm;height:30mm;border:solid 1px red;background:#EEF"><rect x="1mm" y="1mm" w="10mm" h="10mm" style="fill:#F00"></rect></draw>'
            . '<nobreak>nb<hr style="color:red">x</nobreak></page>',
        'hash' => 'b081e2590e8bbffdab60556545c075e45a9667ce',
    ],
    'draw-positions' => [
        'desc' => 'draw tags in a text: block, inline, centered, absolute, relative, and with a width in percent',
        'html' => '<page>a' . $draw('width:50mm;height:20mm;border:solid 1mm blue;background:#EEF') . 'b'
            . $draw('display:inline;width:30mm;height:10mm') . 'c' . $draw('margin:auto;width:40mm;height:10mm;background:#EEE')
            . $draw('position:absolute;left:100mm;top:100mm;width:20mm;height:20mm;background:#DDD')
            . $draw('position:relative;left:10mm;width:20mm;height:20mm;background:#CCC') . 'd'
            . $draw('width:100%;height:5mm;background:#BBB') . 'e</page>',
        'hash' => '633705df68a8eb45c0cffff371b59baecc943eaa',
    ],
    'draw-on-several-pages' => [
        'desc' => 'draw tags that do not fit on the page, in a div with a hidden overflow, and higher than the page',
        'html' => '<page backbottom="10mm">' . str_repeat('x'.$draw('width:60mm;height:45mm;border:dotted 1px red'),12)
            . str_repeat($draw('display:inline;width:60mm;height:30mm;background:#EEE'),12)
            . '<div style="overflow:hidden;height:20mm;width:50mm">' . $draw('width:100mm;height:50mm;background:#FEE') . '</div>'
            . $draw('width:50mm;height:400mm') . '</page>',
        'hash' => 'f4289a74eb7afbb9ab890c64727fcd333cf11817',
    ],
    'draw-in-justified-text' => [
        'desc' => 'draw tag in a justified text, and inline draw tag in a text aligned on the right',
        'html' => '<page><div style="text-align:justify;width:60mm">' . str_repeat('lorem ipsum ', 12) . '<br>a b c'
            . $draw('width:10mm;height:5mm') . 'd</div><div style="text-align:right">z '
            . $draw('display:inline;width:10mm;height:5mm') . '</div></page>',
        'hash' => '5a360f2ea5d51377eccd218d2313564670729c6a',
    ],
    'draw-in-draw' => [
        'desc' => 'draw tag in a draw tag: an exception is thrown',
        'html' => '<page>' . $draw('width:50mm;height:20mm',$draw('width:5mm;height:5mm')) . '</page>',
        'hash' => 'e885a535d5935ec0850d980735fbcf2de23222a9',
    ],
    'draw-without-width' => [
        'desc' => 'draw tag without width: nothing is visible, but its height is used',
        'html' => '<page>' . $draw('height:20mm') . 'x</page>',
        'hash' => '15e985981818b3abb5f59ca9de7f55ec3ec7e315',
    ],
    'draw-inline-wrap' => [
        'desc' => 'inline draw tags in a text, that do not all fit on the same line',
        'html' => '<page>' . str_repeat('some words '.$draw('display:inline;width:55mm;height:10mm;background:#EEE'),9) . '</page>',
        'hash' => '44136ab727ea076827efa8417e63cfa76809e809',
    ],
];

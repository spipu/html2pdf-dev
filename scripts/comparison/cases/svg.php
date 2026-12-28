<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'draw-in-table' => [
        'desc' => 'draw tag in a cell: its content is measured',
        'html' => '<page><table><tr><td>'
            . '<draw style="width:50mm;height:50mm"><rect x="1mm" y="1mm" w="10mm" h="10mm"></rect></draw></td></tr></table></page>',
        'hash' => '0be7ec626a4fd45f0b009c5367e18ebe22c7b8d4',
    ],
    'draw-and-nobreak' => [
        'desc' => 'draw tag with a border and a background, then a nobreak tag',
        'html' => '<page>'
            . '<draw style="width:50mm;height:30mm;border:solid 1px red;background:#EEF"><rect x="1mm" y="1mm" w="10mm" h="10mm" style="fill:#F00"></rect></draw>'
            . '<nobreak>nb<hr style="color:red">x</nobreak></page>',
        'hash' => '2852d8620c606136364a584d8a4e3d3df672a081',
    ],
    'draw-positions' => [
        'desc' => 'draw tags in a text: block, inline, centered, absolute, relative, and with a width in percent',
        'html' => '<page>a' . $draw('width:50mm;height:20mm;border:solid 1mm blue;background:#EEF') . 'b'
            . $draw('display:inline;width:30mm;height:10mm') . 'c' . $draw('margin:auto;width:40mm;height:10mm;background:#EEE')
            . $draw('position:absolute;left:100mm;top:100mm;width:20mm;height:20mm;background:#DDD')
            . $draw('position:relative;left:10mm;width:20mm;height:20mm;background:#CCC') . 'd'
            . $draw('width:100%;height:5mm;background:#BBB') . 'e</page>',
        'hash' => 'f9ac6bac344d332e45f30f1d1b4c378cef552095',
    ],
    'draw-on-several-pages' => [
        'desc' => 'draw tags that do not fit on the page, in a div with a hidden overflow, and higher than the page',
        'html' => '<page backbottom="10mm">' . str_repeat('x'.$draw('width:60mm;height:45mm;border:dotted 1px red'),12)
            . str_repeat($draw('display:inline;width:60mm;height:30mm;background:#EEE'),12)
            . '<div style="overflow:hidden;height:20mm;width:50mm">' . $draw('width:100mm;height:50mm;background:#FEE') . '</div>'
            . $draw('width:50mm;height:400mm') . '</page>',
        'hash' => '84096aa9fb09a007039d746a5ff4504c8e70058c',
    ],
    'draw-in-justified-text' => [
        'desc' => 'draw tag in a justified text, and inline draw tag in a text aligned on the right',
        'html' => '<page><div style="text-align:justify;width:60mm;' . $border . '">' . str_repeat('lorem ipsum ', 12) . '<br>a b c'
            . $draw('width:10mm;height:5mm') . 'd</div><div style="width:60mm;text-align:right;' . $border . '">z '
            . $draw('display:inline;width:10mm;height:5mm') . '</div></page>',
        'hash' => '7921de58fb4c50a2698a2f1623389d546969e46a',
    ],
    'draw-in-draw' => [
        'desc' => 'draw tag in a draw tag: an exception is thrown',
        'html' => '<page>' . $draw('width:50mm;height:20mm',$draw('width:5mm;height:5mm')) . '</page>',
        'hash' => 'e885a535d5935ec0850d980735fbcf2de23222a9',
    ],
    'draw-without-width' => [
        'desc' => 'draw tag without width: nothing is visible, but its height is used',
        'html' => '<page>' . $draw('height:20mm') . 'x</page>',
        'hash' => '91f111fbfe91ed7db54ed2db900ad0ffa5cd3c52',
    ],
    'draw-with-rounded-corners' => [
        'desc' => 'draw tags with a border-radius: the drawing is cut on the rounded corners',
        'html' => '<page><draw style="width:30mm;height:20mm;border:solid 1mm red;border-radius:8mm">'
            . '<rect x="0" y="0" w="30mm" h="20mm" style="fill:#0AF"></rect></draw>'
            . '<draw style="width:30mm;height:20mm;border-radius:50%"><rect x="0" y="0" w="30mm" h="20mm" style="fill:#0AF"></rect></draw></page>',
        'hash' => '8b8d978bc723d637ff804e8ee05833a30a9f62f4',
    ],
    'draw-inline-wrap' => [
        'desc' => 'inline draw tags in a text, that do not all fit on the same line',
        'html' => '<page>' . str_repeat('some words '.$draw('display:inline;width:55mm;height:10mm;background:#EEE'),9) . '</page>',
        'hash' => 'f97a581fc45be27f7f17273dfedacd7fc520868d',
    ],
];

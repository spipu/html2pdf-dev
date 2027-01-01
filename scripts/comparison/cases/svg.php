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
    'paths' => [
        'desc' => 'path tags: lines without letter, end of a relative path, curves that continue the previous one, turned arcs, too small arcs',
        'html' => '<page><draw style="width:180mm;height:120mm">' . implode(
            '',
            array_map(
                static fn ($index, $path) => '<g transform="translate(' . ($index % 6 * 30) . 'mm ' . (intdiv($index, 6) * 30) . 'mm)">'
                    . '<rect x="0" y="0" w="100" h="100" style="stroke:#999;stroke-width:0.1mm;fill:none"></rect>'
                    . '<path style="fill:#FCC;stroke:#C00;stroke-width:0.4mm" d="' . $path . '"></path></g>',
                range(0, 17),
                [
                    'M 10 10 l 20 0 m 20 30 l 30 0 l 0 30 z l -30 20',
                    'm 20 20 l 20 0 l 0 20 z m 30 30 l 20 0 l 0 20 z',
                    'M 10 10 50 20 80 80',
                    'm 10 10 40 10 30 60 z',
                    'M 10 80 Q 50 0 90 80',
                    'M 10 50 q 10 -40 20 0 t 20 0 T 70 50 t 20 0',
                    'M 10 50 T 50 20 T 90 80',
                    'M 10 50 C 10 10 40 10 40 50 S 70 90 90 50',
                    'M 10 50 c 0 -30 20 -30 25 0 s 20 30 25 0 s 20 -30 25 0',
                    'M 10 80 S 50 0 90 80',
                    'M 20 50 A 40 20 0 0 0 80 50',
                    'M 20 50 A 40 20 45 0 1 80 50',
                    'M 30 50 A 30 15 45 1 0 60 60',
                    'M 30 50 a 30 15 -30 1 1 20 10',
                    'M 20 50 A 10 5 30 0 1 80 60',
                    'M 20 50 A 0 5 30 0 1 80 60',
                    'M 20 50 A 30 30 0 1 1 50 80 Z',
                    'M 10 10 H 80 v 30 h -40 V 80 z',
                ]
            )
        ) . '</draw></page>',
        'hash' => '47b5d4909783d77663cff417f00940e5afd615c5',
    ],
    'points' => [
        'desc' => 'polygon then polyline tags: usual points, units, values without separator, lone last coordinate, only one coordinate, value that is not valid',
        'html' => '<page><draw style="width:180mm;height:60mm">' . implode(
            '',
            array_map(
                static fn ($index, $points) => '<g transform="translate(' . ($index * 30) . 'mm 0)">' . implode(
                    '',
                    array_map(
                        static fn ($tag, $y) => "<g transform=\"translate(0 {$y}mm)\">"
                            . '<rect x="0" y="0" w="100" h="100" style="stroke:#999;stroke-width:0.1mm;fill:none"></rect>'
                            . "<$tag style=\"fill:#FCC;stroke:#C00;stroke-width:0.4mm\" points=\"$points\"></$tag></g>",
                        ['polygon', 'polyline'],
                        [0, 30]
                    )
                ) . '</g>',
                range(0, 5),
                [
                    '10,10 80,10 80,60 40,90',
                    '5mm 10%, 20mm 10%, 20mm 20mm',
                    '10 80.5.5 20 60-5 80 50',
                    '10 10 80 10 80 60 30',
                    '50',
                    '10 10 80 10 a 60',
                ]
            )
        ) . '</draw></page>',
        'hash' => 'fd3a00676a879df3a278c0e236e5e56448943071',
    ],
    'styles-and-rotations' => [
        'desc' => 'no fill, then no stroke, in a group that has them, opacity of one shape only, null opacity, rotations around the center of the red squares',
        'html' => '<page><draw style="width:180mm;height:60mm;border:solid 1px #999">'
            . '<g style="fill:#00F;stroke:#C00;stroke-width:1mm"><rect x="5mm" y="5mm" w="20mm" h="15mm" style="fill:none"></rect>'
            . '<rect x="35mm" y="5mm" w="20mm" h="15mm" style="stroke:none"></rect><line x1="35mm" y1="25mm" x2="55mm" y2="25mm" style="stroke:none"></line></g>'
            . '<rect x="62mm" y="10mm" w="46mm" h="5mm" style="fill:#000"></rect>'
            . '<rect x="65mm" y="5mm" w="15mm" h="15mm" style="fill:#F00;fill-opacity:0.5;stroke:#00F;stroke-width:1mm"></rect>'
            . '<rect x="90mm" y="5mm" w="15mm" h="15mm" style="fill:#0A0"></rect>'
            . '<rect x="115mm" y="5mm" w="20mm" h="15mm" style="fill:#00F;fill-opacity:0;stroke:#C00"></rect>'
            . implode(
                '',
                array_map(
                    static fn ($x, $angle) => "<rect x=\"{$x}mm\" y=\"35mm\" w=\"15mm\" h=\"15mm\" style=\"stroke:#C00;fill:none\"></rect>"
                        . "<rect x=\"{$x}mm\" y=\"35mm\" w=\"15mm\" h=\"15mm\" style=\"stroke:#00F;fill:none\" transform=\"rotate($angle " . ($x + 7.5) . 'mm 42.5mm)"></rect>',
                    [10, 45, 80, 115],
                    [0, 20, 45, -70]
                )
            )
            . '</draw></page>',
        'hash' => '5cfaa48fd524661795d7efb161fa10b50f06528e',
    ],
    'wrong-values' => [
        'desc' => 'colors and opacities that are not valid, and none in upper case: the values of the group are kept',
        'html' => '<page><draw style="width:180mm;height:30mm;border:solid 1px #999">'
            . '<g style="fill:#00F;stroke:#C00;stroke-width:1mm;fill-opacity:0.5">' . implode(
                '',
                array_map(
                    static fn ($index, $style) => '<rect x="' . (5 + 30 * $index) . "mm\" y=\"5mm\" w=\"20mm\" h=\"15mm\" style=\"$style\"></rect>",
                    range(0, 4),
                    ['fill:NONE', 'fill:wrong', 'stroke:wrong', 'fill-opacity:wrong', 'stroke-width:3mm']
                )
            ) . '</g></draw></page>',
        'hash' => '92b3ad36a5c43104991bd4dbb0c0ed798ebe35b3',
    ],
];

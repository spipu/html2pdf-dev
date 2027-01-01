<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'borders-and-rotations' => [
        'desc' => 'div with borders, padding, margins, background and rounded corners, then the 3 rotations',
        'html' => '<page><div style="border:solid 1mm red;padding:3mm;margin:2mm 4mm;background:#EEE;border-radius:3mm;width:80mm">a'
            . '<div style="text-align:right;border:dotted 1px blue">b</div></div>'
            . '<div style="rotate:90;border:solid 1px red;width:60mm;height:20mm;vertical-align:middle;text-align:center">rot90</div>'
            . '<div style="rotate:180;width:40mm">rot180</div><div style="rotate:270;width:40mm;height:15mm">rot270</div></page>',
        'hash' => 'e7d156588cd999b016073ad9d8d279bb0ec4e997',
    ],
    'overflow-hidden' => [
        'desc' => 'content bigger than a div with a hidden overflow: the visible part depends on the alignments',
        'html' => '<page>'
            . '<div style="overflow:hidden;width:30mm;height:10mm;border:solid 1px red;text-align:right;vertical-align:bottom">'
            . str_repeat('long text ', 30)
            . '</div><div style="overflow:hidden;rotate:90;width:30mm;height:10mm;text-align:center;vertical-align:middle">'
            . str_repeat('x ', 30) . '</div>after</page>',
        'hash' => '64d79347cd55b2e6f213a6ba0c94a30af12c7e4c',
    ],
    'positions-and-page-breaks' => [
        'desc' => 'absolute, relative and inline positions, automatic margins, forced page breaks before and after a div',
        'html' => '<page><div style="position:absolute;left:50mm;top:60mm;width:40mm;border:solid 1px red">abs'
            . '<div style="position:relative;left:3mm">rel</div></div><div style="display:inline;width:20mm">i1</div>'
            . '<div style="display:inline">i2</div>t<div style="margin:auto;width:50mm;border:solid 1px">auto</div>'
            . '<div style="page-break-before:always">new</div><div style="page-break-after:always">last</div>end</page>',
        'hash' => '75c47561c8738f36ccac82a154356a5fd22cf4e4',
    ],
    'blocks-on-several-pages' => [
        'desc' => 'div with a fixed height: the ones that do not fit go to the next page, except with the html2pdf-same-page class',
        'html' => '<page backtop="10mm" backbottom="10mm"><page_header>head</page_header>'
            . '<page_footer>foot [[page_cu]]/[[page_nb]]</page_footer>'
            . str_repeat('<div style="height:40mm;border:solid 1px red">block</div>', 15)
            . '<div class="html2pdf-same-page" style="height:60mm">same</div></page>',
        'hash' => '6b86833c21da47b45f872dfa447fab3ef68065af',
    ],
    'fieldset-blockquote-pre-code' => [
        'desc' => 'fieldset with its legend, nested fieldset, fieldset without legend, blockquote, pre and code',
        'html' => '<page><fieldset style="border:solid 1px red;padding:3mm"><legend style="border:solid 1px blue">Leg</legend>content'
            . '<fieldset><legend>In</legend>x</fieldset></fieldset><fieldset>none</fieldset><blockquote>quote</blockquote>'
            . "<pre>a  b\n c</pre><code>x   y</code></page>",
        'hash' => '83127a1979e37f767fada0ea3d94d2b2d6ee21f2',
    ],
    'border-radius-values' => [
        'desc' => 'border-radius with one, two, three and four values, in two directions, in percent, and too big for the block',
        'html' => '<page>' . implode('', array_map(
            static fn ($radius) => '<div style="border:solid 1mm red;background:#CCF;width:60mm;height:15mm;border-radius:' . $radius . '">'
                . $radius . '</div>',
            ['5mm', '5mm 0', '5mm 0 2mm', '5mm 0 2mm 7mm', '10mm 2mm / 5mm', '50%', '10% / 50%', '100mm', '20mm 5mm 5mm 5mm']
        )) . '</page>',
        'hash' => '521897b98a4af42deae10606ce40cfc92e92054d',
    ],
    'overflow-hidden-with-rounded-corners' => [
        'desc' => 'images and texts bigger than a div with a hidden overflow: they are cut on its rounded corners, with borders, paddings and a rotation',
        'html' => '<page><div style="overflow:hidden;width:30mm;height:20mm;border:solid 1mm red;border-radius:8mm">'
            . '<img src="' . $logo . '" style="width:50mm"></div>'
            . '<div style="overflow:hidden;width:30mm;height:20mm;border:solid 1mm red;border-radius:8mm;padding:2mm">'
            . '<img src="' . $logo . '" style="width:50mm"></div>'
            . '<div style="overflow:hidden;width:20mm;height:20mm;border-radius:50%;background:#CCF">' . str_repeat('text ', 60) . '</div>'
            . '<div style="overflow:hidden;width:30mm;height:20mm;border:solid 1mm red;border-radius:8mm;rotate:90">'
            . '<img src="' . $logo . '" style="width:50mm"></div></page>',
        'hash' => '3b0dd76877e75b50f8395fe283257d18f6ce3680',
    ],
    'blocks-in-cells' => [
        'desc' => 'div with a hidden overflow, with an absolute position or with a rotation, and fieldset, in the cells of a table',
        'html' => '<page><table style="width:100%"><tr><td style="width:50%">'
            . '<div style="overflow:hidden;width:20mm;height:8mm;text-align:center">' . str_repeat('wide ', 20)
            . '</div><div style="position:absolute;right:0;bottom:0">abs</div></td><td style="text-align:right">'
            . '<div style="rotate:270;border:solid 1px">rot</div><fieldset>pre<legend>L</legend>c</fieldset></td></tr></table>'
            . '</page>',
        'hash' => '71d4ac02d4c5fbda8e319f57691877bfb0378498',
    ],
    'higher-than-the-page' => [
        'desc' => 'div with a content higher than the page: an exception is thrown',
        'html' => '<page><div style="border:solid 1px red">' . str_repeat('line<br>', 90) . '</div></page>',
        'hash' => 'dda35cd73bc26d2b767a36d0d761c40c23e28a90',
    ],
    'wider-than-the-page' => [
        'desc' => 'div wider than the page: it is cut by the page',
        'html' => '<page><div style="width:300mm;border:solid 1px">wide</div>after</page>',
        'hash' => '47ed079b10aad018df13e528086c8245a02cc6f8',
    ],
    'background-image' => [
        'desc' => 'background image of a div with rounded corners and a double border, and of a table',
        'html' => '<page><div style="background-image:url(' . $logo
            . ');width:60mm;height:20mm;border-radius:4mm;border:double 1mm blue">bg</div><table style="background-image:url('
            . $logo . ')"><tr><td>bg</td></tr></table></page>',
        'hash' => '9ae21f713f94a7c90eae1993b559cc0886c4da60',
    ],
    'missing-certificate' => [
        'desc' => 'cert tag with a certificate that does not exist: its content is displayed, the document is not signed',
        'html' => '<page>'
            . '<cert src="/none.pem" privkey="/none" name="n" location="l" reason="r" contactinfo="c" style="border:solid 1px;width:50mm">signed <b>x</b></cert>after'
            . '</page>',
        'hash' => '709911954e60ecc10a3396b84fe65f50d7dfbb6b',
    ],
    'unauthorized-certificate' => [
        'desc' => 'cert tag with a forbidden scheme: an exception is thrown',
        'html' => '<page><cert src="phar://x.pem" privkey="/none" name="n" location="l" reason="r" contactinfo="c">signed</cert></page>',
        'hash' => '42078c714408b91ae9481ac3d7e534dfea706244',
    ],
    'pre-and-code' => [
        'desc' => 'pre and code tags with a CSS style, empty, in a div and in cells, and pre that goes to the next page',
        'html' => "<style>pre{color:red;margin:3mm} code{font-size:8pt;background:#EEE}</style><page>a"
            . "<pre style=\"border:solid 1px;padding:2mm\">x  y\n  <b>z</b>\n\tt</pre>b"
            . "<pre></pre><code style=\"color:blue\">c  d\ne</code>f<div><pre>in</pre><code>co</code></div><table border=\"1\"><tr><td>"
            . "<pre>td\n td2</pre></td><td style=\"width:40mm;text-align:right\">r<code>q  r</code></td></tr></table><pre>"
            . str_repeat("line  x\n", 60) . "</pre>end</page>",
        'hash' => 'e71f2abb51be79e63e843cc9baf0c9618a482e8a',
    ],
    'centered-absolute' => [
        'desc' => 'automatic margins on div and draw tags with an absolute or relative position',
        'html' => '<page><div style="position:absolute;margin:auto;width:50mm;top:30mm;border:solid 1px">abs auto</div>'
            . '<div style="position:relative;margin:auto;width:50mm;border:solid 1px">rel</div>'
            . $draw('position:relative;margin:auto;width:40mm;height:10mm')
            . $draw('position:absolute;margin:auto;top:80mm;width:40mm;height:10mm') . '</page>',
        'hash' => 'e5ed3ed4585b02efce74d90f1f34afb28081f23d',
    ],
    'text-after-absolute' => [
        'desc' => 'texts before and after absolute div and draw tags with automatic margins: they are not moved',
        'html' => '<page>a<div style="position:absolute;margin:auto;width:50mm;top:30mm;background:#EEE">abs</div>b<br>'
            . '<div style="position:absolute;margin:auto;width:50mm;top:40mm;background:#EEE">abs</div>c<br>'
            . '<draw style="position:absolute;margin:auto;width:50mm;height:5mm;top:50mm;background:#EEE"></draw>d</page>',
        'hash' => 'd9931617adfa1891ae5ab2ff6f12801f06719df8',
    ],
    'background-repeat' => [
        'desc' => 'background image: all the repeat values, with positions in words, in mm and in percent',
        'html' => '<page><div style="background:url(' . $logo . ') no-repeat;width:80mm;height:30mm">a</div><div style="background:url('
            . $logo . ') no-repeat right bottom;width:80mm;height:30mm">a</div><div style="background:url(' . $logo
            . ') repeat-x 5mm 20%;width:80mm;height:30mm">a</div><div style="background:url(' . $logo
            . ') repeat-y center;width:80mm;height:30mm">a</div></page>',
        'hash' => '283867b27af5501802cae14652a654d0aec248d6',
    ],
    'border-radius-types' => [
        'desc' => 'rounded corners with each type of border, on all the sides and on two sides only',
        'html' => '<page>'
            . implode('',array_map(fn($t)=>"<div style=\"border:$t 2mm red;border-radius:6mm;width:60mm;height:18mm\">$t</div><div style=\"border-left:$t 2mm red;border-top:$t 1mm blue;border-radius:6mm 0 3mm 0;width:60mm;height:15mm\">$t</div>",['dashed','dotted','double','solid']))
            . '</page>',
        'hash' => 'fef240b2a72030ce76bf1e2fb1d5e66fcba6f8e0',
    ],
    'double-border-radius' => [
        'desc' => 'double borders with one rounded corner, with a radius smaller than the border, with two colors, and next to a solid border',
        'html' => '<page><div style="border:double 2mm red;border-radius:8mm 0 0 0;width:70mm;height:20mm">a</div>'
            . '<div style="border:double 2mm red;border-radius:0 0 8mm 0;width:70mm;height:20mm">b</div>'
            . '<div style="border:double 3mm red;border-radius:2mm;width:70mm;height:20mm">c</div>'
            . '<div style="border-left:double 3mm red;border-top:double 1mm blue;border-radius:9mm 0 0 0;width:70mm;height:20mm">d</div>'
            . '<div style="border:solid 2mm red;border-top:double 2mm blue;border-radius:8mm;width:70mm;height:20mm">e</div></page>',
        'hash' => '8ad1c63748851fdb36058839524b2e9fb213ebbd',
    ],
    'legend-after-content' => [
        'desc' => 'legend that is not the first tag of its fieldset, and legend with a table',
        'html' => '<page>a<fieldset>text first<legend>L1<br>two</legend>c</fieldset><fieldset><div>d</div><legend>L2<table><tr>'
            . '<td>t</td></tr></table></legend>c</fieldset></page>',
        'hash' => 'b885704651489484df101bc5ce9084f726d497be',
    ],
    'content-in-percent' => [
        'desc' => 'blocks with a padding or a border, that contain a table, a list, an image or another block with a width of 100%',
        'html' => '<page>' . implode('', array_map(
            static fn ($content) => '<div style="padding:3mm;background:#FCC">' . $content . '</div><br>'
                . '<div style="width:70mm;padding:3mm;border:solid 1mm #900;background:#FCC">' . $content . '</div><br>',
            [
                'text only',
                '<table style="width:100%;background:#CFC"><tr><td style="width:100%">table</td></tr></table>',
                '<ul style="background:#CFC"><li>list</li></ul>',
                '<img src="' . $logo . '" style="width:100%;height:5mm">',
                '<div style="background:#CCF;padding:2mm"><table style="width:100%;background:#CFC"><tr><td style="width:100%">table</td></tr></table></div>',
            ]
        )) . '</page>',
        'hash' => '3170729e59471ad3001391210ac2407d924ff3a2',
    ],
    'background-size' => [
        'desc' => 'background image with each type of size, repeated or not, centered or not, with rounded corners, and in a cell',
        'html' => '<page>' . implode('', array_map(
            static fn ($style) => '<div style="width:80mm;height:22mm;border:solid 1px #900;background-image:url(' . $logo . ');' . $style . '">'
                . $style . '</div>',
            [
                'background-repeat:no-repeat',
                'background-size:contain',
                'background-size:contain;background-repeat:no-repeat;background-position:center center',
                'background-size:cover',
                'background-size:cover;background-repeat:no-repeat;background-position:center center;border-radius:5mm',
                'background-size:20mm',
                'background-size:25% 50%;background-repeat:repeat-x',
                'background-size:auto 10mm;background-repeat:no-repeat;background-position:right bottom',
                'background-size:-10mm;background-repeat:no-repeat',
            ]
        )) . '<table><tr><td style="width:80mm;height:22mm;border:solid 1px #900;background:url(' . $logo
            . ') no-repeat center center;background-size:50%">td</td></tr></table></page>',
        'hash' => '40fbca3ebb24ed6c4be21e3bcd5331b121df395e',
    ],
    'background-position-zero' => [
        'desc' => 'background positions with a 0, a single 0, several spaces, and a position written before the image',
        'html' => '<page>' . implode('', array_map(
            static fn ($position) => '<div style="width:80mm;height:22mm;border:solid 1px #900;background:url(' . $logo . ') no-repeat '
                . $position . '">' . $position . '</div>',
            [
                '0 10mm',
                '10mm 0',
                '0 0',
                '0',
                '0    10mm',
            ]
        )) . '<div style="width:80mm;height:22mm;border:solid 1px #090;background:5mm 10mm url(' . $logo . ') no-repeat">before</div>'
            . '<div style="width:80mm;height:22mm;border:solid 1px #009;background-image:url(' . $logo . ');background-repeat:no-repeat;'
            . 'background-position:0">background-position: 0</div></page>',
        'hash' => 'dae3f82037d38853fc46cb6f14827f8cd6bd1293',
    ],
    'attributes-in-values' => [
        'desc' => 'a width and a height written inside the values of other attributes are not read: the div has the full width',
        'html' => '<page><div title="width=300" data-height="40" style="border:solid 1px #900">div without width and height</div>'
            . '<div style="border:solid 1px #090">next div</div></page>',
        'hash' => 'f792be1665789f830fda2f81caf8b07d310c9ec9',
    ],
    'spaces-around-blockquote-and-pre' => [
        'desc' => 'line breaks around the blockquote and pre tags: no space at the start of the texts',
        'html' => "<page>first text\n<blockquote>\nquote\n</blockquote>\nsecond text\n<pre>a  b\n  c</pre>\nthird text</page>",
        'hash' => 'd5540d6afd4bb7c6adae2c81e5af7456044609dd',
    ],
    'colors' => [
        'desc' => 'texts, backgrounds, borders and drawing with opacity, !important, spaces in the colors, and colors that are not valid (ignored)',
        'html' => '<style>td{width:90mm;border:solid 1px #999;color:blue} .important{color:red !important;font-weight:bold !important}</style><page><table>'
            . '<tr><td>half red text</td><td><span style="color:rgba(255, 0, 0, 0.5)">text</span></td></tr>'
            . '<tr><td>bold red text</td><td><span class="important">text</span></td></tr>'
            . '<tr><td>blue texts: colors not valid</td><td><span style="color:inherit">text</span> <span style="color:rouge">text</span></td></tr>'
            . '<tr><td>light gray background</td><td><div style="background:rgba(0, 0, 0, 10%)">text</div></td></tr>'
            . '<tr><td>no background</td><td><div style="background:rgba(0,0,0,0)">text</div><div style="background-color:gris">text</div></td></tr>'
            . '<tr><td>red border</td><td><div style="border:solid 1mm rgb(255, 0, 0)">text</div></td></tr>'
            . '<tr><td>half red border</td><td><div style="border:solid 1mm rgba(255, 0, 0, 0.5)">text</div></td></tr>'
            . '<tr><td>almost black, then dark red background</td><td><div style="background:rgb(1, 2, 3);color:white">text</div>'
            . '<div style="background:rgb(128, 1, 1);color:white">text</div></td></tr>'
            . '<tr><td>red line, no fill</td><td><draw style="width:20mm;height:6mm"><rect x="1mm" y="1mm" w="15mm" h="4mm" style="fill:gris;stroke:red"></rect></draw></td></tr>'
            . '</table></page>',
        'hash' => '37d4f1bb278ecb42d5a0eab3d87601165ff54a20',
    ],
    'borders-changed-by-side' => [
        'desc' => 'border of 1 mm on the four sides, changed by the properties written on the left',
        'html' => '<style>td{border:solid 1px #999} div,input{width:40mm;border:solid 1mm red}</style><page><table>'
            . implode(
                '',
                array_map(
                    static fn ($style) => "<tr><td style=\"width:80mm\">$style</td><td style=\"width:50mm\"><div style=\"$style\">text</div></td>"
                        . "<td style=\"width:50mm\"><input type=\"text\" name=\"field\" value=\"text\" style=\"$style\"></td></tr>",
                    [
                        'border-width:0',
                        'border-top-width:0',
                        'border-width:1mm 0',
                        'border-width:50%',
                        'border-style:none',
                        'border-style:none;border-width:2mm',
                        'border-left-style:hidden',
                        'border-style:double',
                        'border-color:blue green',
                        'border-top:none',
                    ]
                )
            )
            . '</table></page>',
        'hash' => '45e85cec8c264862bf8b0a70a6bed8ee41110f14',
    ],
    'image-addresses' => [
        'desc' => 'image of a background and of a bullet, with an address without quote, with quotes, with spaces, then with the data of the image',
        'html' => '<style>td{border:solid 1px #999} div{width:70mm;height:20mm;border:solid 1px #900}</style><page><table>'
            . implode(
                '',
                array_map(
                    static fn ($title, $url) => "<tr><td style=\"width:40mm\">$title</td><td><div style='background:#EEE $url no-repeat'>text</div></td>"
                        . "<td style=\"width:50mm\"><ul style='list-style-image:$url'><li>text</li></ul></td></tr>",
                    [
                        'no quote',
                        'quotes',
                        'spaces and quotes',
                        'data',
                        'none',
                    ],
                    [
                        "url($logo)",
                        "url(\"$logo\")",
                        "url( \"$logo\" )",
                        'url(data:image/gif;base64,' . base64_encode(file_get_contents($logo)) . ')',
                        'none',
                    ]
                )
            )
            . '</table></page>',
        'hash' => '91dce94812da2e84b2a1b61b5f4d0eb5932d6eac',
    ],
    'opposite-sides' => [
        'desc' => 'absolute blocks in absolute blocks of 90 mm x 20 mm, with their opposite sides: stretched if they have no size, on the left and on the top if not. The gray blocks have no position: they are not used',
        'html' => '<page style="font-size:7pt">'
            . implode(
                '',
                array_map(
                    static fn ($index, $style) => '<div style="position:absolute;left:' . (5 + ($index % 2) * 100) . 'mm;top:' . (5 + intdiv($index, 2) * 25)
                        . "mm;width:90mm;height:20mm;border:solid 1px #999\"><div style=\"position:absolute;background:#FBB;$style\">$style</div></div>",
                    range(0, 11),
                    [
                        'width:50mm;height:5mm;left:0;right:0',
                        'width:50mm;height:5mm;left:10mm;right:0',
                        'width:50mm;height:5mm;top:0;bottom:0',
                        'width:50mm;height:5mm;right:0;bottom:0',
                        'left:0;right:0',
                        'left:10mm;right:5mm',
                        'left:0;right:0;top:0;bottom:0',
                        'left:5mm;right:5mm;top:2mm;bottom:2mm',
                        'width:50%;top:0;bottom:0',
                        'left:0;right:0;margin:1mm 3mm;padding:2mm;border:solid 1mm red',
                        'left:0;right:0;top:0;bottom:0;vertical-align:middle;text-align:center',
                        'left:60mm;right:60mm',
                    ]
                )
            )
            . implode(
                '',
                array_map(
                    static fn ($index, $style) => '<div style="position:absolute;left:' . (5 + $index * 65) . 'mm;top:160mm;width:60mm;height:20mm;border:solid 1px #999">'
                        . "<div style=\"margin-left:10mm;width:30mm;height:12mm;background:#CCC\"><div style=\"background:#FBB;$style;position:absolute\">$style</div></div></div>",
                    range(0, 2),
                    [
                        'left:0;right:0',
                        'width:50%;bottom:0',
                        'right:0;bottom:0',
                    ]
                )
            )
            . '</page>',
        'hash' => 'e9ab48024c95c1dd765a7e4ce05a121c9ac01fd0',
    ],
    'background-position-keywords' => [
        'desc' => 'the image is at the place written in each block: a keyword alone is centered in the other direction, and the keywords can be in any order',
        'html' => '<style>td{border:solid 1px #999;width:58mm}</style><page><table><tr>'
            . implode(
                '</tr><tr>',
                array_map(
                    static fn ($positions) => implode(
                        '',
                        array_map(
                            static fn ($position) => '<td><div style="width:56mm;height:18mm;background:url(' . $logo . ') no-repeat;background-size:12mm;'
                                . "background-position:$position\">$position</div></td>",
                            $positions
                        )
                    ),
                    [
                        ['top left', 'top', 'top right'],
                        ['left', 'center', 'right'],
                        ['bottom left', 'bottom', 'bottom right'],
                        ['left top', 'top center', 'right top'],
                        ['center left', '20mm 5mm', 'center right'],
                        ['5mm bottom', 'center bottom', '80% bottom'],
                    ]
                )
            )
            . '</tr></table></page>',
        'hash' => '9a877fceabf97a72ba984da2b40a63d40eb5e952',
    ],
    'upper-case-keywords' => [
        'desc' => 'the keywords in upper case give the same result as in lower case: each line is drawn twice',
        'html' => '<style>div{width:60mm}</style><page>' . implode(
            '',
            array_map(
                static fn ($style) => "<div style=\"$style\">text</div><div style=\"" . strtoupper($style) . '">text</div><br>',
                [
                    'border: 1mm dashed red',
                    'border: 1mm double blue',
                    'border: solid 1mm green; border-left: none',
                    'border: solid 1px gray; margin: auto; font-size: x-large',
                    'border: solid 1px gray; position: relative; left: 20mm',
                    'border: solid 1px gray; height: 15mm; vertical-align: bottom',
                ]
            )
        ) . '</page>',
        'hash' => '475f091eb81124da950e7d29a982d7161220a867',
    ],
    'borders-by-side' => [
        'desc' => 'color, style, width and radius of each side of a border',
        'html' => '<page>' . implode(
            '<br>',
            array_map(
                static fn ($name, $style) => "<div style=\"width:60mm;height:20mm;border:solid 1mm #000;$style\">$name</div>",
                ['colors', 'styles', 'widths', 'corners'],
                [
                    'border-top-color:#F00;border-right-color:#0F0;border-bottom-color:#00F;border-left-color:#FF0',
                    'border-top-style:dashed;border-right-style:dotted;border-bottom-style:double;border-left-style:none',
                    'border-top-width:0.5mm;border-right-width:2mm;border-bottom-width:3mm;border-left-width:4mm',
                    'border-top-left-radius:2mm;border-top-right-radius:4mm 2mm;border-bottom-right-radius:6mm;border-bottom-left-radius:8mm 3mm',
                ]
            )
        ) . '</page>',
        'hash' => '8e020290c53ab0e9ab911b3fef64a78e313fa20b',
    ],
    'shorthand-after-longhand' => [
        'desc' => 'the last property written is used: a side then all the sides, and the color and the border of a hr in both orders',
        'html' => '<page>' . implode(
            '<br>',
            array_map(
                static fn ($style) => "<div style=\"width:60mm;height:15mm;$style\">text</div>",
                [
                    'border-top:solid 3mm #F00;border:dashed 1mm #00F',
                    'border:dashed 1mm #00F;border-top:solid 3mm #F00',
                    "$border;margin-left:20mm;margin:5mm",
                    "$border;padding-left:20mm;padding:2mm",
                    "$border;background-color:#F00;background:#0F0",
                    'border:solid 1mm #000;border-top-left-radius:8mm;border-radius:2mm',
                ]
            )
        ) . '<hr style="border:solid 1mm #00F;color:#F00"><hr style="color:#F00;border:solid 1mm #00F"></page>',
        'hash' => 'eb6da4778a786c1181d9ed8d34ad8d9f1c50bd2c',
    ],
    'sides-in-percent' => [
        'desc' => 'absolute blocks placed in percent and in other units, in a block with a padding and a border, with margins on the right and on the bottom',
        'html' => '<page><div style="position:relative;width:100mm;height:50mm;padding:10mm;border:solid 5mm #CCC">'
            . '<div style="position:absolute;top:50%;left:50%;width:10mm;height:10mm;background:#F00"></div>'
            . '<div style="position:absolute;bottom:25%;right:25%;width:10mm;height:10mm;background:#00F"></div>'
            . '<div style="position:absolute;right:5mm;bottom:5mm;margin-right:10mm;margin-bottom:10mm;width:20mm;height:10mm;' . $border . '">m</div>'
            . '<div style="position:absolute;left:10%;right:20px;top:5%;bottom:70pt;' . $border . '">units</div></div></page>',
        'hash' => '930d5c174c28580b4e1b11065f0ffc3f1f36f3f4',
    ],
    'stretched-blocks' => [
        'desc' => 'each kind of absolute block stretched between its opposite sides',
        'html' => '<page><div style="position:relative;width:150mm;height:100mm;' . $border . '">' . implode(
            '',
            array_map(
                static fn ($tag, $top) => "<$tag style=\"position:absolute;left:10mm;right:20mm;top:{$top}mm;bottom:" . (80 - $top) . "mm;$border\">$tag</$tag>",
                ['div', 'blockquote', 'fieldset', 'pre'],
                [5, 30, 55, 75]
            )
        ) . '</div></page>',
        'hash' => 'd8ab273dd11767be9991901d701c3afc94584a3d',
    ],
    'sizes-in-percent' => [
        'desc' => 'maximum sizes, height and margins in percent, null and negative paddings and indents',
        'html' => '<page><div style="width:150mm;height:120mm;' . $border . '">' . implode(
            '',
            array_map(
                static fn ($style) => "<div style=\"$border;$style\">$style</div>",
                [
                    'width:50%;height:10%',
                    'width:50%;margin-top:5%',
                    'width:50%;margin-left:10%;margin-bottom:5%',
                    'width:60mm;padding:5%',
                    'width:60mm;padding-left:-2mm',
                    'width:60mm;text-indent:10%',
                    'width:60mm;text-indent:-2mm',
                ]
            )
        ) . '<img src="' . $logo . '" style="max-width:20%"><img src="' . $logo . '" style="max-height:5%"></div></page>',
        'hash' => '9a849be68c2fc0d2b8db68a1260f77e9451a382c',
    ],
    'wrong-borders' => [
        'desc' => 'borders without width, without style, with a null width, with a wrong color, and with too many values',
        'html' => '<page>' . implode(
            '<br>',
            array_map(
                static fn ($style) => "<div style=\"width:80mm;border:solid 1mm #00F;$style\">$style</div>",
                [
                    'border:solid',
                    'border:hidden',
                    'border:solid 0 #F00',
                    'border:solid 1mm wrong',
                    'border-width:1mm 2mm 3mm 4mm 5mm',
                    'border-left:hidden',
                    'border-radius:1mm 2mm 3mm 4mm 5mm',
                    'border-radius:1mm / 2mm / 3mm',
                    'border-top-left-radius:1mm 2mm 3mm',
                ]
            )
        ) . '</page>',
        'hash' => '7bf62bec01da39dbfc03f8bb14ac8a8599dfdeef',
    ],
    'displays' => [
        'desc' => 'inline, block and none displays, and an unknown one',
        'html' => '<page>' . implode(
            '',
            array_map(
                static fn ($display) => "before<div style=\"width:30mm;$border;display:$display\">$display</div>after<br>",
                ['inline', 'block', 'none', 'unknown']
            )
        ) . '</page>',
        'hash' => '0f803eca5f950159af7e8f28bb7b50a46687d2fa',
    ],
];

<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'borders-and-rotations' => [
        'desc' => 'div with borders, padding, margins, background and rounded corners, then the 3 rotations',
        'html' => '<page><div style="border:solid 1mm red;padding:3mm;margin:2mm 4mm;background:#EEE;border-radius:3mm;width:80mm">a'
            . '<div style="text-align:right;border:dotted 1px blue">b</div></div>'
            . '<div style="rotate:90;border:solid 1px red;width:60mm;height:20mm;vertical-align:middle;text-align:center">rot90</div>'
            . '<div style="rotate:180;width:40mm">rot180</div><div style="rotate:270;width:40mm;height:15mm">rot270</div></page>',
        'hash' => '3af1153038fd61f4a8d5fdafbfd1dcdd15026e9f',
    ],
    'overflow-hidden' => [
        'desc' => 'content bigger than a div with a hidden overflow: the visible part depends on the alignments',
        'html' => '<page>'
            . '<div style="overflow:hidden;width:30mm;height:10mm;border:solid 1px red;text-align:right;vertical-align:bottom">'
            . str_repeat('long text ', 30)
            . '</div><div style="overflow:hidden;rotate:90;width:30mm;height:10mm;text-align:center;vertical-align:middle">'
            . str_repeat('x ', 30) . '</div>after</page>',
        'hash' => 'e97d3d9b0fa4d78541d66bcf99dbf5acdb8524eb',
    ],
    'positions-and-page-breaks' => [
        'desc' => 'absolute, relative and inline positions, automatic margins, forced page breaks before and after a div',
        'html' => '<page><div style="position:absolute;left:50mm;top:60mm;width:40mm;border:solid 1px red">abs'
            . '<div style="position:relative;left:3mm">rel</div></div><div style="display:inline;width:20mm">i1</div>'
            . '<div style="display:inline">i2</div>t<div style="margin:auto;width:50mm;border:solid 1px">auto</div>'
            . '<div style="page-break-before:always">new</div><div style="page-break-after:always">last</div>end</page>',
        'hash' => '591d6baed1d6651a0a1bfc2ccd7cca7523f9a313',
    ],
    'blocks-on-several-pages' => [
        'desc' => 'div with a fixed height: the ones that do not fit go to the next page, except with the html2pdf-same-page class',
        'html' => '<page backtop="10mm" backbottom="10mm"><page_header>head</page_header>'
            . '<page_footer>foot [[page_cu]]/[[page_nb]]</page_footer>'
            . str_repeat('<div style="height:40mm;border:solid 1px red">block</div>', 15)
            . '<div class="html2pdf-same-page" style="height:60mm">same</div></page>',
        'hash' => 'c5d6c898f73b9c550b9e4b63ff4ceb93478a34bd',
    ],
    'fieldset-blockquote-pre-code' => [
        'desc' => 'fieldset with its legend, nested fieldset, fieldset without legend, blockquote, pre and code',
        'html' => '<page><fieldset style="border:solid 1px red;padding:3mm"><legend style="border:solid 1px blue">Leg</legend>content'
            . '<fieldset><legend>In</legend>x</fieldset></fieldset><fieldset>none</fieldset><blockquote>quote</blockquote>'
            . "<pre>a  b\n c</pre><code>x   y</code></page>",
        'hash' => '7ea88caef653ec477ca83acda59a0d2ec7dc3c47',
    ],
    'blocks-in-cells' => [
        'desc' => 'div with a hidden overflow, with an absolute position or with a rotation, and fieldset, in the cells of a table',
        'html' => '<page><table style="width:100%"><tr><td style="width:50%">'
            . '<div style="overflow:hidden;width:20mm;height:8mm;text-align:center">' . str_repeat('wide ', 20)
            . '</div><div style="position:absolute;right:0;bottom:0">abs</div></td><td style="text-align:right">'
            . '<div style="rotate:270;border:solid 1px">rot</div><fieldset>pre<legend>L</legend>c</fieldset></td></tr></table>'
            . '</page>',
        'hash' => 'c80dd7739d7505667c4eee1f01074f2f17443e22',
    ],
    'higher-than-the-page' => [
        'desc' => 'div with a content higher than the page: an exception is thrown',
        'html' => '<page><div style="border:solid 1px red">' . str_repeat('line<br>', 90) . '</div></page>',
        'hash' => 'dda35cd73bc26d2b767a36d0d761c40c23e28a90',
    ],
    'wider-than-the-page' => [
        'desc' => 'div wider than the page: it is cut by the page',
        'html' => '<page><div style="width:300mm;border:solid 1px">wide</div>after</page>',
        'hash' => 'd89c2fbce9d75f4cc68f6082d0e4747b5261a243',
    ],
    'background-image' => [
        'desc' => 'background image of a div with rounded corners and a double border, and of a table',
        'html' => '<page><div style="background-image:url(' . $logo
            . ');width:60mm;height:20mm;border-radius:4mm;border:double 1mm blue">bg</div><table style="background-image:url('
            . $logo . ')"><tr><td>bg</td></tr></table></page>',
        'hash' => '0a07b05feb50b70d661e14c0a9ae170291420dd7',
    ],
    'missing-certificate' => [
        'desc' => 'cert tag with a certificate that does not exist: its content is displayed, the document is not signed',
        'html' => '<page>'
            . '<cert src="/none.pem" privkey="/none" name="n" location="l" reason="r" contactinfo="c" style="border:solid 1px;width:50mm">signed <b>x</b></cert>after'
            . '</page>',
        'hash' => '7bdafe973aa3d182d50a4b8032ed3743d5994997',
    ],
    'unauthorized-certificate' => [
        'desc' => 'cert tag with a forbidden scheme: an exception is thrown',
        'html' => '<page><cert src="phar://x.pem" privkey="/none" name="n" location="l" reason="r" contactinfo="c">signed</cert></page>',
        'hash' => 'eb0e4c35f5d4368a3a6695e8811fce2f9ccd1e01',
    ],
    'pre-and-code' => [
        'desc' => 'pre and code tags with a CSS style, empty, in a div and in cells, and pre that goes to the next page',
        'html' => "<style>pre{color:red;margin:3mm} code{font-size:8pt;background:#EEE}</style><page>a"
            . "<pre style=\"border:solid 1px;padding:2mm\">x  y\n  <b>z</b>\n\tt</pre>b"
            . "<pre></pre><code style=\"color:blue\">c  d\ne</code>f<div><pre>in</pre><code>co</code></div><table><tr><td>"
            . "<pre>td\n td2</pre></td><td style=\"text-align:right\">r<code>q  r</code></td></tr></table><pre>"
            . str_repeat("line  x\n", 60) . "</pre>end</page>",
        'hash' => 'b137c9ee3552d4fe65750059b9217717bffcf69f',
    ],
    'centered-absolute' => [
        'desc' => 'automatic margins on div and draw tags with an absolute or relative position',
        'html' => '<page><div style="position:absolute;margin:auto;width:50mm;top:30mm;border:solid 1px">abs auto</div>'
            . '<div style="position:relative;margin:auto;width:50mm;border:solid 1px">rel</div>'
            . $draw('position:relative;margin:auto;width:40mm;height:10mm')
            . $draw('position:absolute;margin:auto;top:80mm;width:40mm;height:10mm') . '</page>',
        'hash' => 'a80dadbe1796ee0207869ea6b8fe9db6b35a9c47',
    ],
    'text-after-absolute' => [
        'desc' => 'texts before and after absolute div and draw tags with automatic margins: they are not moved',
        'html' => '<page>a<div style="position:absolute;margin:auto;width:50mm;top:30mm;background:#EEE">abs</div>b<br>'
            . '<div style="position:absolute;margin:auto;width:50mm;top:40mm;background:#EEE">abs</div>c<br>'
            . '<draw style="position:absolute;margin:auto;width:50mm;height:5mm;top:50mm;background:#EEE"></draw>d</page>',
        'hash' => 'b27f4440916a9574f07070de1fc7070e85bd48cf',
    ],
    'background-repeat' => [
        'desc' => 'background image: all the repeat values, with positions in words, in mm and in percent',
        'html' => '<page><div style="background:url(' . $logo . ') no-repeat;width:80mm;height:30mm">a</div><div style="background:url('
            . $logo . ') no-repeat right bottom;width:80mm;height:30mm">a</div><div style="background:url(' . $logo
            . ') repeat-x 5mm 20%;width:80mm;height:30mm">a</div><div style="background:url(' . $logo
            . ') repeat-y center;width:80mm;height:30mm">a</div></page>',
        'hash' => '70084d65e149637443e8b7924c825cd2b0042a54',
    ],
    'border-radius-types' => [
        'desc' => 'rounded corners with each type of border, on all the sides and on two sides only',
        'html' => '<page>'
            . implode('',array_map(fn($t)=>"<div style=\"border:$t 2mm red;border-radius:6mm;width:60mm;height:18mm\">$t</div><div style=\"border-left:$t 2mm red;border-top:$t 1mm blue;border-radius:6mm 0 3mm 0;width:60mm;height:15mm\">$t</div>",['dashed','dotted','double','solid']))
            . '</page>',
        'hash' => 'bd2e4286e3d4b8b2a089b0036733839cf96d0901',
    ],
    'double-border-radius' => [
        'desc' => 'double borders with one rounded corner, with a radius smaller than the border, with two colors, and next to a solid border',
        'html' => '<page><div style="border:double 2mm red;border-radius:8mm 0 0 0;width:70mm;height:20mm">a</div>'
            . '<div style="border:double 2mm red;border-radius:0 0 8mm 0;width:70mm;height:20mm">b</div>'
            . '<div style="border:double 3mm red;border-radius:2mm;width:70mm;height:20mm">c</div>'
            . '<div style="border-left:double 3mm red;border-top:double 1mm blue;border-radius:9mm 0 0 0;width:70mm;height:20mm">d</div>'
            . '<div style="border:solid 2mm red;border-top:double 2mm blue;border-radius:8mm;width:70mm;height:20mm">e</div></page>',
        'hash' => '1e9f3593859db841e1f1ef727c59a83eb763f940',
    ],
    'legend-after-content' => [
        'desc' => 'legend that is not the first tag of its fieldset, and legend with a table',
        'html' => '<page>a<fieldset>text first<legend>L1<br>two</legend>c</fieldset><fieldset><div>d</div><legend>L2<table><tr>'
            . '<td>t</td></tr></table></legend>c</fieldset></page>',
        'hash' => 'e56989a43f0d97a1556850d8235e402e02aa391b',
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
        'hash' => 'b1d1b5f54e90557298cd5e05b4f4ad78d98e0653',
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
        'hash' => 'bdafbc7ff7e9dfc0d2fc8cd3d124b3cf693a2abf',
    ],
];

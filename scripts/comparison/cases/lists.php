<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'simple' => [
        'desc' => 'list with one item, after a text',
        'html' => '<page>a<ul style="width:60mm"><li>one</li></ul></page>',
        'hash' => 'cf6af8f4a660e629abb1109726ac8ae119c157a2',
    ],
    'nested' => [
        'desc' => 'nested lists with long items, style given to one item, and many lists on several pages',
        'html' => '<page backtop="10mm">' . $ruler . 'a<ul style="width:60mm;background:#EEE"><li>one</li><li>two<ol style="list-style-type:upper-roman"><li>i</li><li>ii '
            . str_repeat('long ', 30) . '</li></ol></li></ul><ol><li style="list-style:square">sq</li><li>n</li></ol>'
            . str_repeat('<ul><li>'.str_repeat('item ', 80).'</li></ul>', 30) . '</page>',
        'hash' => 'b8650403b410522ccdc627ae5efac315b253e81b',
    ],
    'styles' => [
        'desc' => 'all the list styles, and an unknown one, for ul and ol, nested, with a start number',
        'html' => "<page>$lists</page>",
        'hash' => 'b3577827d1a0f86a492d35982f2d32372dbff7be',
    ],
    'image-bullets' => [
        'desc' => 'list with image bullets, borders, backgrounds and upper case texts',
        'html' => '<page><ul style="list-style-image:url(' . $logo . ');border:solid 1px red;background:#EEE">'
            . '<li style="border:solid 1px blue;background:#FEE;text-transform:uppercase">a b</li><li>c</li></ul>'
            . '<ul style="text-transform:uppercase"><li>up</li></ul></page>',
        'hash' => 'de92e01e92a504315abc6c4997708c2b02a121b3',
    ],
    'around-other-tags' => [
        'desc' => 'lists after a text, a paragraph or another list, and in a div, in a cell and in an item',
        'html' => '<page>t<ul><li>a</li></ul>t<p>p</p><ul><li>b</li></ul><ol><li>c</li></ol><ol><li>d</li></ol><ul><li>e</li></ul>'
            . '<p>q</p><div><ul><li>f<table><tr><td><ol><li>g</li></ol></td></tr></table></li></ul></div></page>',
        'hash' => '82c1ef08f4a1d42744d92a9ed59e29828ef3a1fe',
    ],
    'roman-numbers' => [
        'desc' => 'big roman numbers, change to decimal numbers after 3999, and negative start number',
        'html' => '<page><ol style="start:1985;list-style-type:lower-roman">' . str_repeat('<li>r</li>', 10)
            . '</ol><ol style="start:3999;list-style-type:upper-roman"><li>r</li><li>s</li></ol><ol style="start:-3">'
            . '<li>n</li></ol></page>',
        'hash' => '15812cf28c158aaf7f4e90dc4c864a27ec249ecd',
    ],
    'long-numbers' => [
        'desc' => 'alphabetic numbers after z, and roman numbers up to 120, on several pages',
        'html' => '<page><ol style="list-style-type:lower-alpha;start:24">' . str_repeat('<li>r</li>', 40)
            . '</ol><ol style="list-style-type:lower-roman;start:1">' . str_repeat('<li>r</li>', 120) . '</ol></page>',
        'hash' => 'f55744522ec273eea66c3b69c1070c1eabe5a17d',
    ],
    'in-centered-text' => [
        'desc' => 'list in a centered text, item with an image only, and empty item',
        'html' => '<page><div style="width:100mm;text-align:center;' . $border . '">a<ul style="width:50mm;background:#EEE"><li>b</li><li><img src="' . $logo
            . '" style="width:10mm"></li></ul></div><ul><li></li><li>x <b>y</b><br>z</li></ul></page>',
        'hash' => 'cb5844eb045dd698f546fa4485210729482a33a9',
    ],
    'roman-limit' => [
        'desc' => 'upper case roman numbers around their limit of 3999',
        'html' => '<page><ol style="list-style-type:upper-roman;start:3998"><li>a</li><li>b</li><li>c</li></ol></page>',
        'hash' => 'db1e411bcc849910613aab4c1bbe6833107c0030',
    ],
    'width' => [
        'desc' => 'lists in a block of 70 mm, nested, aligned on the right, with borders and paddings on the lists and on the items, and with a width',
        'html' => '<page>' . implode('', array_map(
            static fn ($list) => '<div style="width:70mm;background:#FCC">' . $list . '</div>',
            [
                'block without list',
                '<ul style="background:#CFC"><li>' . substr($lorem, 0, 83) . '</li><li>b</li></ul>',
                '<ol style="background:#CFC"><li>a<ul style="background:#CCF"><li>' . substr($lorem, 0, 83) . '</li></ul></li></ol>',
                '<ul style="background:#CFC;text-align:right"><li>' . substr($lorem, 0, 83) . '</li></ul>',
                '<ul style="background:#CFC;border:solid 1mm #090;padding:2mm"><li>' . substr($lorem, 0, 83) . '</li></ul>',
                '<ul style="background:#CFC"><li style="border:solid 1mm #090;padding:2mm">' . substr($lorem, 0, 83) . '</li></ul>',
                '<ul style="background:#CFC"><li>a</li><li style="padding:2mm 2mm 2mm 5mm;background:#CCF">' . substr($lorem, 0, 83) . '</li><li>c</li></ul>',
                '<ul style="background:#CFC;width:50mm"><li>' . substr($lorem, 0, 83) . '</li></ul>',
                '<ul style="background:#CFC"><li style="width:50%">' . substr($lorem, 0, 47) . '</li></ul>',
            ]
        )) . '</page>',
        'hash' => '4eb88d664db4d91cc8516135aab69fee27a0922c',
    ],
    'end-of-page' => [
        'desc' => 'lists that end at the bottom of a page, before a new page and at the end of the document, without an empty page',
        'html' => '<style>li{padding-bottom:2mm}</style><page><ul>' . str_repeat('<li>line</li>', 48) . '</ul></page>'
            . '<page pageset="old">next</page><page><ul>' . str_repeat('<li>line</li>', 48) . '</ul></page>',
        'hash' => 'dd47aad07a0b7f1dfc5c3e5bc76d54f520065713',
    ],
    'first-number' => [
        'desc' => 'lists that start with the number written on their items: the letters and the roman numbers start at 1, the numbers under it are decimal',
        'html' => '<style>li{border:solid 1px #999}</style><page>'
            . '<ol start="0"><li>0</li><li>1</li><li>2</li></ol>'
            . '<ol start="-1"><li>-1</li><li>0</li><li>1</li></ol>'
            . '<ol start="abc"><li>1</li><li>2</li></ol>'
            . '<ol start="-1" style="list-style-type:lower-alpha"><li>-1</li><li>0</li><li>a</li><li>b</li></ol>'
            . '<ol start="-1" style="list-style-type:upper-roman"><li>-1</li><li>0</li><li>I</li><li>II</li></ol></page>',
        'hash' => 'ea03d638013a28978875315108b92249980f0186',
    ],
];

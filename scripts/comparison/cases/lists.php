<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'simple' => [
        'desc' => 'list with one item, after a text',
        'html' => '<page>a<ul style="width:60mm"><li>one</li></ul></page>',
        'hash' => '2aa9f328a158d027b88d8a6b9669fd623c155c05',
    ],
    'nested' => [
        'desc' => 'nested lists with long items, style given to one item, and many lists on several pages',
        'html' => '<page>a<ul style="width:60mm"><li>one</li><li>two<ol style="list-style-type:upper-roman"><li>i</li><li>ii '
            . str_repeat('long ', 30) . '</li></ol></li></ul><ol><li style="list-style:square">sq</li><li>n</li></ol>'
            . str_repeat('<ul><li>'.str_repeat('item ', 80).'</li></ul>', 30) . '</page>',
        'hash' => '7846db712a2bf336fbebfac611472d176c4b2282',
    ],
    'styles' => [
        'desc' => 'all the list styles, and an unknown one, for ul and ol, nested, with a start number',
        'html' => "<page>$lists</page>",
        'hash' => '83c7d4ce6f004b247d067b110ea934d4418eb708',
    ],
    'image-bullets' => [
        'desc' => 'list with image bullets, borders, backgrounds and upper case texts',
        'html' => '<page><ul style="list-style-image:url(' . $logo . ');border:solid 1px red;background:#EEE">'
            . '<li style="border:solid 1px blue;background:#FEE;text-transform:uppercase">a b</li><li>c</li></ul>'
            . '<ul style="text-transform:uppercase"><li>up</li></ul></page>',
        'hash' => '444ee5a60ca052d29d9fdafcb5ffba5d94a6f32a',
    ],
    'around-other-tags' => [
        'desc' => 'lists after a text, a paragraph or another list, and in a div, in a cell and in an item',
        'html' => '<page>t<ul><li>a</li></ul>t<p>p</p><ul><li>b</li></ul><ol><li>c</li></ol><ol><li>d</li></ol><ul><li>e</li></ul>'
            . '<p>q</p><div><ul><li>f<table><tr><td><ol><li>g</li></ol></td></tr></table></li></ul></div></page>',
        'hash' => 'd02e73fb15bdbc92883ffe5de12a48e8a1ebd4c8',
    ],
    'roman-numbers' => [
        'desc' => 'big roman numbers, change to decimal numbers after 3999, and negative start number',
        'html' => '<page><ol style="start:1985;list-style-type:lower-roman">' . str_repeat('<li>r</li>', 10)
            . '</ol><ol style="start:3999;list-style-type:upper-roman"><li>r</li><li>s</li></ol><ol style="start:-3">'
            . '<li>n</li></ol></page>',
        'hash' => '8fe5e71e39832f0274c8a2fe97ab326ec3ff8f4f',
    ],
    'long-numbers' => [
        'desc' => 'alphabetic numbers after z, and roman numbers up to 120, on several pages',
        'html' => '<page><ol style="list-style-type:lower-alpha;start:24">' . str_repeat('<li>r</li>', 40)
            . '</ol><ol style="list-style-type:lower-roman;start:1">' . str_repeat('<li>r</li>', 120) . '</ol></page>',
        'hash' => '324e77c54d978f6fccb5a38bf0393bef16b62aff',
    ],
    'in-centered-text' => [
        'desc' => 'list in a centered text, item with an image only, and empty item',
        'html' => '<page><div style="text-align:center">a<ul style="width:50mm"><li>b</li><li><img src="' . $logo
            . '" style="width:10mm"></li></ul></div><ul><li></li><li>x <b>y</b><br>z</li></ul></page>',
        'hash' => 'd590a0f8eecee9b22e8e72050a6997d03a2a1dd8',
    ],
    'roman-limit' => [
        'desc' => 'upper case roman numbers around their limit of 3999',
        'html' => '<page><ol style="list-style-type:upper-roman;start:3998"><li>a</li><li>b</li><li>c</li></ol></page>',
        'hash' => '7b93628ec1c917bc7ccdfb44a7600c6888cac7e7',
    ],
];

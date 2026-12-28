<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'table-in-centered-paragraph' => [
        'desc' => 'table in a centered paragraph and in a centered div',
        'html' => '<page><div style="width:100mm;' . $border . '"><p style="text-align:center">before <table><tr><td>t</td></tr></table> after</p></div>'
            . '<div style="width:100mm;text-align:center;' . $border . '">x<table align="center"><tr><td>t</td></tr></table></div></page>',
        'hash' => '405828bf2f7d7273e2a4adfd17b245db86435f5b',
    ],
    'headings' => [
        'desc' => 'h1 to h6, with and without CSS style, in the page, in cells and in a div',
        'html' => "<page><hr>$headings<table border=\"1\"><tr><td>$headings</td><td style=\"text-align:right\"><h2>x</h2></td></tr></table>"
            . "<div style=\"width:100mm;$border\">$headings</div></page>",
        'hash' => '71eee029a1c9fa25d9d1f8b15c2530ee931a4cd8',
    ],
    'paragraphs' => [
        'desc' => 'paragraphs with margins, padding, indent and alignments, in the page, in cells and in a div',
        'html' => "<page><hr>$paragraphs<table border=\"1\" style=\"width:100%\"><tr><td style=\"width:50%\">$paragraphs</td>"
            . "<td style=\"width:50%\">$paragraphs</td></tr></table><div style=\"width:80mm;$border\">$paragraphs</div></page>",
        'hash' => 'd06f0bfa9fe7aae01ee2cf1e7612bae0e0b6ced0',
    ],
    'on-several-pages' => [
        'desc' => 'long paragraph with a margin and an indent, long title, and many small paragraphs, on several pages',
        'html' => "<page backtop=\"10mm\" backbottom=\"10mm\">"
            . "$ruler<p style=\"margin-left:20mm;text-indent:10mm\">$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem</p>"
            . "<h1>" . str_repeat('big title ', 80) . "</h1>" . str_repeat('<h3>h</h3><p>p</p>', 40) . "</page>",
        'hash' => '76bd18d57394a47fd7475d6effaed071d23fc6e7',
    ],
    'with-floats' => [
        'desc' => 'floating images at the start of paragraphs, and image in a title',
        'html' => '<page><hr><p style="text-indent:10mm">' . $image('float:left;width:40mm') . $lorem . '</p><h1>' . $image('width:20mm')
            . 'h <a href="#z">l</a></h1><p>' . $image('float:right;width:40mm') . $lorem . '</p></page>',
        'hash' => '3ee8e2bf2e5501d3bcc75a13f7a48c864fd0aab1',
    ],
    'horizontal-lines' => [
        'desc' => 'br and hr tags with sizes, colors and borders, in the page, in cells and in aligned texts',
        'html' => "<page>$horizontalLines<table border=\"1\"><tr><td style=\"width:50mm\">$horizontalLines</td>"
            . "<td>$horizontalLines</td></tr></table>"
            . "<div style=\"text-align:center;width:80mm;font-size:20pt;$border\">$horizontalLines</div>"
            . "<p style=\"text-align:right\">$horizontalLines</p></page>",
        'hash' => 'c9d0b8b44acf7dfa5e5d73c76a3c84fd7748c203',
    ],
    'horizontal-lines-on-several-pages' => [
        'desc' => 'hr and br tags on several pages, then hr tag next to a floating image',
        'html' => '<page backbottom="10mm">' . str_repeat('x<hr>', 60) . str_repeat('<br>', 80)
            . '<div style="overflow:hidden;height:10mm">' . str_repeat('o<br>', 9) . '</div>' . $image('float:left;width:30mm')
            . 'f<br>g<hr>h<br></page>',
        'hash' => 'ebec8c4432916754c1ea5a659e6796d97f226505',
    ],
    'without-margins' => [
        'desc' => 'paragraphs and title without margin',
        'html' => '<page><p style="margin:0;padding:0">a</p><p style="margin:0">b</p><h2 style="margin:0">t</h2></page>',
        'hash' => '972ffeda1c9901b921fa3781d1a1be6f10a00ec3',
    ],
];

<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'table-in-centered-paragraph' => [
        'desc' => 'table in a centered paragraph and in a centered div',
        'html' => '<page><p style="text-align:center">before <table><tr><td>t</td></tr></table> after</p>'
            . '<div style="text-align:center">x<table align="center"><tr><td>t</td></tr></table></div></page>',
        'hash' => 'da50826e3aa8adff8048e4fb7612cd8170f0ef0d',
    ],
    'headings' => [
        'desc' => 'h1 to h6, with and without CSS style, in the page, in cells and in a div',
        'html' => "<page>$headings<table><tr><td>$headings</td><td style=\"text-align:right\"><h2>x</h2></td></tr></table>"
            . "<div>$headings</div></page>",
        'hash' => '6a222f18ac5576dfc65e4b572f0da67142c7ee30',
    ],
    'paragraphs' => [
        'desc' => 'paragraphs with margins, padding, indent and alignments, in the page, in cells and in a div',
        'html' => "<page>$paragraphs<table style=\"width:100%\"><tr><td style=\"width:50%\">$paragraphs</td>"
            . "<td>$paragraphs</td></tr></table><div style=\"width:80mm\">$paragraphs</div></page>",
        'hash' => 'f6674edceef37df8ccab34f218a8fa707dd699d9',
    ],
    'on-several-pages' => [
        'desc' => 'long paragraph with a margin and an indent, long title, and many small paragraphs, on several pages',
        'html' => "<page backtop=\"10mm\" backbottom=\"10mm\">"
            . "<p style=\"margin-left:20mm;text-indent:10mm\">$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem</p>"
            . "<h1>" . str_repeat('big title ', 80) . "</h1>" . str_repeat('<h3>h</h3><p>p</p>', 40) . "</page>",
        'hash' => '57dc05941f02ee69aec496de3af77907c9b9879d',
    ],
    'with-floats' => [
        'desc' => 'floating images at the start of paragraphs, and image in a title',
        'html' => '<page><p style="text-indent:10mm">' . $image('float:left;width:40mm') . $lorem . '</p><h1>' . $image('width:20mm')
            . 'h <a href="#z">l</a></h1><p>' . $image('float:right;width:40mm') . $lorem . '</p></page>',
        'hash' => 'b643b01d3aedf723a8b1243bf539e3404f3bf19b',
    ],
    'horizontal-lines' => [
        'desc' => 'br and hr tags with sizes, colors and borders, in the page, in cells and in aligned texts',
        'html' => "<page>$horizontalLines<table border=\"1\"><tr><td style=\"width:50mm\">$horizontalLines</td>"
            . "<td>$horizontalLines</td></tr></table>"
            . "<div style=\"text-align:center;width:80mm;font-size:20pt\">$horizontalLines</div>"
            . "<p style=\"text-align:right\">$horizontalLines</p></page>",
        'hash' => '6bdea72d89af2340983ef7036ff5c623efd69f78',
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

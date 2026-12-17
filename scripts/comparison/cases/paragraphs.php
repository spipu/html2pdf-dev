<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'table-in-centered-paragraph' => [
        'desc' => 'table in a centered paragraph and in a centered div',
        'html' => '<page><p style="text-align:center">before <table><tr><td>t</td></tr></table> after</p>'
            . '<div style="text-align:center">x<table align="center"><tr><td>t</td></tr></table></div></page>',
        'hash' => '9912ef9e8e7f70c7bd8e9a9bc63563e58c66c420',
    ],
    'headings' => [
        'desc' => 'h1 to h6, with and without CSS style, in the page, in cells and in a div',
        'html' => "<page>$headings<table><tr><td>$headings</td><td style=\"text-align:right\"><h2>x</h2></td></tr></table>"
            . "<div>$headings</div></page>",
        'hash' => '62a309a8f8f4c6b6b8cf20d9bbe1313dab64ccd7',
    ],
    'paragraphs' => [
        'desc' => 'paragraphs with margins, padding, indent and alignments, in the page, in cells and in a div',
        'html' => "<page>$paragraphs<table style=\"width:100%\"><tr><td style=\"width:50%\">$paragraphs</td>"
            . "<td>$paragraphs</td></tr></table><div style=\"width:80mm\">$paragraphs</div></page>",
        'hash' => '3bf88287bdbfa3551008954364939747945abe2d',
    ],
    'on-several-pages' => [
        'desc' => 'long paragraph with a margin and an indent, long title, and many small paragraphs, on several pages',
        'html' => "<page backtop=\"10mm\" backbottom=\"10mm\">"
            . "<p style=\"margin-left:20mm;text-indent:10mm\">$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem</p>"
            . "<h1>" . str_repeat('big title ', 80) . "</h1>" . str_repeat('<h3>h</h3><p>p</p>', 40) . "</page>",
        'hash' => '5f15adaae89ac3f9ccfc7467e113303a75b0f826',
    ],
    'with-floats' => [
        'desc' => 'floating images at the start of paragraphs, and image in a title',
        'html' => '<page><p style="text-indent:10mm">' . $image('float:left;width:40mm') . $lorem . '</p><h1>' . $image('width:20mm')
            . 'h <a href="#z">l</a></h1><p>' . $image('float:right;width:40mm') . $lorem . '</p></page>',
        'hash' => '3cc8cb551da9a5e454046db6199f9278aed0058b',
    ],
    'horizontal-lines' => [
        'desc' => 'br and hr tags with sizes, colors and borders, in the page, in cells and in aligned texts',
        'html' => "<page>$horizontalLines<table border=\"1\"><tr><td style=\"width:50mm\">$horizontalLines</td>"
            . "<td>$horizontalLines</td></tr></table>"
            . "<div style=\"text-align:center;width:80mm;font-size:20pt\">$horizontalLines</div>"
            . "<p style=\"text-align:right\">$horizontalLines</p></page>",
        'hash' => '3043842cedd04cd19d120655ea5dafb032df46b4',
    ],
    'horizontal-lines-on-several-pages' => [
        'desc' => 'hr and br tags on several pages, then hr tag next to a floating image',
        'html' => '<page backbottom="10mm">' . str_repeat('x<hr>', 60) . str_repeat('<br>', 80)
            . '<div style="overflow:hidden;height:10mm">' . str_repeat('o<br>', 9) . '</div>' . $image('float:left;width:30mm')
            . 'f<br>g<hr>h<br></page>',
        'hash' => '0ff56fb18b3bef5e4cd669d8452f015ce075c62d',
    ],
    'without-margins' => [
        'desc' => 'paragraphs and title without margin',
        'html' => '<page><p style="margin:0;padding:0">a</p><p style="margin:0">b</p><h2 style="margin:0">t</h2></page>',
        'hash' => 'bcf14318d89185d1dd010bbdea5c93e0b6974bd3',
    ],
];

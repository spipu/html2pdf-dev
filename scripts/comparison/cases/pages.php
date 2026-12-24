<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'formats-and-orientations' => [
        'desc' => 'formats and orientations of the pages, margins, page that keeps the settings of the previous one, automatic footer, invalid values',
        'html' => "<page orientation=\"paysage\" format=\"A5\" backtop=\"15mm\" backbottom=\"15\" backleft=\"5%\" backright=\"10mm\" backcolor=\"#EEF\">$headerFooter$lines"
            . "</page>"
            . "<page orientation=\"P\" format=\"100x150\" backimg=\"$logo\" backimgx=\"right\" backimgy=\"bottom\" backimgw=\"50%\">x"
            . "</page><page pageset=\"old\">y</page><page orientation=\"Landscape\" footer=\"page;date;time;form\">z</page>"
            . "<page orientation=\"bad\" backimg=\"\" backcolor=\"\">w</page>",
        'hash' => 'c431fd5745363f8736f40791091b4d6cfd35f78d',
    ],
    'backgrounds' => [
        'desc' => 'background image of a page with its position and its size, background color, image that does not exist (ignored, the images are not tested)',
        'html' => "<page backimg=\"$logo\" backimgx=\"left\" backimgy=\"top\">a</page><page backimg=\"$logo\">b</page>"
            . "<page backimg=\"$logo\" backimgx=\"10mm\" backimgy=\"20%\" backimgw=\"30mm\" backcolor=\"red\">c</page>"
            . "<page backimg=\"/none.gif\" backtop=\"30mm\">d</page>",
        'before' => static fn ($pdf) => $pdf->setTestIsImage(false),
        'hash' => '9b7dde8b45d255dc4ee4553f91e36928ce7cb917',
    ],
    'background-missing' => [
        'desc' => 'background image of a page that does not exist: an exception is thrown',
        'html' => '<page backimg="/none.gif">a</page>',
        'hash' => '5ffa96f33d004e8648ddae697557e7c044810884',
    ],
    'hidden-headers-and-footers' => [
        'desc' => 'header and footer hidden on some pages',
        'html' => "<page backtop=\"15mm\" backbottom=\"15mm\" hideheader=\"1,3\" hidefooter=\"2\">$headerFooter$lines$lines</page>"
            . "<page hideheader=\"false\" hidefooter=\"\">$headerFooter x</page>",
        'hash' => '605a34c7fbfc118d96ec7bd228483bfe9de30f8d',
    ],
    'page-groups' => [
        'desc' => 'groups of pages: the page number starts again in each group',
        'html' => "<page pagegroup=\"new\" backbottom=\"10mm\" footer=\"page\">$headerFooter$lines</page>"
            . "<page pagegroup=\"new\" footer=\"page\">$headerFooter$lines</page><page pageset=\"old\" pagegroup=\"new\">z</page>",
        'hash' => 'bb8aa46eeca8d3aa0bca3ecd121189b11b99a0c7',
    ],
    'without-page-tag' => [
        'desc' => 'texts before and after the page tag',
        'html' => 'text without page' . $lines . '<page>p</page>after',
        'hash' => '11f596d0f68b3615e0593312f1f9b963ae20b38f',
    ],
    'styles-and-late-footer' => [
        'desc' => 'CSS style of the page, the header and the footer, and footer defined after the content: it is only on the last page',
        'html' => "<style>page_header{color:red} .p{font-size:20pt;color:blue}</style>"
            . "<page class=\"p\" style=\"font-family:times\" backtop=\"15mm\">"
            . "<page_header style=\"font-size:8pt\">h</page_header>$lines"
            . "<page_footer style=\"text-align:center\">late footer</page_footer>x</page>",
        'hash' => 'c6d54fbb432b7d4213f247a427622ae704813e50',
    ],
    'nobreak' => [
        'desc' => 'nobreak tags: content that fits on the page, and content higher than the page',
        'html' => "<page backbottom=\"10mm\">" . str_repeat('l<br>', 50) . "<nobreak>" . str_repeat('n<br>', 12)
            . "</nobreak>x<nobreak>$lines</nobreak></page>",
        'hash' => '963d390c564f81816db4d9443c7e515ba09bcb1a',
    ],
    'end-last-page' => [
        'desc' => 'end_last_page tags with a div, after a long text, and with a height in percent',
        'html' => "<page>aaa<end_last_page end_height=\"30mm\"><div style=\"border:solid 1px;height:29mm\">end</div></end_last_page>"
            . "</page><page>" . str_repeat('l<br>', 55)
            . "<end_last_page end_height=\"60mm\">end</end_last_page></page><page><div style=\"text-align:center\">c</div>"
            . "<end_last_page end_height=\"10%\">e</end_last_page></page>",
        'hash' => '6bf01d62f46c90cc3476d89e8525993a58d35193',
    ],
    'end-last-page-after-aligned-text' => [
        'desc' => 'end_last_page tags in a justified text and in a text aligned on the right',
        'html' => '<page><div style="text-align:justify;width:60mm">' . str_repeat('lorem ipsum ', 12)
            . '<br>to be justified<end_last_page end_height="20mm">e f g</end_last_page></div><p style="text-align:right">r s'
            . '<end_last_page end_height="10mm">t</end_last_page></p></page>',
        'hash' => '2e91981957df9764ac57cd5a730cf9ffbc70d111',
    ],
    'rich-header' => [
        'desc' => 'header with an image, a list and a drawing, above a table on several pages',
        'html' => "<page backtop=\"30mm\"><page_header><img src=\"$logo\" style=\"width:20mm\"><ul><li>x</li></ul>"
            . "<draw style=\"width:10mm;height:5mm;background:#EEE\"></draw></page_header><table border=\"1\"><thead><tr>"
            . "<td>t</td></tr></thead>" . str_repeat('<tr><td>r<br>r</td></tr>', 70) . "</table></page>",
        'hash' => '8fecee96ad88157ce1df5ab995d9ca040aefb45f',
    ],
    'header-with-default-font' => [
        'desc' => 'header and footer with the default font given by setDefaultFont()',
        'html' => '<page backtop="15mm" backbottom="15mm"><page_header>header</page_header><page_footer>footer</page_footer>'
            . '<p>content</p></page>',
        'before' => static fn ($pdf) => $pdf->setDefaultFont('courier'),
        'hash' => 'b81cd6fef0234c0e67be201fdbc28ef7424722d8',
    ],
    'watermark-default' => [
        'desc' => 'watermark with the default style, over the content, on two pages with a header and a footer',
        'html' => '<page backtop="15mm" backbottom="15mm"><page_header>header</page_header><page_footer>footer</page_footer>'
            . '<page_watermark>CONFIDENTIAL</page_watermark>' . str_repeat('<p>Some text of the page.</p>', 50) . '</page>',
        'hash' => '4c43fb6f320caeb869b0c044b2a8f63c5ffc51d9',
    ],
    'watermark-styles' => [
        'desc' => 'watermark under the content with a style, hidden on page 2 and kept by pageset old, then a rotated one in landscape',
        'html' => '<style>.wm{color:#0000FF;opacity:0.5;font-size:30pt;font-weight:bold;text-decoration:underline}</style>'
            . '<page hidewatermark="2"><page_watermark layer="under" rotate="0" class="wm">UNDER</page_watermark>'
            . '<div style="background:#EEE;height:148mm">background</div>' . str_repeat('<div style="height:250mm">a</div>', 2) . '</page>'
            . '<page pageset="old">b</page>'
            . '<page orientation="L"><page_watermark rotate="-30" style="font-family:courier;font-style:italic">LANDSCAPE</page_watermark>c</page>',
        'hash' => '65cab680da4a832a1984c65f548fc97ea6786adc',
    ],
];

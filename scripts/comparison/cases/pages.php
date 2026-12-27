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
        'hash' => '7bd3b8c1c0701f360dd58028dee2f9dec8d29f5f',
    ],
    'backgrounds' => [
        'desc' => 'background image of a page with its position and its size, background color, image that does not exist (ignored, the images are not tested)',
        'html' => "<page backimg=\"$logo\" backimgx=\"left\" backimgy=\"top\">a</page><page backimg=\"$logo\">b</page>"
            . "<page backimg=\"$logo\" backimgx=\"10mm\" backimgy=\"20%\" backimgw=\"30mm\" backcolor=\"red\">c</page>"
            . "<page backimg=\"/none.gif\" backtop=\"30mm\">d</page>",
        'before' => static fn ($pdf) => $pdf->setTestIsImage(false),
        'hash' => '29020de5abf8dad6b8c584a72fb933e66f327c99',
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
        'hash' => '71edc8edf90d34d1edc998394ec24d20c2eb0f73',
    ],
    'page-groups' => [
        'desc' => 'groups of pages: the page number starts again in each group',
        'html' => "<page pagegroup=\"new\" backbottom=\"10mm\" footer=\"page\">$headerFooter$lines</page>"
            . "<page pagegroup=\"new\" footer=\"page\">$headerFooter$lines</page><page pageset=\"old\" pagegroup=\"new\">z</page>",
        'hash' => '1e511cd1ed7b40bf24391bca8d6b35b49b0bd888',
    ],
    'without-page-tag' => [
        'desc' => 'texts before and after the page tag',
        'html' => 'text without page' . $lines . '<page>p</page>after',
        'hash' => '25e3bc63984d125141000c0d1091d447a1b29210',
    ],
    'without-page-tag-after-style' => [
        'desc' => 'text without page tag after a style tag and a line break: no space at the start of the lines, and one between two contents',
        'html' => "<style>b{color:red}</style>\nfirst line<br>\nsecond line",
        'after' => static fn ($pdf) => $pdf->writeHTML(' <b>end of the second line</b><br>')->writeHTML("\nthird line"),
        'hash' => 'b386d7887536065465181ab34b9b1d776aa722d7',
    ],
    'style-before-page' => [
        'desc' => 'style tag and line break written alone before the page: no empty page',
        'html' => "<style>b{color:red}</style>\n",
        'after' => static fn ($pdf) => $pdf->writeHTML('<page>only <b>one</b> page</page>'),
        'hash' => 'b15fc0f640456655d81b0c9529f4bfa5e9c3ab12',
    ],
    'styles-and-late-footer' => [
        'desc' => 'CSS style of the page, the header and the footer, and footer defined after the content: it is only on the last page',
        'html' => "<style>page_header{color:red} .p{font-size:20pt;color:blue}</style>"
            . "<page class=\"p\" style=\"font-family:times\" backtop=\"15mm\">"
            . "<page_header style=\"font-size:8pt\">h</page_header>$lines"
            . "<page_footer style=\"text-align:center\">late footer</page_footer>x</page>",
        'hash' => 'd1168cc2227fdb5a841cdd67876ae73340a7a628',
    ],
    'nobreak' => [
        'desc' => 'nobreak tags: content that fits on the page, and content higher than the page',
        'html' => "<page backbottom=\"10mm\">" . str_repeat('l<br>', 50) . "<nobreak>" . str_repeat('n<br>', 12)
            . "</nobreak>x<nobreak>$lines</nobreak></page>",
        'hash' => '2fa391134f7c759bd092661dcc32a5b6b1d5773a',
    ],
    'end-last-page' => [
        'desc' => 'end_last_page tags with a div, after a long text, and with a height in percent',
        'html' => "<page>aaa<end_last_page end_height=\"30mm\"><div style=\"border:solid 1px;height:29mm\">end</div></end_last_page>"
            . "</page><page>" . str_repeat('l<br>', 55)
            . "<end_last_page end_height=\"60mm\">end</end_last_page></page><page><div style=\"text-align:center\">c</div>"
            . "<end_last_page end_height=\"10%\">e</end_last_page></page>",
        'hash' => 'f09e5ab6a8ceb33abd1e937888eb4ce303a79148',
    ],
    'end-last-page-after-aligned-text' => [
        'desc' => 'end_last_page tags in a justified text and in a text aligned on the right',
        'html' => '<page><div style="text-align:justify;width:60mm">' . str_repeat('lorem ipsum ', 12)
            . '<br>to be justified<end_last_page end_height="20mm">e f g</end_last_page></div><p style="text-align:right">r s'
            . '<end_last_page end_height="10mm">t</end_last_page></p></page>',
        'hash' => '8afbf94c57454c24e68b1ece5dfe85530fcacbc0',
    ],
    'rich-header' => [
        'desc' => 'header with an image, a list and a drawing, above a table on several pages',
        'html' => "<page backtop=\"30mm\"><page_header><img src=\"$logo\" style=\"width:20mm\"><ul><li>x</li></ul>"
            . "<draw style=\"width:10mm;height:5mm;background:#EEE\"></draw></page_header><table border=\"1\"><thead><tr>"
            . "<td>t</td></tr></thead>" . str_repeat('<tr><td>r<br>r</td></tr>', 70) . "</table></page>",
        'hash' => '1d6cc641a00a7fd0c6a84a78686c09e32059b4e1',
    ],
    'header-with-default-font' => [
        'desc' => 'header and footer with the default font given by setDefaultFont()',
        'html' => '<page backtop="15mm" backbottom="15mm"><page_header>header</page_header><page_footer>footer</page_footer>'
            . '<p>content</p></page>',
        'before' => static fn ($pdf) => $pdf->setDefaultFont('courier'),
        'hash' => 'd7d515509d9857dd23c3b6e278321c3734c38461',
    ],
    'watermark-default' => [
        'desc' => 'watermark with the default style, over the content, on two pages with a header and a footer',
        'html' => '<page backtop="15mm" backbottom="15mm"><page_header>header</page_header><page_footer>footer</page_footer>'
            . '<page_watermark>CONFIDENTIAL</page_watermark>' . str_repeat('<p>Some text of the page.</p>', 50) . '</page>',
        'hash' => '633bb867466d10cacf478e671888f353b39d8bf6',
    ],
    'watermark-styles' => [
        'desc' => 'watermark under the content with a style, hidden on page 2 and kept by pageset old, then a rotated one in landscape',
        'html' => '<style>.wm{color:#0000FF;opacity:0.5;font-size:30pt;font-weight:bold;text-decoration:underline}</style>'
            . '<page hidewatermark="2"><page_watermark layer="under" rotate="0" class="wm">UNDER</page_watermark>'
            . '<div style="background:#EEE;height:148mm">background</div>' . str_repeat('<div style="height:250mm">a</div>', 2) . '</page>'
            . '<page pageset="old">b</page>'
            . '<page orientation="L"><page_watermark rotate="-30" style="font-family:courier;font-style:italic">LANDSCAPE</page_watermark>c</page>',
        'hash' => '40f7ad4529a096109c64cfaaecad270be58794f9',
    ],
];

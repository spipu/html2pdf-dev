<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'formats-and-orientations' => [
        'desc' => 'formats and orientations of the pages, margins, page that keeps the settings of the previous one, invalid values',
        'html' => "<page orientation=\"paysage\" format=\"A5\" backtop=\"15mm\" backbottom=\"15\" backleft=\"5%\" backright=\"10mm\" backcolor=\"#EEF\">$headerFooter$lines"
            . "</page>"
            . "<page orientation=\"P\" format=\"100x150\" backimg=\"$logo\" backimgx=\"right\" backimgy=\"bottom\" backimgw=\"50%\">x"
            . "</page><page pageset=\"old\">y</page><page orientation=\"Landscape\">z</page>"
            . "<page orientation=\"bad\" backimg=\"\" backcolor=\"\">w</page>",
        'hash' => 'df6dac6a2e88abe7d7a1e77655d54d1309dc90ca',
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
        'hash' => '6e2adce0396524cf2873cd9a4b3d738c5ba75c12',
    ],
    'page-groups' => [
        'desc' => 'groups of pages: the page number starts again in each group',
        'html' => "<page pagegroup=\"new\" backbottom=\"10mm\">$headerFooter$lines</page>"
            . "<page pagegroup=\"new\">$headerFooter$lines</page><page pageset=\"old\" pagegroup=\"new\">z</page>",
        'hash' => '1dac961fc62a5551c380fd0a16379ef8ced5c8ad',
    ],
    'without-page-tag' => [
        'desc' => 'texts before and after the page tag',
        'html' => 'text without page' . $lines . '<page>p</page>after',
        'hash' => '25e3bc63984d125141000c0d1091d447a1b29210',
    ],
    'without-page-tag-after-style' => [
        'desc' => 'text without page tag after a style tag and a line break: no space at the start of the lines',
        'html' => "<style>b{color:red}</style>\nfirst line<br>\nsecond line <b>end of the second line</b><br>\nthird line",
        'hash' => 'd37c6359088f007098f84db22b55127fe92c023b',
    ],
    'style-before-page' => [
        'desc' => 'style tag and line break written alone before the page: no empty page',
        'html' => "<style>b{color:red}</style>\n",
        'after' => static fn ($pdf) => $pdf->writeHTML('<page>only <b>one</b> page</page>'),
        'hash' => '2c0ca9f2efdd35dc3593e79fdc1ee91363c8f0c3',
    ],
    'styles-and-late-footer' => [
        'desc' => 'CSS style of the page, the header and the footer, and footer defined after the content: it is only on the last page',
        'html' => "<style>page_header{color:red} .p{font-size:20pt;color:blue}</style>"
            . "<page class=\"p\" style=\"font-family:times\" backtop=\"15mm\">"
            . "<page_header style=\"font-size:8pt\">h</page_header>$lines"
            . "<page_footer style=\"text-align:center\"><hr>late footer</page_footer>x</page>",
        'hash' => 'f6c67a66a3546c98e313fac1ae0a392242279802',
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
            . "<end_last_page end_height=\"60mm\">end</end_last_page></page><page><div style=\"width:100mm;text-align:center;$border\">c</div>"
            . "<end_last_page end_height=\"10%\">e</end_last_page></page>",
        'hash' => 'ce5a099081aa17d33472082f505229a3dc5a4729',
    ],
    'end-last-page-after-aligned-text' => [
        'desc' => 'end_last_page tags in a justified text and in a text aligned on the right',
        'html' => '<page><div style="text-align:justify;width:60mm;' . $border . '">' . str_repeat('lorem ipsum ', 12)
            . '<br>to be justified<end_last_page end_height="20mm">e f g</end_last_page></div><hr><p style="text-align:right">r s'
            . '<end_last_page end_height="10mm">t</end_last_page></p></page>',
        'hash' => '1affed7e9c9e5c64cfec02f4a5c1cec5c368be46',
    ],
    'rich-header' => [
        'desc' => 'header with an image, a list and a drawing, above a table on several pages',
        'html' => "<page backtop=\"30mm\"><page_header><img src=\"$logo\" style=\"width:20mm\"><ul><li>x</li></ul>"
            . "<draw style=\"width:10mm;height:5mm;background:#EEE\"></draw></page_header><table border=\"1\"><thead><tr>"
            . "<td>t</td></tr></thead>" . str_repeat('<tr><td>r<br>r</td></tr>', 70) . "</table></page>",
        'hash' => '847cb3060029223ee8eb78f5d575659076e1f0ba',
    ],
    'header-with-default-font' => [
        'desc' => 'header and footer with the default font given by setDefaultFont()',
        'html' => '<page backtop="15mm" backbottom="15mm"><page_header>header</page_header><page_footer>footer</page_footer>'
            . '<p>content</p></page>',
        'before' => static fn ($pdf) => $pdf->setDefaultFont('courier'),
        'hash' => '45fee9f13e74dce4b47dc57b923f12b797682b3d',
    ],
    'watermark-default' => [
        'desc' => 'watermark with the default style, over the content, on two pages with a header and a footer',
        'html' => '<page backtop="15mm" backbottom="15mm"><page_header>header</page_header><page_footer>footer</page_footer>'
            . '<page_watermark>CONFIDENTIAL</page_watermark>' . str_repeat('<p>Some text of the page.</p>', 50) . '</page>',
        'hash' => '3fe3031d9ce26786ee92052e559f240168e84b15',
    ],
    'watermark-styles' => [
        'desc' => 'watermark under the content with a style, hidden on page 2 and kept by pageset old, then a rotated one in landscape',
        'html' => '<style>.wm{color:#0000FF;opacity:0.5;font-size:30pt;font-weight:bold;text-decoration:underline}</style>'
            . '<page hidewatermark="2"><page_watermark layer="under" rotate="0" class="wm">UNDER</page_watermark>'
            . '<div style="background:#EEE;height:148mm">background</div>' . str_repeat('<div style="height:250mm">a</div>', 2) . '</page>'
            . '<page pageset="old">b</page>'
            . '<page orientation="L"><page_watermark rotate="-30" style="font-family:courier;font-style:italic">LANDSCAPE</page_watermark>c</page>',
        'hash' => '75ba5bf33669be361b6d931665142e0e232efb99',
    ],
    'first-line-after-header' => [
        'desc' => 'the first line after a header, a footer and a watermark is at the same place as in the block next to it',
        'html' => implode(
            '',
            array_map(
                static fn ($align) => "<page backtop=\"20mm\" backleft=\"20mm\" backright=\"100mm\" style=\"text-align:$align\">"
                    . '<page_header style="font-size:20pt">header<hr></page_header><page_footer style="font-size:20pt"><hr>footer</page_footer>'
                    . '<page_watermark>w</page_watermark>'
                    . 'the first line with a <span style="font-size:16pt">big</span> word of the page, then two other lines to see the alignment of the texts<br>'
                    . "<div style=\"position:absolute;left:90mm;top:0;width:80mm;border:solid 1px #999\">"
                    . 'the first line with a <span style="font-size:16pt">big</span> word of the page, then two other lines to see the alignment of the texts</div></page>',
                [
                    'left',
                    'center',
                    'right',
                    'justify',
                ]
            )
        ),
        'hash' => '9a469fee74c45459778cafb6f0200631818fdd73',
    ],
];

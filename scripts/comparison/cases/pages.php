<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'formats-and-orientations' => "<page orientation=\"paysage\" format=\"A5\" backtop=\"15mm\" backbottom=\"15\" backleft=\"5%\" backright=\"10mm\" backcolor=\"#EEF\">$headerFooter$lines</page><page orientation=\"P\" format=\"100x150\" backimg=\"$logo\" backimgx=\"right\" backimgy=\"bottom\" backimgw=\"50%\">x</page><page pageset=\"old\">y</page><page orientation=\"Landscape\" footer=\"page;date;time;form\">z</page><page orientation=\"bad\" backimg=\"\" backcolor=\"\">w</page>",
    'backgrounds' => "<page backimg=\"$logo\" backimgx=\"left\" backimgy=\"top\">a</page><page backimg=\"$logo\">b</page><page backimg=\"$logo\" backimgx=\"10mm\" backimgy=\"20%\" backimgw=\"30mm\" backcolor=\"red\">c</page><page backimg=\"/none.gif\" backtop=\"30mm\">d</page>",
    'hidden-headers-and-footers' => "<page backtop=\"15mm\" backbottom=\"15mm\" hideheader=\"1,3\" hidefooter=\"2\">$headerFooter$lines$lines</page><page hideheader=\"false\" hidefooter=\"\">$headerFooter x</page>",
    'page-groups' => "<page pagegroup=\"new\" backbottom=\"10mm\" footer=\"page\">$headerFooter$lines</page><page pagegroup=\"new\" footer=\"page\">$headerFooter$lines</page><page pageset=\"old\" pagegroup=\"new\">z</page>",
    'without-page-tag' => 'text without page'.$lines.'<page>p</page>after',
    'styles-and-late-footer' => "<style>page_header{color:red} .p{font-size:20pt;color:blue}</style><page class=\"p\" style=\"font-family:times\" backtop=\"15mm\"><page_header style=\"font-size:8pt\">h</page_header>$lines<page_footer style=\"text-align:center\">late footer</page_footer>x</page>",
    'nobreak' => "<page backbottom=\"10mm\">".str_repeat('l<br>',50)."<nobreak>".str_repeat('n<br>',12)."</nobreak>x<nobreak>$lines</nobreak></page>",
    'end-last-page' => "<page>aaa<end_last_page end_height=\"30mm\"><div style=\"border:solid 1px;height:29mm\">end</div></end_last_page></page><page>".str_repeat('l<br>',55)."<end_last_page end_height=\"60mm\">end</end_last_page></page><page><div style=\"text-align:center\">c</div><end_last_page end_height=\"10%\">e</end_last_page></page>",
    'end-last-page-after-aligned-text' => '<page><div style="text-align:justify;width:60mm">'.str_repeat('lorem ipsum ',12).'<br>to be justified<end_last_page end_height="20mm">e f g</end_last_page></div><p style="text-align:right">r s<end_last_page end_height="10mm">t</end_last_page></p></page>',
    'rich-header' => "<page backtop=\"30mm\"><page_header><img src=\"$logo\" style=\"width:20mm\"><ul><li>x</li></ul><draw style=\"width:10mm;height:5mm;background:#EEE\"></draw></page_header><table border=\"1\"><thead><tr><td>t</td></tr></thead>".str_repeat('<tr><td>r<br>r</td></tr>',70)."</table></page>",
];
